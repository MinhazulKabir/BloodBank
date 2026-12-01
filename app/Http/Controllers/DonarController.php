<?php

namespace App\Http\Controllers;

use App\Profile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonarController extends Controller
{
    /**
     * List blood donors with grouped search, blood group, and availability filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'blood_group', 'status']);

        $donar = Profile::query()
            ->filter($filters)
            ->orderByRaw("CASE WHEN LOWER(status) = 'available' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $bloodCounts = Profile::availableCountsByBloodGroup();

        return view('donar', compact('donar', 'bloodCounts', 'filters'));
    }

    /**
     * Show an individual donor's public profile.
     */
    public function show(int $id): View
    {
        $donar = Profile::findOrFail($id);

        return view('donarInfo', compact('donar'));
    }
}
