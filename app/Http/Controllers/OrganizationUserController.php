<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class OrganizationUserController extends Controller
{
    // تحديد الشركة التي سجلت الدخول
    private function organization()
    {
        return auth()->user()
            ->ownedOrganizations() //لبحث عن الجهة التي يملكها المستخدم الحالي، 
            ->where('status', 'approved')
            ->firstOrFail();
    }

    // عرض مستخدمي الشركة فقط
    public function index(Request $request)
    {
        $organization = $this->organization();

        $users = $organization->users()
            ->with('roles')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('users.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('organization.users.index', compact('users'));
    }

    // صفحة إضافة مستخدم
    public function create()
    {
        $this->organization();

        return view('organization.users.create');
    }

    // إضافة مستخدم أو ربط حساب موجود
    public function store(Request $request)
    {
        $organization = $this->organization();

        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $request->input('email');

        $user = User::where('email', $email)->first();

        // الحساب موجود مسبقًا
        if ($user) {

            if ($organization->users()->whereKey($user->id)->exists()) {
                return back()->with(
                    'error',
                    'هذا المستخدم مضاف إلى شركتك مسبقًا.'
                );
            }

            // منع ربط حساب شركة أساسي كعضو
            if ($user->ownedOrganizations()->exists()) {
                return back()->with(
                    'error',
                    'هذا البريد مرتبط بحساب جهة منظمة.'
                );
            }

            $organization->users()->attach($user->id, [
                'is_owner' => false,
            ]);

            return redirect()
                ->route('organization-users.index')
                ->with(
                    'success',
                    'الحساب موجود مسبقًا، وتم ربطه بشركتك بنجاح.'
                );
        }

        // الحساب غير موجود: نتحقق من جميع بياناته
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female']),
            ],

            'age' => [
                'nullable',
                'integer',
                'between:1,120',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($data['avatar'], $data['password_confirmation']);

        $data['status'] = 'active';

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->uploadAvatar($request);
        }

        try {
            DB::transaction(function () use ($data, $organization) {

                $user = User::create($data);

                $organization->users()->attach($user->id, [ // ربط الحساب الجديد بالجهة في جدول organization_user.
                    'is_owner' => false,
                ]);
            });
        } catch (\Throwable $e) {
            if (!empty($data['avatar'])) {
                File::delete(public_path($data['avatar']));
            }

            throw $e;
        }

        return redirect()
            ->route('organization-users.index')
            ->with('success', 'تم إنشاء المستخدم وربطه بشركتك.');
    }

    // تعديل مستخدم تابع للشركة
    public function edit(User $user)
    {
        $organization = $this->organization();

        $this->checkMember($organization, $user);

        if (!$this->canEdit($user)) {
            return redirect()
                ->route('organization-users.index')
                ->with('error', 'هذا الحساب مشترك مع جهة أخرى ولا يمكن تعديل بياناته العامة.');
        }

        return view('organization.users.edit', compact('user'));
    }

    // حفظ التعديل
    public function update(Request $request, User $user)
    {
        $organization = $this->organization();

        $this->checkMember($organization, $user);

        abort_unless($this->canEdit($user), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female']),
            ],

            'age' => [
                'nullable',
                'integer',
                'between:1,120',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($data['avatar'], $data['password_confirmation']);

        if (!$request->filled('password')) {
            unset($data['password']);
        }

        $oldAvatar = $user->avatar;

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->uploadAvatar($request);
        }

        try {
            $user->update($data);
        } catch (\Throwable $e) {
            if (!empty($data['avatar'])) {
                File::delete(public_path($data['avatar']));
            }

            throw $e;
        }

        if (!empty($data['avatar']) && $oldAvatar) {
            File::delete(public_path($oldAvatar));
        }

        return redirect()
            ->route('organization-users.index')
            ->with('success', 'تم تعديل بيانات المستخدم.');
    }

    // إزالة المستخدم من الشركة فقط
    public function destroy(User $user)
    {
        $organization = $this->organization();

        $this->checkMember($organization, $user);

        $organization->users()->detach($user->id);

        return redirect()
            ->route('organization-users.index')
            ->with('success', 'تمت إزالة المستخدم من شركتك.');
    }

    // التأكد أن المستخدم يتبع للشركة الحالية
    private function checkMember($organization, User $user): void
    {
        abort_unless(
            $organization->users()->whereKey($user->id)->exists(),
            404
        );
    }

    // لا نعدل حسابًا مشتركًا أو حساب شركة أساسيًا
    private function canEdit(User $user): bool
    {
        return !$user->ownedOrganizations()->exists()// غير مالك لجهة   وكمان ينتمي كعضو لجهة وحده فقط 
            && $user->organizations()->count() === 1;
    }

    private function uploadAvatar(Request $request): string
    {
        $folder = public_path('avatars');

        File::ensureDirectoryExists($folder);

        $file = $request->file('avatar');

        $filename = Str::random(20) . '.' . $file->extension();

        $file->move($folder, $filename);

        return 'avatars/' . $filename;
    }
}
