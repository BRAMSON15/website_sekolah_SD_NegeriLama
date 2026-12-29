<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminTeacherService
{
    public function getTeachers()
    {
        return User::where('role', 'guru')->orderBy('name')->paginate(10);
    }

    public function createTeacher(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'nip' => $data['nip'],
            'email' => $data['email'] ?: strtolower(str_replace(' ', '', $data['name'])) . '@sdnegerilama.sch.id',
            'subject' => $data['subject'] ?: 'Guru Kelas',
            'role' => 'guru',
            'password' => Hash::make($data['nip']),
        ]);
    }

    public function updateTeacher(User $teacher, array $data): User
    {
        $teacher->update([
            'name' => $data['name'],
            'nip' => $data['nip'],
            'email' => $data['email'] ?: $teacher->email,
            'subject' => $data['subject'] ?: $teacher->subject,
            'password' => Hash::make($data['nip']),
        ]);

        return $teacher;
    }

    public function deleteTeacher(User $teacher): void
    {
        $teacher->delete();
    }
}
