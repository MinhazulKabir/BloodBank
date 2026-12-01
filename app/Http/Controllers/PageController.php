<?php

namespace App\Http\Controllers;

use App\ContactMessage;
use App\Http\Requests\StoreContactMessageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function manuel(): View
    {
        return view('manuel');
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        return view('contact');
    }

    /**
     * Store a contact or emergency blood request submission.
     */
    public function submitContact(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return redirect()
            ->route('page.contact')
            ->with('contact_success', 'আপনার বার্তা সফলভাবে পাঠানো হয়েছে! আমরা দ্রুত যোগাযোগ করবো।');
    }
}
