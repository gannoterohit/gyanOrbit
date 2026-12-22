<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Admin\RoleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Role::class);

        return view('admin.roles.index', [
            'roles' => Role::query()
                ->withCount(['users', 'permissions'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Role::class);

        return view('admin.roles.create', [
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function store(StoreRoleRequest $request, RoleManager $roles): RedirectResponse
    {
        $role = $roles->create($request->validated());

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('status', 'Role created.');
    }

    public function edit(Role $role): View
    {
        $this->authorize('update', $role);

        $role->load('permissions');

        return view('admin.roles.edit', [
            'role' => $role,
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role, RoleManager $roles): RedirectResponse
    {
        $roles->update($role, $request->validated());

        return redirect()
            ->route('admin.roles.edit', $role)
            ->with('status', 'Role updated.');
    }

    public function destroy(Role $role, RoleManager $roles): RedirectResponse
    {
        $this->authorize('delete', $role);
        $roles->delete($role);

        return redirect()
            ->route('admin.roles.index')
            ->with('status', 'Role deleted.');
    }

    public function toggle(Role $role, \App\Services\ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $role);

        if ($role->slug === 'super-admin') {
            return back()->withErrors(['role' => 'Super Admin role cannot be deactivated.']);
        }

        $role->update(['is_active' => ! $role->is_active]);
        $logger->log(
            'role.toggled',
            ($role->is_active ? 'Activated' : 'Deactivated')." role {$role->name}.",
            $role,
            ['slug' => $role->slug, 'is_active' => $role->is_active],
        );

        return back()->with('status', 'Role '.($role->is_active ? 'activated' : 'deactivated').'.');
    }

    /**
     * @return \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<int, Permission>>
     */
    private function permissionGroups()
    {
        return Permission::query()
            ->orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');
    }
}
