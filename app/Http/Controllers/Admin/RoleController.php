<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MassDestroyRequest;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount('users')->orderBy('id')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('admin.roles.create');
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        Role::create($request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('message', 'Role created successfully.');
    }

    public function show(int $id): View
    {
        $role = Role::findOrFail($id);
        $users = User::with('role')->where('role_id', $id)->get();

        return view('admin.roles.show', compact('role', 'users'));
    }

    public function edit(int $id): View
    {
        $role = Role::findOrFail($id);

        return view('admin.roles.edit', compact('role'));
    }

    public function update(UpdateRoleRequest $request, int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);
        $role->update($request->validated());

        return redirect()
            ->route('admin.roles.index')
            ->with('message', 'Role updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $role = Role::findOrFail($id);

        if ($role->isSystemRole()) {
            return redirect()
                ->route('admin.roles.index')
                ->withErrors(['Built-in system roles cannot be deleted.']);
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('message', 'Role deleted successfully.');
    }

    public function massDestroy(MassDestroyRequest $request): Response|RedirectResponse
    {
        $roles = Role::whereIn('id', $request->validated('ids'))->get();

        foreach ($roles as $role) {
            if (! $role->isSystemRole()) {
                $role->delete();
            }
        }

        return $request->expectsJson()
            ? response()->noContent()
            : redirect()->route('admin.roles.index')->with('message', 'Selected custom roles deleted.');
    }
}
