<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ChangePasswordController extends Controller
{
    protected string $redirectTo = '/change_password';

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showChangePasswordForm(): View
    {
        $user = Auth::user();

        return view('auth.change_password', compact('user'));
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check((string) $request->input('current_password'), $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = $request->input('new_password');
        $user->save();

        return redirect($this->redirectTo)->with('success', 'Password changed successfully!');
    }
}
