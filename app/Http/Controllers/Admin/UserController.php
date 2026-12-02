<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MassDestroyRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::with('role')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = '%' . $search . '%';
                $query->where(function (Builder $q) use ($pattern): void {
                    $q->whereLike('name', $pattern)->orWhereLike('email', $pattern);
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        $roles = Role::pluck('title', 'id');

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('message', 'User created successfully.');
    }

    public function show(int $id): View
    {
        $user = User::with('role')->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function edit(int $id): View
    {
        $roles = Role::pluck('title', 'id');
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, int $id): RedirectResponse
    {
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

    public function destroy(int $id): RedirectResponse
    {
        if ((int) Auth::id() === $id) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['You cannot delete your own active account.']);
        }

        User::findOrFail($id)->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('message', 'User deleted successfully.');
    }

    public function massDestroy(MassDestroyRequest $request): Response|RedirectResponse
    {
        $ids = array_filter(
            $request->validated('ids'),
            static fn (mixed $id): bool => (int) $id !== (int) Auth::id()
        );

        if ($ids !== []) {
            User::whereIn('id', $ids)->get()->each->delete();
        }

        return $request->expectsJson()
            ? response()->noContent()
            : redirect()->route('admin.users.index')->with('message', 'Selected users deleted.');
    }
}
