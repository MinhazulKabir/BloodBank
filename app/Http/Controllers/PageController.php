<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function manual(): View
    {
        return view('pages.manual');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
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
