<?php

namespace App\Services;

use App\Models\Ticket;
use App\Support\TicketFormatter;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use RuntimeException;

class QueueService
{
    private const ALLOWED_SERVICES = ['general', 'priority', 'billing'];

    public function issueTicket(string $serviceType = 'general'): Ticket
    {
        $normalized = strtolower(trim($serviceType));

        if (!in_array($normalized, self::ALLOWED_SERVICES, true)) {
            throw new InvalidArgumentException("Unsupported service type: {$serviceType}");
        }

        $nextSeq = Ticket::count() + 1;

        return Ticket::create([
            'ticket_number' => TicketFormatter::formatTicketCode($normalized, $nextSeq),
            'service_type' => $normalized,
            'status' => 'waiting',
        ]);
    }

    public function getSnapshot(): array
    {
        return [
            'waiting' => Ticket::where('status', 'waiting')->orderBy('id')->get()->toArray(),
            'called' => Ticket::where('status', 'called')->orderByDesc('called_at')->get()->toArray(),
            'done' => Ticket::where('status', 'done')->orderByDesc('updated_at')->limit(20)->get()->toArray(),
        ];
    }

    public function callNext(string $counterName, ?string $serviceType = null): ?Ticket
    {
        $query = Ticket::where('status', 'waiting');

        if ($serviceType) {
            $query->where('service_type', strtolower(trim($serviceType)));
        }

        $ticket = $query
            ->orderByRaw("CASE WHEN service_type = 'priority' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->first();

        if (!$ticket) {
            return null;
        }

        $ticket->update([
            'status' => 'called',
            'counter' => $counterName,
            'called_at' => Carbon::now(),
        ]);

        return $ticket;
    }

    public function markDone(string $ticketNumber): Ticket
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->first();

        if (!$ticket) {
            throw new RuntimeException("Ticket not found: {$ticketNumber}");
        }

        $ticket->update(['status' => 'done']);
        return $ticket;
    }

    public function skipTicket(string $ticketNumber): Ticket
    {
        throw new RuntimeException('Skipping tickets is not implemented yet');
    }
}
