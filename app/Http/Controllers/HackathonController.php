<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use App\Models\Organization;
use App\Http\Requests\StoreHackathonRequest;
use App\Http\Requests\UpdateHackathonConditionsRequest;
use App\Http\Requests\UpdateHackathonFormRequest;
use App\Http\Requests\UpdateHackathonPhasesRequest;
use App\Http\Requests\UpdateHackathonPrizesRequest;
use App\Http\Requests\UpdateHackathonRequest;
use App\Http\Requests\UpdateHackathonTracksRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HackathonController extends Controller 
{
    // عرض الهاكاثونات
    public function index()
    {
        $user = auth()->user();

        $admin = $user->hasRole('Super Admin');

        if (!$admin) {
            abort_unless($user->can('hackathons.view'), 403);
        }

        $hackathons = Hackathon::with('organization')
            ->when(!$admin, function ($query) use ($user) {
                $ids = $user->ownedOrganizations()
                    ->pluck('organizations.id');

                $query->whereIn('organization_id', $ids);
            })
            ->latest()
            ->paginate(10);

        return view('hackathons.index', compact('hackathons'));
    }

    // صفحة الإضافة
    public function create()
    {
        $user = auth()->user();

        $admin = $user->hasRole('Super Admin');

        abort_unless(
            $admin || $user->can('hackathons.create'),
            403
        );

        $organizations = $admin
            ? Organization::where('status', 'approved')->get()
            : $user->ownedOrganizations()
            ->where('status', 'approved')
            ->get();

        abort_if($organizations->isEmpty(), 403);

        return view('hackathons.create', compact('organizations'));
    }

    // حفظ هاكاثون جديد
    public function store(StoreHackathonRequest $request)
    {
        $data = $request->validated();

        $admin = $request->user()->hasRole('Super Admin');

        // غير الأدمن ننسب الهاكاثون إلى جهته
        if (!$admin) {
            $data['organization_id'] = $request->user()
                ->ownedOrganizations()
                ->where('status', 'approved')
                ->firstOrFail()
                ->id;
        }

        $logo = null;

        try {
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo')
                    ->store('hackathons/logos', 'public');

                $data['logo'] = $logo;
            }

            // لا ننشر الهاكاثون قبل اكتمال باقي الخطوات
            $data['status'] = 'draft';

            $hackathon = Hackathon::create($data);
        } catch (\Throwable $e) {

            if ($logo) {
                Storage::disk('public')->delete($logo);
            }

            throw $e;
        }

        return redirect()
            ->route('hackathons.tracks.edit', $hackathon)
            ->with('success', 'تم حفظ المعلومات الأساسية، يمكنك إضافة المسارات الآن.');
    }

    // صفحة التعديل
    public function edit(Hackathon $hackathon)
    {
        $this->checkAccess($hackathon);

        return view('hackathons.edit', compact('hackathon'));
    }

    // تحديث المعلومات الأساسية
    public function update(
        UpdateHackathonRequest $request,
        Hackathon $hackathon
    ) {
        $data = $request->validated();

        $oldLogo = $hackathon->logo;
        $newLogo = null;

        try {
            if ($request->hasFile('logo')) {
                $newLogo = $request->file('logo')
                    ->store('hackathons/logos', 'public');

                $data['logo'] = $newLogo;
            }

            $hackathon->update($data);
        } catch (\Throwable $e) {

            if ($newLogo) {
                Storage::disk('public')->delete($newLogo);
            }

            throw $e;
        }

        if ($newLogo && $oldLogo) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()
            ->route('hackathons.index')
            ->with('success', 'تم تحديث الهاكاثون بنجاح');
    }

    // التأكد من ملكية الهاكاثون
    private function checkAccess(Hackathon $hackathon): void
    {
        $user = auth()->user();

        if ($user->hasRole('Super Admin')) {
            return;
        }

        abort_unless($user->can('hackathons.update'), 403);

        $owns = $user->ownedOrganizations()
            ->whereKey($hackathon->organization_id)
            ->exists();

        abort_unless($owns, 403);
    }

    // عرض صفحة المسارات
    public function editTracks(Hackathon $hackathon)
    {
        $this->checkAccess($hackathon);

        $hackathon->load('tracks');

        return view('hackathons.tracks', compact('hackathon'));
    }

    // حفظ وتعديل مسارات الهاكاثون
    public function updateTracks(
        UpdateHackathonTracksRequest $request,
        Hackathon $hackathon
    ) {
        $tracks = $request->validated('tracks');

        DB::transaction(function () use ($hackathon, $tracks) {

            // حذف المسارات القديمة
            $hackathon->tracks()->delete();

            // حفظ المسارات الجديدة
            $hackathon->tracks()->createMany($tracks);
        });

        return redirect()
            ->route('hackathons.phases.edit', $hackathon)
            ->with('success', 'تم حفظ المسارات، حدّد الآن المراحل والجدول الزمني.');
    }

    // عرض صفحة المراحل
    public function editPhases(Hackathon $hackathon)
    {
        $this->checkAccess($hackathon);

        $hackathon->load('phases');

        return view('hackathons.phases', compact('hackathon'));
    }

    // حفظ وتعديل المراحل
    public function updatePhases(
        UpdateHackathonPhasesRequest $request,
        Hackathon $hackathon
    ) {
        $phases = $request->validated('phases');

        DB::transaction(function () use ($hackathon, $phases) {

            foreach ($phases as $key => $phase) {

                $enabled = $key !== 'training'
                    || (bool) $phase['is_enabled'];

                $hackathon->phases()->updateOrCreate(
                    ['phase_key' => $key],
                    [
                        'start_date' => $enabled
                            ? $phase['start_date']
                            : null,

                        'end_date' => $enabled
                            ? $phase['end_date']
                            : null,

                        'is_enabled' => $enabled,
                    ]
                );
            }
        });

        return redirect()
            ->route('hackathons.prizes.edit', $hackathon)
            ->with('success', 'تم حفظ المراحل، أضف الآن جوائز الهاكاثون.');
    }

    // عرض صفحة الجوائز
    public function editPrizes(Hackathon $hackathon)
    {
        $this->checkAccess($hackathon);

        return view('hackathons.prizes', compact('hackathon'));
    }

    // حفظ وتعديل الجوائز
    public function updatePrizes(
        UpdateHackathonPrizesRequest $request,
        Hackathon $hackathon
    ) {
        $prizes = collect($request->validated('prizes'))
            ->values()
            ->map(function ($prize, $index) {
                return [
                    'position' => $index + 1,
                    'description' => $prize['description'],
                ];
            })
            ->all();

        $hackathon->update([
            'prizes' => $prizes,
        ]);

        return redirect()
            ->route('hackathons.conditions.edit', $hackathon)
            ->with('success', 'تم حفظ الجوائز، حدّد الآن شروط المشاركة.');
    }

    // عرض صفحة شروط المشاركة
    public function editConditions(Hackathon $hackathon)
    {
        $this->checkAccess($hackathon);

        return view('hackathons.conditions', compact('hackathon'));
    }

    // حفظ وتعديل شروط المشاركة
    public function updateConditions(
        UpdateHackathonConditionsRequest $request,
        Hackathon $hackathon
    ) {
        $hackathon->update($request->validated());

        return redirect()
            ->route('hackathons.form.edit', $hackathon)
            ->with('success', 'تم حفظ شروط المشاركة، جهّزي استمارة التسجيل الآن.');
    }

    // عرض إعداد استمارة التسجيل
    public function editForm(Hackathon $hackathon)
    {
        $this->checkAccess($hackathon);

        $hackathon->load('formFields');

        return view('hackathons.registration-form', compact('hackathon'));
    }

    // حفظ إعدادات استمارة التسجيل
    public function updateForm(
        UpdateHackathonFormRequest $request,
        Hackathon $hackathon
    ) {
        $data = $request->validated();

        DB::transaction(function () use ($hackathon, $data) {

            $hackathon->update([
                'require_project_idea' => $data['require_project_idea'],
            ]);

            $savedIds = [];

            foreach ($data['fields'] ?? [] as $index => $field) {

                $saved = $hackathon->formFields()->updateOrCreate(
                    ['id' => $field['id'] ?? null],
                    [
                        'label' => $field['label'],
                        'type' => $field['type'],
                        'is_required' => $field['is_required'],
                        'sort_order' => $index,
                    ]
                );

                $savedIds[] = $saved->id;
            }

            // حذف الأسئلة التي أزالتها الجهة المنظمة
            $hackathon->formFields()
                ->whereNotIn('id', $savedIds)
                ->delete();
        });

        return redirect()
            ->route('hackathons.form.edit', $hackathon)
            ->with('success', 'تم حفظ إعدادات الاستمارة بنجاح');
    }
}
