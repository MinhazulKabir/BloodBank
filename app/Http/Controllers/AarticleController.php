<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Profile;
use Illuminate\View\View;

class AarticleController extends Controller
{
    /**
     * Render the public home page with live blood group availability and recent highlights.
     */
    public function home(): View
    {
        $bloodCounts = Profile::availableCountsByBloodGroup();
        $totalAvailable = array_sum($bloodCounts);
        $totalDonors = Profile::count();
        $featuredDonors = Profile::available()->latest('id')->take(4)->get();
        $latestBlogs = Blog::latest('id')->take(3)->get();

        return view('article', compact(
            'bloodCounts',
            'totalAvailable',
            'totalDonors',
            'featuredDonors',
            'latestBlogs'
        ));
    }
}
