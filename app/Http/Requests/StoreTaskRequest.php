<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth sudah ditangani middleware
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'priority'    => ['required', 'in:low,medium,high,urgent'],
            'status'      => ['required', 'in:pending,in_progress,completed,cancelled'],
            'due_date'    => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Judul tugas wajib diisi.',
            'title.min'           => 'Judul tugas minimal 3 karakter.',
            'title.max'           => 'Judul tugas maksimal 255 karakter.',
            'category_id.exists'  => 'Kategori yang dipilih tidak valid.',
            'priority.in'         => 'Prioritas harus salah satu dari: low, medium, high, urgent.',
            'status.in'           => 'Status tidak valid.',
            'due_date.after_or_equal' => 'Tanggal deadline tidak boleh di masa lalu.',
        ];
    }
}