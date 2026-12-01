<?php

use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ResetPasswordController;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\tables\Basic as TablesBasic;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\Web\ChargerManagementController;
use App\Http\Controllers\Web\ChargingSessionManagementController;
use App\Http\Controllers\Web\ConnectorManagementController;
use App\Http\Controllers\Web\RoleManagementController;
use App\Http\Controllers\Web\StationManagementController;
use App\Http\Controllers\Web\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth'], function () {
    // Main Page Route
    Route::get('/', [Analytics::class, 'index'])->name('dashboard-analytics');

    // layout
    Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
    Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
    Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
    Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
    Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');

    // pages
    Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
    Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])->name('pages-account-settings-notifications');
    Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');
    Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');
    Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])->name('pages-misc-under-maintenance');

    // cards
    Route::get('/cards/basic', [CardBasic::class, 'index'])->name('cards-basic');

    // User Interface
    Route::get('/ui/accordion', [Accordion::class, 'index'])->name('ui-accordion');
    Route::get('/ui/alerts', [Alerts::class, 'index'])->name('ui-alerts');
    Route::get('/ui/badges', [Badges::class, 'index'])->name('ui-badges');
    Route::get('/ui/buttons', [Buttons::class, 'index'])->name('ui-buttons');
    Route::get('/ui/carousel', [Carousel::class, 'index'])->name('ui-carousel');
    Route::get('/ui/collapse', [Collapse::class, 'index'])->name('ui-collapse');
    Route::get('/ui/dropdowns', [Dropdowns::class, 'index'])->name('ui-dropdowns');
    Route::get('/ui/footer', [Footer::class, 'index'])->name('ui-footer');
    Route::get('/ui/list-groups', [ListGroups::class, 'index'])->name('ui-list-groups');
    Route::get('/ui/modals', [Modals::class, 'index'])->name('ui-modals');
    Route::get('/ui/navbar', [Navbar::class, 'index'])->name('ui-navbar');
    Route::get('/ui/offcanvas', [Offcanvas::class, 'index'])->name('ui-offcanvas');
    Route::get('/ui/pagination-breadcrumbs', [PaginationBreadcrumbs::class, 'index'])->name('ui-pagination-breadcrumbs');
    Route::get('/ui/progress', [Progress::class, 'index'])->name('ui-progress');
    Route::get('/ui/spinners', [Spinners::class, 'index'])->name('ui-spinners');
    Route::get('/ui/tabs-pills', [TabsPills::class, 'index'])->name('ui-tabs-pills');
    Route::get('/ui/toasts', [Toasts::class, 'index'])->name('ui-toasts');
    Route::get('/ui/tooltips-popovers', [TooltipsPopovers::class, 'index'])->name('ui-tooltips-popovers');
    Route::get('/ui/typography', [Typography::class, 'index'])->name('ui-typography');

    // extended ui
    Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])->name('extended-ui-perfect-scrollbar');
    Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])->name('extended-ui-text-divider');

    // icons
    Route::get('/icons/boxicons', [Boxicons::class, 'index'])->name('icons-boxicons');

    // form elements
    Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])->name('forms-basic-inputs');
    Route::get('/forms/input-groups', [InputGroups::class, 'index'])->name('forms-input-groups');

    // form layouts
    Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])->name('form-layouts-vertical');
    Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])->name('form-layouts-horizontal');

    // tables
    Route::get('/tables/basic', [TablesBasic::class, 'index'])->name('tables-basic');

});

Route::prefix('/admin/auth')->middleware('guest')->group(function () {
    Route::get('/login', [LoginBasic::class, 'index'])->name('login');
    Route::get('/register', [RegisterBasic::class, 'index'])->name('register');

    Route::get('/forgot-password', [ForgotPasswordBasic::class, 'index'])->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordBasic::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

    Route::post('/login', [LoginBasic::class, 'Login'])->name('login.submit');

});

Route::prefix('/admin')->middleware(['auth', 'AdminOrStaff'])->group(function () {

    Route::get('/admins', [UserManagementController::class, 'index'])->name('user-management.index');
    Route::post('/admins', [UserManagementController::class, 'store'])->name('user-management.store');
    Route::post('/admins/{id}/roles', [UserManagementController::class, 'updateRoles'])->name('user-management.roles');
    Route::put('/admins/{id}', [UserManagementController::class, 'update'])->name('user-management.update');
    Route::delete('/admins/{id}', [UserManagementController::class, 'destroy'])->name('user-management.destroy');

    Route::get('/permissions', [RoleManagementController::class, 'index'])->name('permissions.index');
    Route::get('/roles', [RoleManagementController::class, 'index'])->name('role-permission.index');
    Route::post('/roles', [RoleManagementController::class, 'store'])->name('role-permission.store');
    Route::put('/roles/{id}', [RoleManagementController::class, 'update'])->name('role-permission.update');
    Route::delete('/roles/{id}', [RoleManagementController::class, 'destroy'])->name('role-permission.destroy');

    Route::delete('/auth/logout', [LoginBasic::class, 'Logout'])->name('logout');

    Route::get('/profile', [LoginBasic::class, 'currentProfile'])->name('profile');

    Route::get('stations', [StationManagementController::class, 'index'])->name('stations.index');
    Route::post('stations', [StationManagementController::class, 'store'])->name('stations.store');
    Route::put('stations/{station}', [StationManagementController::class, 'update'])->name('stations.update');
    Route::delete('stations/{station}', [StationManagementController::class, 'destroy'])->name('stations.destroy');

    Route::get('chargers', [ChargerManagementController::class, 'index'])->name('chargers.index');
    Route::get('charging-sessions', [ChargingSessionManagementController::class, 'index'])->name('charging-sessions.index');
    Route::get('charging-sessions/{reservation}', [ChargingSessionManagementController::class, 'show'])->name('charging-sessions.show');
    Route::post('charging-sessions/{reservation}/start', [ChargingSessionManagementController::class, 'start'])->name('charging-sessions.start');
    Route::post('charging-sessions/{reservation}/cancel', [ChargingSessionManagementController::class, 'cancel'])->name('charging-sessions.cancel');
    Route::post('charging-sessions/{reservation}/stop', [ChargingSessionManagementController::class, 'stop'])->name('charging-sessions.stop');
    Route::post('charging-sessions/{reservation}/car-left', [ChargingSessionManagementController::class, 'carLeft'])->name('charging-sessions.car-left');
    Route::post('chargers/attach', [ChargerManagementController::class, 'attach'])->name('chargers.attach');
    Route::post('chargers/{charger}/connectors', [ConnectorManagementController::class, 'store'])->name('chargers.connectors.store');
    Route::put('connectors/{connector}', [ConnectorManagementController::class, 'update'])->name('connectors.update');
    Route::patch('connectors/{connector}/out-of-service', [ConnectorManagementController::class, 'markOutOfService'])->name('connectors.out-of-service');
    Route::patch('connectors/{connector}/available', [ConnectorManagementController::class, 'markAvailable'])->name('connectors.available');
    Route::patch('chargers/{charger}/detach', [ChargerManagementController::class, 'detach'])->name('chargers.detach');
    Route::patch('chargers/{charger}/out-of-service', [ChargerManagementController::class, 'markOutOfService'])->name('chargers.out-of-service');
    Route::patch('chargers/{charger}/available', [ChargerManagementController::class, 'markAvailable'])->name('chargers.available');
    Route::put('chargers/{charger}', [ChargerManagementController::class, 'update'])->name('chargers.update');
});
