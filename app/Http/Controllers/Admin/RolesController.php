<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRolesRequest;
use App\Http\Requests\Admin\UpdateRolesRequest;
use App\Role;
use App\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RolesController extends Controller
{
    public function index(): View
    {
        abort_unless(Gate::allows('role_access'), 403);

        $roles = Role::withCount('users')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        abort_unless(Gate::allows('role_create'), 403);

        return view('admin.roles.create');
    }

    public function store(StoreRolesRequest $request): RedirectResponse
    {
        abort_unless(Gate::allows('role_create'), 403);

        Role::create($request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('message', 'Role created successfully.');
    }

    public function edit(int $id): View
    {
        abort_unless(Gate::allows('role_edit'), 403);
        $role = Role::findOrFail($id);

        return view('admin.roles.edit', compact('role'));
    }

    public function update(UpdateRolesRequest $request, int $id): RedirectResponse
    {
        abort_unless(Gate::allows('role_edit'), 403);
        $role = Role::findOrFail($id);
        $role->update($request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('message', 'Role updated successfully.');
    }

    public function show(int $id): View
    {
        abort_unless(Gate::allows('role_view'), 403);

        $role = Role::findOrFail($id);
        $users = User::with('role')->where('role_id', $id)->get();

        return view('admin.roles.show', compact('role', 'users'));
    }

    public function destroy(int $id): RedirectResponse
    {
        abort_unless(Gate::allows('role_delete'), 403);
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('message', 'Role deleted successfully.');
    }

    public function massDestroy(Request $request): Response
    {
        abort_unless(Gate::allows('role_delete'), 403);

        $ids = (array) $request->input('ids', []);
        if (! empty($ids)) {
            $entries = Role::whereIn('id', $ids)->get();
            foreach ($entries as $entry) {
                $entry->delete();
            }
        }

        return response()->noContent();
    }
}
