<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Teacher;
use App\Models\Criteria;
use App\Models\TeacherScore;

class TeacherImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx'
        ]);

        $rows = Excel::toArray([], $request->file('file'))[0];

        $header = array_shift($rows);

        foreach ($rows as $row) {
            $teacher = Teacher::create([
                'name' => $row[0]
            ]);

            foreach (Criteria::all() as $index => $criteria) {
                TeacherScore::create([
                    'teacher_id' => $teacher->id,
                    'criteria_id' => $criteria->id,
                    'score' => $row[$index + 1]
                ]);
            }
        }

        return back()->with('success', 'Data berhasil diimport');
    }
}

