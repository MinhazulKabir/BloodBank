<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MassDestroyRequest;
use App\Http\Requests\Admin\StoreProfileRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;
use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Profile::class);

        /** @var User $user */
        $user = Auth::user();
        $showDeleted = $request->boolean('show_deleted');
        $search = trim((string) $request->input('search', ''));

        $query = $showDeleted
            ? Profile::onlyTrashed()->visibleTo($user)
            : Profile::query()->visibleTo($user);

        if ($search !== '') {
            $query->filter(['search' => $search]);
        }

        $profiles = $query->with('user')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.profiles.index', compact('profiles', 'showDeleted', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', Profile::class);

        return view('admin.profiles.create');
    }

    public function store(StoreProfileRequest $request): RedirectResponse
    {
        Gate::authorize('create', Profile::class);

        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['details_information'] = HtmlSanitizer::sanitize($data['details_information'] ?? null);

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $this->images->store($request->file('profile_picture'), 900, 900);
        }

        Profile::create($data);

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile created successfully.');
    }

    public function show(int $id): View
    {
        $profile = Profile::findOrFail($id);
        Gate::authorize('view', $profile);

        return view('admin.profiles.show', compact('profile'));
    }

    public function edit(int $id): View
    {
        $profile = Profile::findOrFail($id);
        Gate::authorize('update', $profile);

        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(UpdateProfileRequest $request, int $id): RedirectResponse
    {
        $profile = Profile::findOrFail($id);
        Gate::authorize('update', $profile);

        $data = $request->validated();
        $data['details_information'] = HtmlSanitizer::sanitize($data['details_information'] ?? null);

        if ($request->hasFile('profile_picture')) {
            $oldPicture = $profile->profile_picture;
            $data['profile_picture'] = $this->images->store($request->file('profile_picture'), 900, 900);
            $this->images->delete($oldPicture);
        }

        $profile->update($data);

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $profile = Profile::findOrFail($id);
        Gate::authorize('delete', $profile);

        $profile->delete();

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile moved to trash.');
    }

    public function massDestroy(MassDestroyRequest $request): Response|RedirectResponse
    {
        Gate::authorize('viewAny', Profile::class);

        /** @var User $user */
        $user = Auth::user();
        $entries = Profile::visibleTo($user)
            ->whereIn('id', $request->validated('ids'))
            ->get();

        foreach ($entries as $entry) {
            Gate::authorize('delete', $entry);
            $entry->delete();
        }

        return $request->expectsJson()
            ? response()->noContent()
            : redirect()->route('admin.profiles.index')->with('message', 'Selected donor profiles moved to trash.');
    }

    public function restore(int $id): RedirectResponse
    {
        $profile = Profile::onlyTrashed()->findOrFail($id);
        Gate::authorize('restore', $profile);

        $duplicatePhoneExists = Profile::where('phone_number', $profile->phone_number)->exists();
        if ($duplicatePhoneExists) {
            return redirect()
                ->route('admin.profiles.index', ['show_deleted' => 1])
                ->withErrors(['Another active donor profile already uses this phone number.']);
        }

        $profile->restore();

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile restored.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        $profile = Profile::onlyTrashed()->findOrFail($id);
        Gate::authorize('forceDelete', $profile);

        $this->images->delete($profile->profile_picture);
        $profile->forceDelete();

        return redirect()
            ->route('admin.profiles.index', ['show_deleted' => 1])
            ->with('message', 'Donor profile permanently deleted.');
    }
}
