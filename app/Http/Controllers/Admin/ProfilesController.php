<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProfilesRequest;
use App\Http\Requests\Admin\UpdateProfilesRequest;
use App\Profile;
use App\Services\ImageUploadService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfilesController extends Controller
{
    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function index(): View
    {
        abort_unless(Gate::allows('profile_access'), 403);

        $user = Auth::user();
        $showDeleted = request('show_deleted') == 1;

        if ($showDeleted) {
            abort_unless(Gate::allows('profile_delete'), 403);
            $profiles = Profile::onlyTrashed()->visibleTo($user)->with('user')->latest('id')->get();
        } else {
            $profiles = Profile::visibleTo($user)->with('user')->latest('id')->get();
        }

        return view('admin.profiles.index', compact('profiles'));
    }

    public function create(): View
    {
        abort_unless(Gate::allows('profile_create'), 403);

        return view('admin.profiles.create');
    }

    public function store(StoreProfilesRequest $request): RedirectResponse
    {
        abort_unless(Gate::allows('profile_create'), 403);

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

    public function edit(int $id): View
    {
        $profile = Profile::findOrFail($id);
        abort_unless(Gate::allows('profile_edit', $profile), 403);

        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(UpdateProfilesRequest $request, int $id): RedirectResponse
    {
        $profile = Profile::findOrFail($id);
        abort_unless(Gate::allows('profile_edit', $profile), 403);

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

    public function show(int $id): View
    {
        $profile = Profile::findOrFail($id);
        abort_unless(Gate::allows('profile_view', $profile), 403);

        return view('admin.profiles.show', compact('profile'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $profile = Profile::findOrFail($id);
        abort_unless(Gate::allows('profile_delete', $profile), 403);

        $profile->delete();

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile moved to trash.');
    }

    public function massDestroy(Request $request): Response
    {
        abort_unless(Gate::allows('profile_delete'), 403);

        $ids = (array) $request->input('ids', []);
        if (! empty($ids)) {
            $entries = Profile::visibleTo(Auth::user())->whereIn('id', $ids)->get();
            foreach ($entries as $entry) {
                $entry->delete();
            }
        }

        return response()->noContent();
    }

    public function restore(int $id): RedirectResponse
    {
        $profile = Profile::onlyTrashed()->findOrFail($id);
        abort_unless(Gate::allows('profile_delete', $profile), 403);

        $profile->restore();

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile restored.');
    }

    public function perma_del(int $id): RedirectResponse
    {
        $profile = Profile::onlyTrashed()->findOrFail($id);
        abort_unless(Gate::allows('profile_delete', $profile), 403);

        $this->images->delete($profile->profile_picture);
        $profile->forceDelete();

        return redirect()
            ->route('admin.profiles.index')
            ->with('message', 'Donor profile permanently deleted.');
    }
}
