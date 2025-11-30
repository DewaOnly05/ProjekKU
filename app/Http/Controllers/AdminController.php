<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Subject;
use App\Models\AcademicYear;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $data = [
            'total_siswa' => Student::count(),
            'total_guru' => User::role('guru')->count(),
            'total_orangtua' => User::role('orangtua')->count(),
            'total_mapel' => Subject::count(),
            'tahun_ajaran_aktif' => AcademicYear::active()->first(),
        ];

        return view('admin.dashboard', $data);
    }

    /**
     * Manage Users - Index
     */
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Create User - Form
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Store User
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,guru,orangtua',
            'is_active' => 'boolean',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Edit User - Form
     */
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update User
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,guru,orangtua',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->is_active ?? true,
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate!');
    }

    /**
     * Delete User
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus!');
    }

    /**
     * Manage Students
     */
    public function students()
    {
        $students = Student::orderBy('nama_lengkap')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    /**
     * Create Student - Form
     */
    public function createStudent()
    {
        return view('admin.students.create');
    }

    /**
     * Store Student
     */
    public function storeStudent(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:students,nisn|max:20',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        Student::create($request->all());

        return redirect()->route('admin.students')->with('success', 'Siswa berhasil ditambahkan!');
    }

    /**
     * Edit Student - Form
     */
    public function editStudent($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update Student
     */
    public function updateStudent(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nisn' => 'required|max:20|unique:students,nisn,' . $id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $student->update($request->all());

        return redirect()->route('admin.students')->with('success', 'Data siswa berhasil diupdate!');
    }

    /**
     * Delete Student
     */
    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students')->with('success', 'Siswa berhasil dihapus!');
    }

    /**
     * Manage Subjects
     */
    public function subjects()
    {
        $subjects = Subject::with('teacher')->orderBy('nama_mapel')->paginate(10);
        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Create Subject - Form
     */
    public function createSubject()
    {
        $teachers = User::role('guru')->active()->get();
        return view('admin.subjects.create', compact('teachers'));
    }

    /**
     * Store Subject
     */
    public function storeSubject(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:subjects,kode_mapel|max:20',
            'nama_mapel' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:users,id',
            'kelas' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'kkm' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        Subject::create($request->all());

        return redirect()->route('admin.subjects')->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    /**
     * Edit Subject - Form
     */
    public function editSubject($id)
    {
        $subject = Subject::findOrFail($id);
        $teachers = User::role('guru')->active()->get();
        return view('admin.subjects.edit', compact('subject', 'teachers'));
    }

    /**
     * Update Subject
     */
    public function updateSubject(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $request->validate([
            'kode_mapel' => 'required|max:20|unique:subjects,kode_mapel,' . $id,
            'nama_mapel' => 'required|string|max:255',
            'teacher_id' => 'nullable|exists:users,id',
            'kelas' => 'nullable|string',
            'jurusan' => 'nullable|string',
            'kkm' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $subject->update($request->all());

        return redirect()->route('admin.subjects')->with('success', 'Mata pelajaran berhasil diupdate!');
    }

    /**
     * Delete Subject
     */
    public function deleteSubject($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('admin.subjects')->with('success', 'Mata pelajaran berhasil dihapus!');
    }

    /**
     * Manage Academic Years
     */
    public function academicYears()
    {
        $academicYears = AcademicYear::orderBy('tahun_ajaran', 'desc')->paginate(10);
        return view('admin.academic-years.index', compact('academicYears'));
    }

    /**
     * Activate Academic Year
     */
    public function activateAcademicYear($id)
    {
        $academicYear = AcademicYear::findOrFail($id);
        $academicYear->activate();

        return redirect()->route('admin.academic-years')->with('success', 'Tahun ajaran berhasil diaktifkan!');
    }
}