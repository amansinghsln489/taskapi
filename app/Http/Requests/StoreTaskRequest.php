<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth handled by middleware
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,completed',
            'due_date'    => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // 2MB
        ];
    }
}
