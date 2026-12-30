<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Organization;
use App\Http\Requests\RegisterOrganizationRequest;
use App\Http\Requests\RejectOrganizationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class OrganizationController extends Controller
{
    // صفحة تسجيل الشركة
    public function create()
    {
        return view('organization.register-organization');
    }

    // تسجيل شركة جديدة
    public function store(RegisterOrganizationRequest $request)
    {
        $data = $request->validated(); // ترجع جميع البيانات التي اجتازت التحقق، ونخزنها داخل مصفوفة $data.

        $logo = null;
        $document = null;

        try {
            if ($request->hasFile('logo')) {// التحقق من وجود ملف شعار الشركة اختياري if
                $file = $request->file('logo');

                $folder = public_path('org/logos');

                File::ensureDirectoryExists($folder);

                $filename = Str::random(16) . '.' . $file->extension();

                $file->move($folder, $filename);

                $logo = 'org/logos/' . $filename;
            }

            $document = $request->file('document')
                ->store('org/documents', 'local');

            DB::transaction(function () use ($data, $logo, $document) {

                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'phone' => $data['phone'] ?? null,
                    'status' => 'inactive',
                ]);

                $organization = Organization::create([
                    'type' => $data['type'],
                    'description' => $data['description'] ?? null,
                    'website' => $data['website'] ?? null,
                    'address' => $data['address'] ?? null,
                    'logo' => $logo,
                    'document' => $document,
                    'status' => 'pending',
                ]);

                $organization->owners()->attach($user->id, [
                    'is_owner' => true,
                ]);
            });
        } catch (\Throwable $e) {

            if ($logo) {
                File::delete(public_path($logo));
            }

            if ($document) {
                Storage::disk('local')->delete($document);
            }

            throw $e;
        }

        return redirect()
            ->route('login')
            ->with('success', 'تم إرسال الطلب، يرجى انتظار موافقة الإدارة.');
    }

    // عرض الشركات والبحث حسب الحالة
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'pending');

        if (!in_array($tab, [
            'pending',
            'approved',
            'rejected',
            'trashed',
        ])) {
            $tab = 'pending';
        }

        $counts = [
            'pending' => Organization::where('status', 'pending')->count(),
            'approved' => Organization::where('status', 'approved')->count(),
            'rejected' => Organization::where('status', 'rejected')->count(),
            'trashed' => Organization::onlyTrashed()->count(),
        ];

        $query = Organization::with('owners');

        if ($tab === 'trashed') {
            $query->onlyTrashed();
        } else {
            $query->where('status', $tab);
        }

        if ($request->filled('search')) {  //filled() تتحقق من أن المستخدم أدخل قيمة بحث غير فارغة.
            $search = $request->input('search');

            $query->whereHas('owners', function ($q) use ($search) {// whereHas() تتحقق من أن الجهة لها مالك يطابق شروط البحث، ثم البحث عن الاسم أو البريد الإلكتروني أو رقم الهاتف للمالك.
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $organizations = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('organization.index', compact(
            'organizations',
            'counts',
            'tab'
        ));
    }

    // تفاصيل الشركة
    public function show(int $organization)
    {
        $organization = Organization::withTrashed()
            ->with('owners')//جلب بيانات أصحاب الجهة
            ->findOrFail($organization); // البحث عن الجهة حسب المعرف، وإذا لم يتم العثور عليها سيتم عرض صفحة خطأ 404.

        return view('organization.show', compact('organization'));
    }

    // تنزيل المستند الرسمي
    public function document(int $organization)
    {
        $organization = Organization::withTrashed()
            ->findOrFail($organization);

        if (
            !$organization->document || // التحقق من وجود مسار مستند IN DB
            !Storage::disk('local')->exists($organization->document) //يتحقق من عدم وجود الملف فعليًا في مساحة التخزين.
        ) {
            abort(404);
        }

        return Storage::disk('local')
            ->download($organization->document);
    }

    // قبول الشركة
    public function approve(Organization $organization)
    {
        if ($organization->status !== 'pending') {
            return back()->with('error', 'الجهة ليست قيد المراجعة.');
        }

        DB::transaction(function () use ($organization) {

            $owner = $organization->owners()->firstOrFail();

            $organization->update([
                'status' => 'approved',
                'rejection_reason' => null,
            ]);

            $owner->update([
                'status' => 'active',
            ]);

            $owner->assignRole('organization');
        });

        return redirect()
            ->route('organizations.index', ['tab' => 'approved'])
            ->with('success', 'تم قبول الجهة وتفعيل حسابها.');
    }

    // رفض الشركة
    public function reject(
        RejectOrganizationRequest $request,
        Organization $organization
    ) {
        if ($organization->status !== 'pending') {
            return back()->with('error', 'الشركة ليست قيد المراجعة.');
        }

        DB::transaction(function () use ($request, $organization) {

            $organization->update([
                'status' => 'rejected',
                'rejection_reason' => $request->validated('rejection_reason'), //يسترجع سبب الرفض فقط بعد اجتيازه قواعد التحقق.
            ]);

            $organization->owners()->firstOrFail()->update([
                'status' => 'inactive',
            ]); // مش حنغير في حالة حساب اليوزر
        });

        return redirect()
            ->route('organizations.index', ['tab' => 'rejected'])
            ->with('success', 'تم رفض الشركة.');
    }

    // حذف منطقي
    public function destroy(Organization $organization)
    {
        DB::transaction(function () use ($organization) {

            $organization->owners()->firstOrFail()->update([
                'status' => 'inactive',
            ]);

            $organization->delete();
        });

        return redirect()
            ->route('organizations.index', ['tab' => 'trashed'])
            ->with('success', 'تم نقل الشركة إلى المحذوفة.');
    }

    // استرجاع الشركة إلى المعلقة
    public function restore(int $organization)
    {
        $organization = Organization::onlyTrashed()
            ->findOrFail($organization);

        DB::transaction(function () use ($organization) {

            $organization->restore();

            $organization->update([
                'status' => 'pending',
                'rejection_reason' => null,
            ]);

            $organization->owners()->firstOrFail()->update([
                'status' => 'inactive',
            ]);
        });

        return redirect()
            ->route('organizations.index', ['tab' => 'pending'])
            ->with('success', 'تم استرجاع الشركة للمراجعة.');
    }
}
