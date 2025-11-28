<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendEventRequest;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function __construct(
        private EventService $service
    ) {}

    public function send(SendEventRequest $request): JsonResponse
    {
        $this->service->storeEvent(
            $request->event,
            $request->entity_id
        );

        return response()->json(['status' => 'ok']);
    }
}
