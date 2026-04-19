<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestMaster;

class TestComparisonController extends Controller
{
    public function index()
    {
        $data = TestMaster::with(['test.franchise'])
            ->where('is_active', 1)
            ->get()
            ->groupBy('category'); // group by category

        return view('patient.testComparison', compact('data'));
    }
}
