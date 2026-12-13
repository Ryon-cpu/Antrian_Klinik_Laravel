<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClinicEvent;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventStreamController extends Controller
{
    public function publicStream(Request $request): StreamedResponse
    {
        return $this->stream($request, 'public');
    }

    public function staffStream(Request $request): StreamedResponse
    {
        return $this->stream($request, 'staff');
    }

    private function stream(Request $request, string $audience): StreamedResponse
    {
        $hasLastEventId = $request->headers->has('Last-Event-ID');
        $lastEventId = max(0, (int) $request->header('Last-Event-ID', 0));

        return response()->stream(function () use ($audience, $hasLastEventId, $lastEventId): void {
            echo "retry: 3000\n\n";

            if (! $hasLastEventId) {
                $lastEventId = (int) ClinicEvent::query()
                    ->where('audience', $audience)
                    ->max('id');
                echo "id: {$lastEventId}\n\n";
            }

            $events = ClinicEvent::query()
                ->where('audience', $audience)
                ->where('id', '>', $lastEventId)
                ->orderBy('id')
                ->limit(100)
                ->get();

            foreach ($events as $event) {
                echo "id: {$event->id}\n";
                echo "event: {$event->event_name}\n";
                echo 'data: '.json_encode($event->data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n\n";
            }

            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();
        }, 200, [
            'Content-Type' => 'text/event-stream; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-transform',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
