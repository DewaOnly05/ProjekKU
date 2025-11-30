<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Student;
use App\Models\Grade;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    /**
     * Dashboard Guru
     */
    public function dashboard()
    {
        $teacher = Auth::user();
        $tahunAjaranAktif = AcademicYear::active()->first();

        $data = [
            'total_mapel' => Subject::byTeacher($teacher->id)->count(),
            'total_nilai_input' => Grade::where('teacher_id', $teacher->id)->count(),
            'tahun_ajaran_aktif' => $tahunAjaranAktif,
            'mapel_diampu' => Subject::byTeacher($teacher->id)->get(),
        ];

        return view('teacher.dashboard', $data);
    }

    /**
     * Daftar Mata Pelajaran yang Diampu
     */
    public function subjects()
    {
        $subjects = Subject::byTeacher(Auth::id())->with('grades')->get();
        return view('teacher.subjects.index', compact('subjects'));
    }

    /**
     * Input Nilai - Pilih Kelas dan Mata Pelajaran
     */
    public function inputNilai()
    {
        $subjects = Subject::byTeacher(Auth::id())->active()->get();
        return view('teacher.grades.input', compact('subjects'));
    }

    /**
     * Daftar Siswa untuk Input Nilai
     */
    public function inputNilaiSiswa(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'kelas' => 'required|string',
        ]);

        $subject = Subject::findOrFail($request->subject_id);
        $students = Student::where('kelas', $request->kelas)->active()->get();
        $tahunAjaranAktif = AcademicYear::active()->first();

        // Ambil nilai yang sudah ada
        $existingGrades = Grade::where('subject_id', $subject->id)
            ->where('academic_year_id', $tahunAjaranAktif->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->groupBy('student_id');

        return view('teacher.grades.input-siswa', compact('subject', 'students', 'existingGrades', 'tahunAjaranAktif'));
    }

    /**
     * Store Nilai
     */
    public function storeNilai(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'jenis_nilai' => 'required|in:harian,tugas,quiz,uts,uas,praktik,projek',
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.nilai' => 'nullable|numeric|min:0|max:100',
            'grades.*.keterangan' => 'nullable|string',
        ]);

        foreach ($request->grades as $gradeData) {
            if (isset($gradeData['nilai']) && $gradeData['nilai'] !== null) {
                Grade::updateOrCreate(
                    [
                        'student_id' => $gradeData['student_id'],
                        'subject_id' => $request->subject_id,
                        'academic_year_id' => $request->academic_year_id,
                        'jenis_nilai' => $request->jenis_nilai,
                    ],
                    [
                        'teacher_id' => Auth::id(),
                        'nilai' => $gradeData['nilai'],
                        'keterangan' => $gradeData['keterangan'] ?? null,
                        'tanggal_input' => now(),
                    ]
                );
            }
        }

        return redirect()->route('teacher.input-nilai')->with('success', 'Nilai berhasil disimpan!');
    }

    /**
     * Rekap Nilai per Mata Pelajaran
     */
    public function rekapNilai()
    {
        $subjects = Subject::byTeacher(Auth::id())->active()->get();
        return view('teacher.grades.rekap', compact('subjects'));
    }

    /**
     * Detail Rekap Nilai
     */
    public function rekapNilaiDetail(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'kelas' => 'required|string',
        ]);

        $subject = Subject::findOrFail($request->subject_id);
        $students = Student::where('kelas', $request->kelas)->active()->get();
        $tahunAjaranAktif = AcademicYear::active()->first();

        // Ambil semua nilai
        $grades = Grade::where('subject_id', $subject->id)
            ->where('academic_year_id', $tahunAjaranAktif->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->with('student')
            ->get()
            ->groupBy('student_id');

        // Hitung rata-rata per siswa
        $rekapData = [];
        foreach ($students as $student) {
            $studentGrades = $grades->get($student->id, collect());
            
            $nilaiHarian = $studentGrades->where('jenis_nilai', 'harian')->avg('nilai');
            $nilaiTugas = $studentGrades->where('jenis_nilai', 'tugas')->avg('nilai');
            $nilaiUTS = $studentGrades->where('jenis_nilai', 'uts')->avg('nilai');
            $nilaiUAS = $studentGrades->where('jenis_nilai', 'uas')->avg('nilai');

            // Hitung nilai akhir (bobot bisa disesuaikan)
            $nilaiAkhir = ($nilaiHarian * 0.2) + ($nilaiTugas * 0.2) + ($nilaiUTS * 0.3) + ($nilaiUAS * 0.3);

            $rekapData[] = [
                'student' => $student,
                'nilai_harian' => $nilaiHarian,
                'nilai_tugas' => $nilaiTugas,
                'nilai_uts' => $nilaiUTS,
                'nilai_uas' => $nilaiUAS,
                'nilai_akhir' => $nilaiAkhir,
                'predikat' => $this->getPredikat($nilaiAkhir),
                'tuntas' => $nilaiAkhir >= $subject->kkm,
            ];
        }

        return view('teacher.grades.rekap-detail', compact('subject', 'rekapData', 'tahunAjaranAktif'));
    }

    /**
     * Helper: Get Predikat
     */
    private function getPredikat($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }
}