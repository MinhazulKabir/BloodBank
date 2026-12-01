<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUsersRequest;
use App\Http\Requests\Admin\UpdateUsersRequest;
use App\Role;
use App\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UsersController extends Controller
{
    public function index(): View
    {
        abort_unless(Gate::allows('user_access'), 403);

        $users = User::with('role')->latest('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        abort_unless(Gate::allows('user_create'), 403);

        $roles = Role::pluck('title', 'id')->prepend(trans('quickadmin.qa_please_select'), '');

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUsersRequest $request): RedirectResponse
    {
        abort_unless(Gate::allows('user_create'), 403);

        User::create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('message', 'User created successfully.');
    }

    public function edit(int $id): View
    {
        abort_unless(Gate::allows('user_edit'), 403);

        $roles = Role::pluck('title', 'id')->prepend(trans('quickadmin.qa_please_select'), '');
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUsersRequest $request, int $id): RedirectResponse
    {
        abort_unless(Gate::allows('user_edit'), 403);

        $user = User::findOrFail($id);
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('message', 'User updated successfully.');
    }

    public function show(int $id): View
    {
        abort_unless(Gate::allows('user_view'), 403);
        $user = User::with('role')->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function destroy(int $id): RedirectResponse
    {
        abort_unless(Gate::allows('user_delete'), 403);

        if ((int) Auth::id() === $id) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['You cannot delete your own active account.']);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('message', 'User deleted successfully.');
    }

    public function massDestroy(Request $request): Response
    {
        abort_unless(Gate::allows('user_delete'), 403);

        $ids = array_filter((array) $request->input('ids', []), fn ($id) => (int) $id !== (int) Auth::id());
        if (! empty($ids)) {
            $entries = User::whereIn('id', $ids)->get();
            foreach ($entries as $entry) {
                $entry->delete();
            }
        }

        return response()->noContent();
    }
}
