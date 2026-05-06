<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::where('is_active', true)
            ->latest()
            ->get();

        return view('frontend.career.index', compact('careers'));
    }

    public function show($slug)
    {
        $career = Career::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Get some other openings for the sidebar/bottom
        $otherCareers = Career::where('is_active', true)
            ->where('id', '!=', $career->id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.career.detail', compact('career', 'otherCareers'));
    }
}
