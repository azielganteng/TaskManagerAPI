<?php

namespace App\Http\Requests;

// Trait berisi aturan validasi Task yang dipakai bersama saat membuat maupun memperbarui data
trait TaskRules
{
    /**
     * Aturan validasi Task; jika $partial true, setiap field hanya divalidasi bila dikirim.
     *
     * @return array<string, string>
     */
    protected function taskRules(bool $partial = false): array
    {
        $prefix = $partial ? 'sometimes|' : '';

        return [
            'title' => $prefix.'required|string|max:255',
            'description' => $prefix.'required|string|max:255',
            'status' => $prefix.'required|in:pending,completed',
            'priority' => $prefix.'required|in:low,medium,high',
            'deadline' => $prefix.'nullable|date',
        ];
    }
}
