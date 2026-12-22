<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\Admin\UserManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $search = trim($request->string('q')->toString());
        $trashed = $request->boolean('trashed');
        $like = '%'.addcslashes($search, '%_\\').'%';

        $users = User::query()
            ->when($trashed, fn ($query) => $query->onlyTrashed())
            ->with('roles')
            ->when($search !== '', function ($query) use ($like) {
                $query->where(function ($query) use ($like) {
                    $query->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'trashed' => $trashed,
            'deletedCount' => User::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create', [
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request, UserManager $users): RedirectResponse
    {
        $users->create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Staff account created.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $user->load('roles');

        return view('admin.users.edit', [
            'account' => $user,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user, UserManager $users): RedirectResponse
    {
        $users->update($request->user(), $user, $request->validated());

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('status', 'Staff account updated.');
    }

    public function destroy(User $user, UserManager $users): RedirectResponse
    {
        $this->authorize('delete', $user);
        $users->delete(request()->user(), $user);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Staff account deleted.');
    }

    public function restore(int $user, UserManager $users): RedirectResponse
    {
        $account = User::onlyTrashed()->findOrFail($user);
        $this->authorize('restore', $account);
        $users->restore($account);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Staff account restored.');
    }
}
