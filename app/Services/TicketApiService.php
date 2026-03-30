<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\TicketIntegration;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TicketApiService
{
    private ?TicketIntegration $integration = null;

    private function client(): PendingRequest
    {
        $this->integration ??= TicketIntegration::where('is_active', true)->firstOrFail();

        return Http::baseUrl($this->integration->base_url)
            ->timeout($this->integration->timeout)
            ->retry($this->integration->retry_attempts, 500)
            ->withHeaders(array_merge(
                ['Authorization' => 'Bearer ' . decrypt($this->integration->api_key)],
                $this->integration->headers ?? []
            ))
            ->acceptJson();
    }

    /**
     * Create a ticket in the external system.
     *
     * @throws \Illuminate\Http\Client\RequestException
     */
    public function createTicket(array $payload): array
    {
        $response = $this->client()
            ->post('/tickets', $payload)
            ->throw();

        Log::info('Ticket created', ['external_id' => $response->json('id')]);

        return $response->json();
    }

    /**
     * Fetch a ticket's current status from the external system.
     *
     * @throws \Illuminate\Http\Client\RequestException
     */
    public function getTicket(string $externalId): array
    {
        return $this->client()
            ->get("/tickets/{$externalId}")
            ->throw()
            ->json();
    }
}
