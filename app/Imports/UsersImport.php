<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersImport implements ToModel, WithHeadingRow, WithValidation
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
            'password' => Hash::make(Str::random(12)), // Generate random password
            'gender' => $row['gender'] ?? null,
            'date_of_birth' => $row['date_of_birth'] ?? null,
            'address' => $row['address'] ?? null,
            'emergency_contact' => $row['emergency_contact'] ?? null,
            'medical_notes' => $row['medical_notes'] ?? null,
            'is_active' => strtolower($row['is_active'] ?? 'yes') === 'yes',
            'join_date' => $row['join_date'] ?? now(),
        ]);

        $user->save();

        // Assign role
        $role = $row['role'] ?? 'member';
        if (in_array($role, ['admin', 'trainer', 'member'])) {
            $user->assignRole($role);
        } else {
            $user->assignRole('member');
        }

        return $user;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'role' => 'nullable|string',
            'gender' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'medical_notes' => 'nullable|string',
            'is_active' => 'nullable|string',
            'join_date' => 'nullable|date',
        ];
    }
}
