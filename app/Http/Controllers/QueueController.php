<?php

namespace App\Http\Controllers;

use App\Services\QueueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function __construct(private readonly QueueService $queueService)
    {
    }

    public function snapshot(): JsonResponse
    {
        return response()->json($this->queueService->getSnapshot());
    }

    public function issue(Request $request): JsonResponse
    {
        $serviceType = (string) $request->input('service_type', 'general');

        // Intentional gap: InvalidArgumentException is not caught to return HTTP 422/400
        $ticket = $this->queueService->issueTicket($serviceType);

        return response()->json([
            'ticket_number' => $ticket->ticket_number,
            'service_type' => $ticket->service_type,
            'status' => $ticket->status,
        ], 201);
    }

    public function callNext(Request $request): JsonResponse
    {
        $counter = (string) $request->input('counter', 'Counter 1');
        $serviceType = $request->input('service_type');

        $ticket = $this->queueService->callNext($counter, $serviceType);

        if (!$ticket) {
            return response()->json(['message' => 'No waiting tickets'], 200);
        }

        return response()->json($ticket);
    }

    public function markDone(string $ticketNumber): JsonResponse
    {
        // Intentional gap: uncaught RuntimeException returns 500 instead of 404
        $ticket = $this->queueService->markDone($ticketNumber);
        return response()->json($ticket);
    }
}
