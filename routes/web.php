
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HackathonController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\OrganizationUserController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {

    Route::view('/login', 'auth.login')->name('login');

    Route::post('/login', [AuthController::class, 'login'])

        ->name('login.store');

    Route::get(
        '/register/organization',
        [OrganizationController::class, 'create']
    )
        ->name('organizations.register');

    Route::post(
        '/register/organization',
        [OrganizationController::class, 'store']
    )
        ->name('organizations.register.store');
});

Route::middleware('auth')->group(function () {

    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('roles', RoleController::class)
        ->middlewareFor('index', 'can:roles.view')
        ->middlewareFor(['create', 'store'], 'can:roles.create')
        ->middlewareFor(['edit', 'update'], 'can:roles.update')
        ->middlewareFor('destroy', 'can:roles.delete');

    Route::resource('users', UserController::class)
        ->middlewareFor('index', 'can:users.view')
        ->middlewareFor(['create', 'store'], 'can:users.create')
        ->middlewareFor(['edit', 'update'], 'can:users.update')
        ->middlewareFor('destroy', 'can:users.delete');

    Route::get(
        '/organizations',
        [OrganizationController::class, 'index']
    )
        ->middleware('can:organizations.view')
        ->name('organizations.index');

    Route::get(
        '/organizations/{organization}',
        [OrganizationController::class, 'show']
    )
        ->middleware('can:organizations.show')
        ->name('organizations.show');

    Route::get(
        '/organizations/{organization}/document',
        [OrganizationController::class, 'document']
    )
        ->name('organizations.document');

    Route::post(
        '/organizations/{organization}/approve',
        [OrganizationController::class, 'approve']
    )
        ->middleware('can:organizations.approve')
        ->name('organizations.approve');

    Route::post(
        '/organizations/{organization}/reject',
        [OrganizationController::class, 'reject']
    )
        ->middleware('can:organizations.reject')
        ->name('organizations.reject');

    Route::delete(
        '/organizations/{organization}',
        [OrganizationController::class, 'destroy']
    )
        ->middleware('can:organizations.delete')
        ->name('organizations.destroy');

    Route::post(
        '/organizations/{organization}/restore',
        [OrganizationController::class, 'restore']
    )
        ->middleware('can:organizations.restore')
        ->name('organizations.restore');



    Route::prefix('organization-users')
        ->name('organization-users.')
        ->group(function () {

            Route::get('/', function () {
                return redirect()->route('users.index');
            })
                ->middleware('can:organization.users.view')
                ->name('index');

            Route::get('/create', [OrganizationUserController::class, 'create'])
                ->middleware('can:organization.users.create')
                ->name('create');

            Route::post('/', [OrganizationUserController::class, 'store'])
                ->middleware('can:organization.users.create')
                ->name('store');

            Route::get('/{user}/edit', [OrganizationUserController::class, 'edit'])
                ->middleware('can:organization.users.update')
                ->name('edit');

            Route::put('/{user}', [OrganizationUserController::class, 'update'])
                ->middleware('can:organization.users.update')
                ->name('update');

            Route::delete('/{user}', [OrganizationUserController::class, 'destroy'])
                ->middleware('can:organization.users.delete')
                ->name('destroy');
        });
    // إدارة الهاكاثونات
    Route::resource('hackathons', HackathonController::class);

    // عرض خطوة المسارات
    Route::get(
        '/hackathons/{hackathon}/tracks',
        [HackathonController::class, 'editTracks']
    )->name('hackathons.tracks.edit');

    // حفظ المسارات
    Route::put(
        '/hackathons/{hackathon}/tracks',
        [HackathonController::class, 'updateTracks']
    )->name('hackathons.tracks.update');

    // عرض المراحل
    Route::get(
        '/hackathons/{hackathon}/phases',
        [HackathonController::class, 'editPhases']
    )->name('hackathons.phases.edit');

    // حفظ المراحل
    Route::put(
        '/hackathons/{hackathon}/phases',
        [HackathonController::class, 'updatePhases']
    )->name('hackathons.phases.update');

    // عرض الجوائز
    Route::get(
        '/hackathons/{hackathon}/prizes',
        [HackathonController::class, 'editPrizes']
    )->name('hackathons.prizes.edit');

    // حفظ الجوائز
    Route::put(
        '/hackathons/{hackathon}/prizes',
        [HackathonController::class, 'updatePrizes']
    )->name('hackathons.prizes.update');

    // عرض شروط المشاركة
    Route::get(
        '/hackathons/{hackathon}/conditions',
        [HackathonController::class, 'editConditions']
    )->name('hackathons.conditions.edit');

    // حفظ شروط المشاركة
    Route::put(
        '/hackathons/{hackathon}/conditions',
        [HackathonController::class, 'updateConditions']
    )->name('hackathons.conditions.update');

    Route::get(
        '/hackathons/{hackathon}/registration-form',
        [HackathonController::class, 'editForm']
    )->name('hackathons.form.edit');

    Route::put(
        '/hackathons/{hackathon}/registration-form',
        [HackathonController::class, 'updateForm']
    )->name('hackathons.form.update');
});
