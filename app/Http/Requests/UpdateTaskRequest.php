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
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'status'      => 'sometimes|in:pending,in_progress,completed',
            'due_date'    => 'sometimes|nullable|date',
            'category_id' => 'sometimes|required|exists:categories,id',
            'file'        => 'sometimes|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
