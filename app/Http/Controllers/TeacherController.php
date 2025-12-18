<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Criteria;
use App\Models\TeacherScore;

class TeacherController extends Controller
{
    /**
     * Tampilkan seluruh data guru + nilai kriterianya
     */
    public function index()
    {
        $teachers = Teacher::with('scores.criteria')
            ->orderBy('id')
            ->get();

        $criteria = Criteria::orderBy('id')->get();

        return view('data', compact('teachers', 'criteria'));
    }

    /**
     * Simpan data guru baru + nilai kriteria
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'scores.*' => 'required|numeric|min:1|max:5'
        ]);

        $teacher = Teacher::create([
            'name' => $request->name
        ]);

        foreach ($request->scores as $criteria_id => $score) {
            TeacherScore::create([
                'teacher_id' => $teacher->id,
                'criteria_id' => $criteria_id,
                'score' => $score
            ]);
        }

        return redirect()->route('data')
            ->with('success', 'Data guru berhasil ditambahkan');
    }

    /**
     * Form edit data guru
     */
    public function edit(Teacher $teacher)
    {
        $teacher->load('scores');
        $criteria = Criteria::orderBy('id')->get();

        return view('data-edit', compact('teacher', 'criteria'));
    }

    /**
     * Update data guru + nilai kriteria
     */
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string',
            'scores.*' => 'required|numeric|min:1|max:5'
        ]);

        $teacher->update([
            'name' => $request->name
        ]);

        foreach ($request->scores as $criteria_id => $score) {
            TeacherScore::updateOrCreate(
                [
                    'teacher_id' => $teacher->id,
                    'criteria_id' => $criteria_id
                ],
                [
                    'score' => $score
                ]
            );
        }

        return redirect()->route('data')
            ->with('success', 'Data guru berhasil diperbarui');
    }

    /**
     * Hapus data guru (nilai ikut terhapus via FK / relasi)
     */
    public function destroy(Teacher $teacher)
    {
        // Jika FK cascade aktif, baris ini SEBENARNYA tidak wajib
        $teacher->scores()->delete();

        $teacher->delete();

        return redirect()->route('data')
            ->with('success', 'Data guru berhasil dihapus');
    }
}
