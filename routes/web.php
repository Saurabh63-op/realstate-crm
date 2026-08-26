<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Builder;
use App\Http\Controllers\Agent;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isBuilder()) {
            return redirect('/builder/dashboard');
        } elseif ($user->isAgent()) {
            return redirect('/agent/dashboard');
        } elseif ($user->isCustomer()) {
            return redirect('/customer/dashboard');
        }
    }
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Builder =====
Route::middleware(['auth', 'role:builder'])->prefix('builder')->name('builder.')->group(function () {
    Route::get('/dashboard', [Builder\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('properties', Builder\PropertyController::class);
    Route::post('/units/{unit}/update', [Builder\PropertyController::class, 'updateUnit'])->name('units.update');
    Route::resource('agents', Builder\AgentController::class);

    Route::get('/leads', [Builder\LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{lead}', [Builder\LeadController::class, 'show'])->name('leads.show');
    Route::post('/leads/{lead}/assign', [Builder\LeadController::class, 'assign'])->name('leads.assign');
    Route::post('/leads/{lead}/status', [Builder\LeadController::class, 'updateStatus'])->name('leads.status');

    Route::get('/site-visits', [Builder\SiteVisitController::class, 'index'])->name('site_visits.index');

    Route::get('/payments', [Builder\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [Builder\PaymentController::class, 'store'])->name('payments.store');
    Route::post('/payments/{payment}/verify', [Builder\PaymentController::class, 'verify'])->name('payments.verify');
    Route::get('/payments/{payment}/invoice', [Builder\PaymentController::class, 'invoice'])->name('payments.invoice');
    Route::get('/payments/{booking}/ledger-pdf', [Builder\PaymentController::class, 'ledgerPdf'])->name('payments.ledger_pdf');
    Route::get('/payments/{booking}/export-csv', [Builder\PaymentController::class, 'exportCsv'])->name('payments.export_csv');

    Route::get('/marketing', [Builder\MarketingController::class, 'index'])->name('marketing.index');

    Route::get('/documents', [Builder\DocumentController::class, 'index'])->name('documents.index');
    Route::get('/reports', [Builder\ReportController::class, 'index'])->name('reports.index');

    Route::get('/commissions', [Builder\CommissionController::class, 'index'])->name('commissions.index');
    Route::post('/commissions/{commission}/approve', [Builder\CommissionController::class, 'approve'])->name('commissions.approve');

    Route::get('/settings', [Builder\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [Builder\SettingsController::class, 'update'])->name('settings.update');
});

// ===== Agent =====
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [Agent\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/leads', [Agent\LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/create', [Agent\LeadController::class, 'create'])->name('leads.create');
    Route::post('/leads', [Agent\LeadController::class, 'store'])->name('leads.store');
    Route::get('/leads/{lead}', [Agent\LeadController::class, 'show'])->name('leads.show');
    Route::post('/leads/{lead}', [Agent\LeadController::class, 'update'])->name('leads.update');

    Route::get('/followups', [Agent\FollowupController::class, 'index'])->name('followups.index');
    Route::post('/followups', [Agent\FollowupController::class, 'store'])->name('followups.store');
    Route::post('/followups/{followup}/complete', [Agent\FollowupController::class, 'complete'])->name('followups.complete');

    Route::get('/site-visits', [Agent\SiteVisitController::class, 'index'])->name('site_visits.index');
    Route::post('/site-visits', [Agent\SiteVisitController::class, 'store'])->name('site_visits.store');
    Route::post('/site-visits/{siteVisit}/complete', [Agent\SiteVisitController::class, 'complete'])->name('site_visits.complete');

    Route::get('/properties', [Agent\PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/{property}', [Agent\PropertyController::class, 'show'])->name('properties.show');

    Route::get('/deals', [Agent\DealController::class, 'index'])->name('deals.index');
    Route::get('/deals/{booking}', [Agent\DealController::class, 'show'])->name('deals.show');

    Route::get('/performance', [Agent\PerformanceController::class, 'index'])->name('performance.index');

    Route::get('/payments', [Agent\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [Agent\PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}/invoice', [Agent\PaymentController::class, 'invoice'])->name('payments.invoice');
    Route::get('/payments/{booking}/ledger-pdf', [Agent\PaymentController::class, 'ledgerPdf'])->name('payments.ledger_pdf');
    Route::get('/payments/{booking}/export-csv', [Agent\PaymentController::class, 'exportCsv'])->name('payments.export_csv');

    Route::get('/documents', [Agent\DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [Agent\DocumentController::class, 'store'])->name('documents.store');
});

// ===== Customer =====
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ledger', [App\Http\Controllers\Customer\DashboardController::class, 'ledger'])->name('ledger');
});
