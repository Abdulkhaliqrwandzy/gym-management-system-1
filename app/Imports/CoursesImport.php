<?php

namespace App\Imports;

use App\Models\Course;
use App\Models\Trainer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Str;

class CoursesImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Try to find trainer by name
        $trainer = Trainer::where('name', $row['trainer'])->first();

        return new Course([
            'name' => $row['name'],
            'slug' => Str::slug($row['name']),
            'description' => $row['description'] ?? null,
            'trainer_id' => $trainer?->id,
            'max_members' => $row['max_members'] ?? 20,
            'price_per_session' => $row['price_per_session'] ?? 0,
            'difficulty_level' => $row['difficulty_level'] ?? 'beginner',
            'is_active' => strtolower($row['is_active'] ?? 'yes') === 'yes',
            'current_members' => $row['current_members'] ?? 0,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trainer' => 'nullable|string',
            'max_members' => 'nullable|integer|min:1',
            'price_per_session' => 'nullable|numeric|min:0',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'is_active' => 'nullable|string',
            'current_members' => 'nullable|integer|min:0',
        ];
    }
}
