<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentAuthController extends Controller
{
    /**
     * Show Parent Login Form
     */
    public function showLoginForm()
    {
        return view('auth.parent-login');
    }

    /**
     * Handle Parent Login (NISN + Nama Orang Tua)
     */
    public function login(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string',
            'nama_orangtua' => 'required|string',
        ]);

        // Cari siswa berdasarkan NISN
        $student = Student::where('nisn', $request->nisn)->first();

        if (!$student) {
            return back()->withErrors([
                'nisn' => 'NISN tidak ditemukan.',
            ])->onlyInput('nisn');
        }

        // Cari orang tua berdasarkan nama
        $parent = ParentModel::where('student_id', $student->id)
            ->where(function ($query) use ($request) {
                $query->where('nama_ayah', 'LIKE', '%' . $request->nama_orangtua . '%')
                      ->orWhere('nama_ibu', 'LIKE', '%' . $request->nama_orangtua . '%');
            })
            ->first();

        if (!$parent) {
            return back()->withErrors([
                'nama_orangtua' => 'Nama orang tua tidak sesuai.',
            ])->onlyInput('nisn');
        }

        // Cek apakah orang tua sudah punya akun user
        if (!$parent->user_id) {
            return back()->withErrors([
                'message' => 'Akun belum terdaftar. Silakan hubungi administrator.',
            ])->onlyInput('nisn');
        }

        // Login user
        Auth::loginUsingId($parent->user_id);

        $request->session()->regenerate();

        return redirect()->intended(route('parent.dashboard'));
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('parent.login');
    }
}