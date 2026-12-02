<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Profile;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the public home page with live blood group availability and recent highlights.
     */
    public function index(): View
    {
        $bloodCounts = Profile::availableCountsByBloodGroup();
        $totalAvailable = array_sum($bloodCounts);
        $totalDonors = Profile::count();
        $featuredDonors = Profile::available()->latest('id')->take(4)->get();
        $latestBlogs = Blog::latest('id')->take(3)->get();

        return view('home', compact(
            'bloodCounts',
            'totalAvailable',
            'totalDonors',
            'featuredDonors',
            'latestBlogs'
        ));
    }
}
