<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;

class EventService
{
    private const KEY_PREFIX = 'event_counter:';

    public function storeEvent(string $event, int $id): void
    {
        $key = self::KEY_PREFIX . $event;

        // Увеличиваем счётчик в Redis (очень быстро)
        Redis::hincrby($key, $id, 1);
    }
}
