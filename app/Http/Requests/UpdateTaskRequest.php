<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya pemilik tugas atau admin yang bisa update
        $task = $this->route('task');
        return $this->user()->isAdmin() || $task->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes', 'required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'priority'    => ['sometimes', 'required', 'in:low,medium,high,urgent'],
            'status'      => ['sometimes', 'required', 'in:pending,in_progress,completed,cancelled'],
            'due_date'    => ['nullable', 'date'],
        ];
    }
}
