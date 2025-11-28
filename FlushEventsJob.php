<?php

namespace App\Jobs;

use App\Models\EventStat;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Redis;
use Illuminate\Contracts\Queue\ShouldQueue;

class FlushEventsJob implements ShouldQueue
{
    use Queueable;

    private const EVENTS = ['view', 'click', 'answer'];

    public function handle(): void
    {
        foreach (self::EVENTS as $event) {

            $key = "event_counter:$event";
            $data = Redis::hgetall($key);

            if (empty($data)) {
                continue;
            }

            foreach ($data as $entityId => $count) {
                EventStat::updateOrCreate(
                    [
                        'event' => $event,
                        'entity_id' => $entityId,
                    ],
                    [
                        'count' => \DB::raw("count + {$count}")
                    ]
                );
            }

            Redis::del($key);
        }
    }
}
