<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetTicket;
use App\Services\TicketApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private TicketApiService $ticketApi)
    {
        $this->middleware('auth');
    }

    /**
     * List all tickets for the logged-in user.
     */
    public function index(Request $request): View
    {
        $tickets = auth()->user()
            ->tickets()
            ->with('asset')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('user.tickets.index', compact('tickets'));
    }

    /**
     * Show create ticket form (requires an asset context).
     */
    public function create(Request $request): View
    {
        $assetId = $request->get('asset_id');
        $asset = null;

        if ($assetId) {
            $asset = Asset::where('id', $assetId)
                ->where('assigned_to', auth()->id())
                ->firstOrFail();
        }

        // Only assets assigned to this user are selectable
        $myAssets = auth()->user()->assignedAssets()->get(['id', 'name', 'asset_tag']);

        return view('user.tickets.create', compact('asset', 'myAssets'));
    }

    /**
     * Submit a new ticket to the external ticket system via API.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'asset_id'    => 'required|exists:assets,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'priority'    => 'required|in:low,medium,high,critical',
        ]);

        // Confirm asset belongs to this user
        $asset = Asset::where('id', $data['asset_id'])
            ->where('assigned_to', auth()->id())
            ->firstOrFail();

        // Call external ticket API
        $externalTicket = $this->ticketApi->createTicket([
            'title'       => $data['title'],
            'description' => $data['description'] ?? '',
            'priority'    => $data['priority'],
            'asset_tag'   => $asset->asset_tag,
            'reporter_id' => auth()->id(),
            'reporter_email' => auth()->user()->email,
        ]);

        // Store reference locally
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

        return redirect()
            ->route('user.tickets.show', $ticket)
            ->with('success', 'Ticket submitted successfully.');
    }

    /**
     * Show ticket detail with live-synced status.
     */
    public function show(AssetTicket $ticket): View
    {
        abort_if($ticket->user_id !== auth()->id(), 403);

        // Refresh status from external API if stale (> 10 mins)
        if ($ticket->needsSync(10)) {
            try {
                $external = $this->ticketApi->getTicket($ticket->external_ticket_id);
                $ticket->update([
                    'status'        => $external['status'],
                    'external_data' => $external,
                    'last_synced_at' => now(),
                ]);
            } catch (\Throwable) {
                // Non-fatal: continue with cached data
            }
        }

        $ticket->load('asset');

        return view('user.tickets.show', compact('ticket'));
    }

    /**
     * Refresh ticket status via API (AJAX / Livewire polling).
     */
    public function refresh(AssetTicket $ticket): \Illuminate\Http\JsonResponse
    {
        abort_if($ticket->user_id !== auth()->id(), 403);

        try {
            $external = $this->ticketApi->getTicket($ticket->external_ticket_id);
            $ticket->update([
                'status'         => $external['status'],
                'external_data'  => $external,
                'last_synced_at' => now(),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Could not sync ticket status.'], 503);
        }

        return response()->json([
            'status'         => $ticket->status,
            'badge_color'    => $ticket->status_badge_color,
            'last_synced_at' => $ticket->last_synced_at->diffForHumans(),
        ]);
    }
}
