<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criteria;
use App\Models\CriteriaWeight;
use Illuminate\Support\Facades\DB;


class AhpController extends Controller
{
    public function index()
    {
        $criteria = Criteria::with('weight')->orderBy('id')->get();

        return view('form', compact('criteria'));
    }
    public function calculate(Request $request)
    {
        $matrix = $request->matrix;
        $n = 5;

        // HITUNG AHP
        $colSum = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSum[$j] += $matrix[$i][$j];
            }
        }

        $normalized = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $matrix[$i][$j] / $colSum[$j];
            }
        }

        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $weights[$i] = array_sum($normalized[$i]) / $n;
        }

        // =========================
        // SIMPAN KE DATABASE
        // =========================
        DB::transaction(function () use ($weights) {

            $criteria = Criteria::orderBy('id')->get();

            foreach ($criteria as $index => $c) {
                CriteriaWeight::updateOrCreate(
                    ['criteria_id' => $c->id],
                    ['weight' => $weights[$index]]
                );
            }
        });

        return redirect()->back()->with('success', 'Bobot berhasil disimpan & diperbarui');
    }

}
