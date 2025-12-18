<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Criteria;

class TopsisController extends Controller
{


public function index()
{
    // Ambil bobot AHP dari database
    $criteria = Criteria::with('weight')->orderBy('id')->get();
    $weights = $criteria->pluck('weight.weight')->toArray();

    // Ambil nilai guru
    $teachers = Teacher::with('scores')
    ->whereHas('scores', function ($q) {
        $q->whereIn('criteria_id', [1,2,3,4,5]);
    })
    ->get()
    ->filter(fn ($t) => $t->scores->count() === 5);


    // ==========================
    // 1️⃣ Matriks Keputusan
    // ==========================
    $matrix = [];
    foreach ($teachers as $t) {
        foreach ($criteria as $c) {
            $matrix[$t->id][] =
                $t->scores->where('criteria_id', $c->id)->first()->score;
        }
    }

    // ==========================
    // 2️⃣ Normalisasi
    // ==========================
    $normalized = [];
    for ($j = 0; $j < count($weights); $j++) {
        $sum = 0;
        foreach ($matrix as $row) {
            $sum += pow($row[$j], 2);
        }
        $divider = sqrt($sum);

        foreach ($matrix as $i => $row) {
            $normalized[$i][$j] = $row[$j] / $divider;
        }
    }

    // ==========================
    // 3️⃣ Normalisasi Terbobot
    // ==========================
    $weighted = [];
    foreach ($normalized as $i => $row) {
        foreach ($row as $j => $value) {
            $weighted[$i][$j] = $value * $weights[$j];
        }
    }

    // ==========================
    // 4️⃣ Solusi Ideal
    // ==========================
    $idealPlus = [];
    $idealMin = [];

    for ($j = 0; $j < count($weights); $j++) {
        $column = array_column($weighted, $j);
        $idealPlus[$j] = max($column);
        $idealMin[$j] = min($column);
    }

    // ==========================
    // 5️⃣ Jarak & Preferensi
    // ==========================
    $results = [];

    foreach ($weighted as $i => $row) {
        $dPlus = 0;
        $dMin = 0;

        foreach ($row as $j => $value) {
            $dPlus += pow($value - $idealPlus[$j], 2);
            $dMin  += pow($value - $idealMin[$j], 2);
        }

        $dPlus = sqrt($dPlus);
        $dMin  = sqrt($dMin);

        $preference = $dMin / ($dPlus + $dMin);

        $rawResults[] = [
            'teacher_id' => $i,
            'teacher'    => Teacher::find($i)->name,
            'score'      => $preference
        ];
    }

    // ==========================
    // 6️⃣ Ranking
    // ==========================
    $rankedResults = $rawResults;
    usort($rankedResults, fn($a, $b) => $b['score'] <=> $a['score']);

    // usort($results, fn($a, $b) => $b['score'] <=> $a['score']);

    return view('topsis', compact(
        'criteria',
        'teachers',
        'weights',
        'matrix',
        'normalized',
        'weighted',
        'idealPlus',
        'idealMin',
        'rawResults',
        'rankedResults'
    ));
}

}
