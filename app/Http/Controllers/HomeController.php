<?php

namespace App\Http\Controllers;

use App\Blog;
use App\ContactMessage;
use App\Profile;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Render role-appropriate dashboard metrics and quick actions.
     */
    public function index(): View
    {
        $user = Auth::user();
        $bloodCounts = Profile::availableCountsByBloodGroup();
        $totalBlogs = Blog::count();

        if ($user->isAdmin()) {
            $stats = [
                'totalProfiles' => Profile::count(),
                'availableProfiles' => Profile::available()->count(),
                'totalUsers' => User::count(),
                'totalBlogs' => $totalBlogs,
                'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            ];
            $recentProfiles = Profile::latest('id')->take(5)->get();

            return view('home', compact('user', 'bloodCounts', 'stats', 'recentProfiles'));
        }

        $myProfiles = Profile::visibleTo($user)->latest('id')->get();
        $stats = [
            'myProfilesCount' => $myProfiles->count(),
            'myAvailableCount' => $myProfiles->filter(fn (Profile $p) => $p->is_available)->count(),
            'totalBlogs' => $totalBlogs,
        ];

        return view('home', compact('user', 'bloodCounts', 'stats', 'myProfiles'));
    }
}
