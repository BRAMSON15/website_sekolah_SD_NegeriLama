<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Services\AdminTeacherService;
use App\Services\WebsiteContentService;

class AdminTeacherController extends Controller
{
    public function __construct(
        protected WebsiteContentService $websiteService,
        protected AdminTeacherService $teacherService
    ) {}

    public function index()
    {
        $settings = $this->websiteService->getSettings();
        $teachers = $this->teacherService->getTeachers();

        return view('admin.teachers.index', compact('settings', 'teachers'));
    }

    public function create()
    {
        $settings = $this->websiteService->getSettings();
        $teacher = new User();

        return view('admin.teachers.form', compact('settings', 'teacher'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:50', 'unique:users,nip'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'subject' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap guru wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar untuk guru lain.',
        ]);

        $this->teacherService->createTeacher($validated);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Akun Guru berhasil ditambahkan!');
    }

    public function edit(User $teacher)
    {
        $settings = $this->websiteService->getSettings();

        return view('admin.teachers.form', compact('settings', 'teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:50', 'unique:users,nip,' . $teacher->id],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $teacher->id],
            'subject' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap guru wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar untuk guru lain.',
        ]);

        $this->teacherService->updateTeacher($teacher, $validated);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data Akun Guru berhasil diperbarui!');
    }

    public function destroy(User $teacher)
    {
        $this->teacherService->deleteTeacher($teacher);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Akun Guru berhasil dihapus.');
    }
}
