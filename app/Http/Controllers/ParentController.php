<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\AcademicYear;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    /**
     * Dashboard Orang Tua
     */
    public function dashboard()
    {
        $parent = Auth::user()->parentProfile;
        
        if (!$parent) {
            return redirect()->route('login')->with('error', 'Data orang tua tidak ditemukan. Hubungi administrator.');
        }

        $student = $parent->student;
        $tahunAjaranAktif = AcademicYear::active()->first();

        // Ambil nilai terbaru
        $recentGrades = Grade::byStudent($student->id)
            ->byAcademicYear($tahunAjaranAktif->id)
            ->with(['subject', 'teacher'])
            ->orderBy('tanggal_input', 'desc')
            ->limit(5)
            ->get();

        $data = [
            'student' => $student,
            'tahun_ajaran_aktif' => $tahunAjaranAktif,
            'recent_grades' => $recentGrades,
        ];

        return view('parent.dashboard', $data);
    }

    /**
     * Lihat Semua Nilai Anak
     */
    public function viewGrades()
    {
        $parent = Auth::user()->parentProfile;
        $student = $parent->student;
        $tahunAjaranAktif = AcademicYear::active()->first();

        // Ambil semua nilai dikelompokkan per mata pelajaran
        $grades = Grade::byStudent($student->id)
            ->byAcademicYear($tahunAjaranAktif->id)
            ->with(['subject', 'teacher'])
            ->orderBy('tanggal_input', 'desc')
            ->get()
            ->groupBy('subject_id');

        return view('parent.grades.index', compact('student', 'grades', 'tahunAjaranAktif'));
    }

    /**
     * Detail Nilai per Mata Pelajaran
     */
    public function viewGradeDetail($subjectId)
    {
        $parent = Auth::user()->parentProfile;
        $student = $parent->student;
        $tahunAjaranAktif = AcademicYear::active()->first();

        $subject = Subject::findOrFail($subjectId);

        // Ambil semua nilai untuk mata pelajaran ini
        $grades = Grade::byStudent($student->id)
            ->bySubject($subjectId)
            ->byAcademicYear($tahunAjaranAktif->id)
            ->orderBy('jenis_nilai')
            ->orderBy('tanggal_input', 'desc')
            ->get()
            ->groupBy('jenis_nilai');

        // Hitung rata-rata per jenis
        $summary = [];
        foreach ($grades as $jenis => $nilaiList) {
            $summary[$jenis] = [
                'count' => $nilaiList->count(),
                'average' => $nilaiList->avg('nilai'),
                'grades' => $nilaiList,
            ];
        }

        // Hitung nilai akhir
        $nilaiHarian = $grades->get('harian', collect())->avg('nilai') ?? 0;
        $nilaiTugas = $grades->get('tugas', collect())->avg('nilai') ?? 0;
        $nilaiUTS = $grades->get('uts', collect())->avg('nilai') ?? 0;
        $nilaiUAS = $grades->get('uas', collect())->avg('nilai') ?? 0;

        $nilaiAkhir = ($nilaiHarian * 0.2) + ($nilaiTugas * 0.2) + ($nilaiUTS * 0.3) + ($nilaiUAS * 0.3);

        return view('parent.grades.detail', compact(
            'student',
            'subject',
            'summary',
            'nilaiAkhir',
            'tahunAjaranAktif'
        ));
    }

    /**
     * Perkembangan Akademik
     */
    public function academicProgress()
    {
        $parent = Auth::user()->parentProfile;
        $student = $parent->student;
        $tahunAjaranAktif = AcademicYear::active()->first();

        // Ambil semua mata pelajaran yang ada nilainya
        $subjects = Subject::whereHas('grades', function ($query) use ($student, $tahunAjaranAktif) {
            $query->where('student_id', $student->id)
                  ->where('academic_year_id', $tahunAjaranAktif->id);
        })->with(['grades' => function ($query) use ($student, $tahunAjaranAktif) {
            $query->where('student_id', $student->id)
                  ->where('academic_year_id', $tahunAjaranAktif->id);
        }])->get();

        // Hitung statistik per mata pelajaran
        $progressData = [];
        foreach ($subjects as $subject) {
            $grades = $subject->grades;
            
            $nilaiHarian = $grades->where('jenis_nilai', 'harian')->avg('nilai') ?? 0;
            $nilaiTugas = $grades->where('jenis_nilai', 'tugas')->avg('nilai') ?? 0;
            $nilaiUTS = $grades->where('jenis_nilai', 'uts')->avg('nilai') ?? 0;
            $nilaiUAS = $grades->where('jenis_nilai', 'uas')->avg('nilai') ?? 0;

            $nilaiAkhir = ($nilaiHarian * 0.2) + ($nilaiTugas * 0.2) + ($nilaiUTS * 0.3) + ($nilaiUAS * 0.3);

            $progressData[] = [
                'subject' => $subject,
                'nilai_akhir' => round($nilaiAkhir, 2),
                'predikat' => $this->getPredikat($nilaiAkhir),
                'tuntas' => $nilaiAkhir >= $subject->kkm,
                'kkm' => $subject->kkm,
            ];
        }

        // Hitung rata-rata keseluruhan
        $rataRataKeseluruhan = collect($progressData)->avg('nilai_akhir');

        return view('parent.progress', compact('student', 'progressData', 'rataRataKeseluruhan', 'tahunAjaranAktif'));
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