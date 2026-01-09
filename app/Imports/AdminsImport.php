<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Check if user with email already exists
        $existingUser = User::where('email', $row['email'])->first();
        if ($existingUser) {
            return null; // Skip existing users
        }

        $user = new User([
            'name' => $row['name'],
            'email' => $row['email'],
            'phone' => $row['phone'] ?? null,
            'password' => Hash::make(Str::random(12)),
            'is_active' => strtolower($row['is_active'] ?? 'yes') === 'yes',
            'join_date' => $row['join_date'] ?? now(),
        ]);

        $user->save();
        $user->assignRole('admin');

        return $user;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'nullable|string',
            'join_date' => 'nullable|date',
        ];
    }
}
