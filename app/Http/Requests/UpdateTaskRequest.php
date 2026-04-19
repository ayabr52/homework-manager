<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject' => 'required|string|max:255',
            'description' => 'required|string',

            // وقت البداية
            'start_at' => 'required|date',

            // وقت النهاية (لازم يكون بعد أو يساوي البداية)
            'end_at' => 'required|date|after_or_equal:start_at',

            // الحالة
            'is_done' => 'nullable|boolean',
        ];
    }
}
