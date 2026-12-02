<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    /**
     * List blood donors with grouped search, blood group, status, and eligibility filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'blood_group', 'status', 'eligible']);

        $donors = Profile::query()
            ->filter($filters)
            ->orderByRaw("CASE WHEN LOWER(status) = 'available' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $bloodCounts = Profile::availableCountsByBloodGroup();

        return view('donors.index', compact('donors', 'bloodCounts', 'filters'));
    }

    /**
     * Show an individual donor's public profile.
     */
    public function show(int $id): View
    {
        $donor = Profile::findOrFail($id);

        return view('donors.show', compact('donor'));
    }
}
