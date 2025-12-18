<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DataController extends Controller
{
    public function render(): View
    {
        return view('layouts.app');
    }
}
