<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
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

            return view('admin.dashboard', compact('user', 'bloodCounts', 'stats', 'recentProfiles'));
        }

        $myProfiles = Profile::visibleTo($user)->latest('id')->get();
        $stats = [
            'myProfilesCount' => $myProfiles->count(),
            'myAvailableCount' => $myProfiles->filter(static fn (Profile $p): bool => $p->is_available)->count(),
            'totalBlogs' => $totalBlogs,
        ];

        return view('admin.dashboard', compact('user', 'bloodCounts', 'stats', 'myProfiles'));
    }
}
