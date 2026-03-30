<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetTicket;
use App\Services\TicketApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    public function __construct(private TicketApiService $ticketApi)
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * POST /api/tickets
     * Create a ticket in the external system and store reference locally.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'asset_id'    => 'required|exists:assets,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high,critical',
        ]);

        $asset = Asset::where('id', $data['asset_id'])
            ->where('assigned_to', auth()->id())
            ->firstOrFail();

        $externalTicket = $this->ticketApi->createTicket([
            'title'          => $data['title'],
            'description'    => $data['description'] ?? '',
            'priority'       => $data['priority'],
            'asset_tag'      => $asset->asset_tag,
            'reporter_email' => auth()->user()->email,
        ]);

        $ticket = AssetTicket::create([
            'asset_id'           => $asset->id,
            'user_id'            => auth()->id(),
            'external_ticket_id' => $externalTicket['id'],
            'ticket_number'      => $externalTicket['ticket_number'] ?? null,
            'title'              => $data['title'],
            'description'        => $data['description'] ?? null,
            'status'             => $externalTicket['status'] ?? 'open',
            'priority'           => $data['priority'],
            'external_data'      => $externalTicket,
            'last_synced_at'     => now(),
        ]);

        return response()->json([
            'message'       => 'Ticket created.',
            'ticket_id'     => $ticket->id,
            'ticket_number' => $ticket->ticket_number,
            'status'        => $ticket->status,
            'external_id'   => $ticket->external_ticket_id,
        ], 201);
    }

    /**
     * GET /api/tickets/{id}
     * Fetch live ticket status from external system, update cache, return.
     */
    public function show(string $id): JsonResponse
    {
        $ticket = AssetTicket::where('external_ticket_id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        try {
            $external = $this->ticketApi->getTicket($ticket->external_ticket_id);
            $ticket->update([
                'status'         => $external['status'],
                'external_data'  => $external,
                'last_synced_at' => now(),
            ]);
        } catch (\Throwable) {
            // Fall through with cached data
        }

        return response()->json([
            'id'             => $ticket->external_ticket_id,
            'ticket_number'  => $ticket->ticket_number,
            'title'          => $ticket->title,
            'status'         => $ticket->status,
            'priority'       => $ticket->priority,
            'last_synced_at' => $ticket->last_synced_at,
            'external_data'  => $ticket->external_data,
        ]);
    }
}
