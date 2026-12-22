<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePermissionRequest;
use App\Models\Permission;
use App\Services\Admin\PermissionManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Permission::class);

        $builtIn = collect(config('gyanorbit.permissions', []))->pluck('slug');

        return view('admin.permissions.index', [
            'permissions' => Permission::query()
                ->withCount('roles')
                ->orderBy('group')
                ->orderBy('name')
                ->get(),
            'builtIn' => $builtIn,
        ]);
    }

    public function store(StorePermissionRequest $request, PermissionManager $permissions): RedirectResponse
    {
        $permissions->create($request->validated());

        return redirect()
            ->route('admin.permissions.index')
            ->with('status', 'Permission created.');
    }

    public function destroy(Permission $permission, PermissionManager $permissions): RedirectResponse
    {
        $this->authorize('delete', $permission);
        $permissions->delete($permission);

        return redirect()
            ->route('admin.permissions.index')
            ->with('status', 'Permission deleted.');
    }
}
