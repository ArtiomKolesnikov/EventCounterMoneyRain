<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendEventRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'event' => 'required|string|in:view,click,answer',
            'entity_id' => 'required|integer|min:1',
        ];
    }
}
