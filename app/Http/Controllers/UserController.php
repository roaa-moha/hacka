<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // صفحة المستخدمين الموحدة
    public function index(Request $request)
    {
        $currentUser = auth()->user();

        $isAdmin = $currentUser->hasRole('Super Admin');

        abort_unless(
            $isAdmin ||
                $currentUser->can('users.view') ||
                $currentUser->can('organization.users.view'),
            403
        );

        // جميع الجهات المعتمدة التي يملكها المستخدم
        $organizationIds = $isAdmin
            ? collect()
            : $currentUser->ownedOrganizations()
            ->where('status', 'approved')
            ->pluck('organizations.id');

        // الأدمن يشاهد الجميع، والجهة تشاهد أعضاءها فقط
        $users = User::query()
            ->with([
                'roles',
                'organizations',
                'ownedOrganizations',
            ])

            ->when(!$isAdmin, function ($query) use ($organizationIds) {
                $query->whereHas('organizations', function ($q) use ($organizationIds) {
                    $q->whereIn('organizations.id', $organizationIds);
                });
            })

            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'isAdmin'));
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->pluck('name', 'id');

        return view('users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->safe()->only([
            'name',
            'email',
            'password',
            'phone',
            'gender',
            'age',
            'status',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->uploadAvatar($request);
        }

        try {
            DB::transaction(function () use ($data, $request) {

                $user = User::create($data);

                $user->syncRoles(
                    Role::whereIn('id', $request->validated('role_ids'))->get()
                );
            });
        } catch (\Throwable $e) {

            if (!empty($data['avatar'])) {
                @unlink(public_path($data['avatar']));
            }

            throw $e;
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'تم إضافة المستخدم بنجاح.');
    }

    public function edit(User $user)
    {
        $user->load('roles');

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->pluck('name', 'id');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->safe()->only([
            'name',
            'email',
            'phone',
            'gender',
            'age',
        ]);

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        // لا نسمح للمستخدم بتعطيل حسابه من نفس الصفحة
        if ($user->id !== auth()->id()) {
            $data['status'] = $request->validated('status');
        }

        $oldAvatar = $user->avatar;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->uploadAvatar($request);
        }

        try {
            DB::transaction(function () use ($user, $data, $request) {

                $user->update($data);

                if ($user->id !== auth()->id()) {

                    $user->syncRoles(
                        Role::whereIn('id', $request->validated('role_ids'))->get()
                    );
                }
            });
        } catch (\Throwable $e) {

            if (!empty($data['avatar'])) {
                @unlink(public_path($data['avatar']));
            }

            throw $e;
        }

        // نحذف الصورة القديمة فقط بعد نجاح التحديث
        if (!empty($data['avatar']) && $oldAvatar) {
            @unlink(public_path($oldAvatar));
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'تم تعديل المستخدم بنجاح.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'لا يمكنك حذف حسابك أثناء تسجيل الدخول.'
            );
        }

        $avatar = $user->avatar;

        $user->delete();

        if ($avatar) {
            @unlink(public_path($avatar));
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح.');
    }

    private function uploadAvatar(Request $request): string
    {
        $file = $request->file('avatar');

        $name = Str::slug($request->name) ?: 'user';

        $filename = $name
            . '-' . now()->format('YmdHis')
            . '-' . Str::random(8)
            . '.' . $file->extension();

        $file->move(public_path('avatars'), $filename);

        return 'avatars/' . $filename;
    }
}
