<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')
            ->where('guard_name', 'web')
            ->get();

        $permissions = Permission::where('guard_name', 'web')
            ->get()
            ->groupBy(fn ($permission) => explode('.', $permission->name)[0]); // تجميع الصلاحيات حسب الجزء الأول من الاسم (قبل النقطة)

        return view('roles.index', compact('roles', 'permissions'));
    }

    public function create()
    {
        $permissions = Permission::where('guard_name', 'web')
            ->get()
            ->groupBy(fn ($permission) => explode('.', $permission->name)[0]);

        return view('roles.create', compact('permissions'));
    }

    public function store(StoreRoleRequest $request)
    {
        DB::transaction(function () use ($request) {

            $role = Role::create([
                'name' => $request->name,
                'guard_name' => 'web',
            ]);

$role->syncPermissions(
    array_map('intval', $request->permissions ?? [])
);        });

        return redirect()->route('roles.index')
            ->with('success', 'تم إضافة الدور بنجاح.');
    }

    public function edit(Role $role)
    {
        abort_unless($role->guard_name === 'web', 404);

        $role->load('permissions');

        $permissions = Permission::where('guard_name', 'web')
            ->get()
            ->groupBy(fn ($permission) => explode('.', $permission->name)[0]);

        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {

        DB::transaction(function () use ($request, $role) {

            $role->update([
                'name' => $request->name,
            ]);

            $role->syncPermissions(
                array_map('intval', $request->permissions ?? [])
            );
        });

        return redirect()->route('roles.index')
            ->with('success', 'تم تعديل الدور بنجاح.');
    }

    public function destroy(Role $role)
    {

        if ($role->users()->exists()) { // تحقق مما إذا كان الدور مرتبطًا بأي مستخدمين
            return back()->with(
                'error',
                'لا يمكن حذف دور مرتبط بمستخدمين.'
            );
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'تم حذف الدور بنجاح.');
    }
}