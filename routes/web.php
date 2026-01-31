<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, RegisterController, ForgotPasswordController, ResetPasswordController};
use App\Http\Controllers\HomeController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// ========== PUBLIC ROUTES ==========
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/home', [HomeController::class, 'home'])->name('home');

// ========== AUTH ROUTES ==========
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ========== EMAIL VERIFICATION ==========
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/home');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware(['auth', 'throttle:6,1'])->name('verification.send');
});

// ========== PROTECTED ROUTES ==========
Route::middleware(['auth', 'check.user.active'])->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // ========== SYSTEM ADMIN ROUTES ==========
    Route::middleware(['role:system_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('index');
            Route::get('/pending', [App\Http\Controllers\Admin\UserController::class, 'pending'])->name('pending');
            Route::get('/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('update');
            Route::get('/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('show');
            Route::delete('/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('destroy');
            Route::post('/{user}/approve', [App\Http\Controllers\Admin\UserController::class, 'approve'])->name('approve');
            Route::post('/{user}/reject', [App\Http\Controllers\Admin\UserController::class, 'reject'])->name('reject');
            Route::post('/{user}/suspend', [App\Http\Controllers\Admin\UserController::class, 'suspend'])->name('suspend');
            Route::post('/{user}/activate', [App\Http\Controllers\Admin\UserController::class, 'activate'])->name('activate');
            Route::get('/{user}/activity', [App\Http\Controllers\Admin\UserController::class, 'activity'])->name('activity');
            Route::post('/{user}/reset-password', [App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('reset-password');

            // Staff Management
            Route::get('/create/staff', [App\Http\Controllers\Admin\UserController::class, 'createStaff'])->name('create.staff');
            Route::post('/staff', [App\Http\Controllers\Admin\UserController::class, 'storeStaff'])->name('store.staff');
        });

        // System Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/general', [App\Http\Controllers\Admin\SettingController::class, 'general'])->name('general');
            Route::get('/email', [App\Http\Controllers\Admin\SettingController::class, 'email'])->name('email');
            Route::get('/sms', [App\Http\Controllers\Admin\SettingController::class, 'sms'])->name('sms');
            Route::get('/notifications', [App\Http\Controllers\Admin\SettingController::class, 'notifications'])->name('notifications');
            Route::post('/general/update', [App\Http\Controllers\Admin\SettingController::class, 'updateGeneral'])->name('update-general');
            Route::post('/email/update', [App\Http\Controllers\Admin\SettingController::class, 'updateEmail'])->name('update-email');

            // System Management Routes
            Route::get('/system', [App\Http\Controllers\Admin\SettingController::class, 'system'])->name('system');
            Route::get('/database', [App\Http\Controllers\Admin\SettingController::class, 'database'])->name('database');
            Route::get('/backup', [App\Http\Controllers\Admin\SettingController::class, 'backup'])->name('backup');
            Route::post('/system/update', [App\Http\Controllers\Admin\SettingController::class, 'updateSystem'])->name('update-system');
            Route::post('/database/backup', [App\Http\Controllers\Admin\SettingController::class, 'backupDatabase'])->name('database.backup');
            Route::post('/database/restore', [App\Http\Controllers\Admin\SettingController::class, 'restoreDatabase'])->name('database.restore');
        });

        // Audit
        Route::prefix('audit')->name('audit.')->group(function () {
            Route::get('/logs', [App\Http\Controllers\Admin\AuditController::class, 'logs'])->name('logs');
            Route::get('/activities', [App\Http\Controllers\Admin\AuditController::class, 'activities'])->name('activities');
            Route::get('/login-history', [App\Http\Controllers\Admin\AuditController::class, 'loginHistory'])->name('login-history');
            Route::get('/transactions', [App\Http\Controllers\Admin\AuditController::class, 'transactions'])->name('transactions');
            Route::get('/users/{user}/activity', [App\Http\Controllers\Admin\AuditController::class, 'userActivity'])->name('user.activity');
        });

        // System Health
        Route::prefix('system')->name('system.')->group(function () {
            Route::get('/status', [App\Http\Controllers\Admin\SystemController::class, 'status'])->name('status');
            Route::get('/performance', [App\Http\Controllers\Admin\SystemController::class, 'performance'])->name('performance');
            Route::get('/logs', [App\Http\Controllers\Admin\SystemController::class, 'logs'])->name('logs');
            Route::get('/monitoring', [App\Http\Controllers\Admin\SystemController::class, 'monitoring'])->name('monitoring');
        });
    });

   // ========== HEAD OFFICE ROUTES ==========
Route::middleware(['role:head_office_admin,head_office_manager'])->prefix('head-office')->name('head-office.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HeadOffice\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/activities', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getActivities'])->name('dashboard.activities');
    Route::get('/dashboard/daily-summary', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getDailySummary'])->name('dashboard.daily-summary');
    Route::get('/dashboard/branch-comparison', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getBranchComparison'])->name('dashboard.branch-comparison');
    Route::get('/dashboard/financial-trends', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getFinancialTrends'])->name('dashboard.financial-trends');
    Route::get('/dashboard/stats-summary', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getStatsSummary'])->name('dashboard.stats-summary');
    Route::get('/dashboard/loan-analytics', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getLoanAnalytics'])->name('dashboard.loan-analytics');
    Route::get('/dashboard/quick-stats', [App\Http\Controllers\HeadOffice\DashboardController::class, 'getQuickStats'])->name('dashboard.quick-stats');




    Route::get('/overview', [App\Http\Controllers\HeadOffice\OverviewController::class, 'index'])->name('overview');

    // Branch Management
    Route::prefix('branches')->name('branches.')->group(function () {
        Route::get('/', [App\Http\Controllers\HeadOffice\BranchController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\HeadOffice\BranchController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\HeadOffice\BranchController::class, 'store'])->name('store');
        Route::get('/{branch}/edit', [App\Http\Controllers\HeadOffice\BranchController::class, 'edit'])->name('edit');
        Route::put('/{branch}', [App\Http\Controllers\HeadOffice\BranchController::class, 'update'])->name('update');
        Route::get('/{branch}', [App\Http\Controllers\HeadOffice\BranchController::class, 'show'])->name('show');
        Route::delete('/{branch}', [App\Http\Controllers\HeadOffice\BranchController::class, 'destroy'])->name('destroy');
        Route::post('/{branch}/activate', [App\Http\Controllers\HeadOffice\BranchController::class, 'activate'])->name('activate');
        Route::post('/{branch}/deactivate', [App\Http\Controllers\HeadOffice\BranchController::class, 'deactivate'])->name('deactivate');
        Route::get('/{branch}/performance', [App\Http\Controllers\HeadOffice\BranchController::class, 'performance'])->name('performance');
        Route::get('/{branch}/statistics', [App\Http\Controllers\HeadOffice\BranchController::class, 'statistics'])->name('statistics');
        Route::get('/{branch}/users', [App\Http\Controllers\HeadOffice\BranchController::class, 'users'])->name('users');
        Route::post('/{branch}/assign-manager', [App\Http\Controllers\HeadOffice\BranchController::class, 'assignManager'])->name('assign-manager');
        Route::post('/{branch}/unassign-manager', [App\Http\Controllers\HeadOffice\BranchController::class, 'unassignManager'])->name('unassign-manager');
        Route::get('/{branch}/daily-stats/{date?}', [App\Http\Controllers\HeadOffice\BranchController::class, 'dailyStats'])->name('daily-stats');
        Route::get('/{branch}/monthly-summary/{year?}/{month?}', [App\Http\Controllers\HeadOffice\BranchController::class, 'monthlySummary'])->name('monthly-summary');
    });

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [App\Http\Controllers\HeadOffice\UserController::class, 'index'])->name('index');
        Route::get('/pending', [App\Http\Controllers\HeadOffice\UserController::class, 'pending'])->name('pending');


        Route::get('/create', [App\Http\Controllers\HeadOffice\UserController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\HeadOffice\UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [App\Http\Controllers\HeadOffice\UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [App\Http\Controllers\HeadOffice\UserController::class, 'update'])->name('update');
        Route::get('/{user}', [App\Http\Controllers\HeadOffice\UserController::class, 'show'])->name('show');
        Route::delete('/{user}', [App\Http\Controllers\HeadOffice\UserController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/reset-password', [App\Http\Controllers\HeadOffice\UserController::class, 'resetPassword'])->name('reset-password');
        Route::get('/{user}/activity', [App\Http\Controllers\HeadOffice\UserController::class, 'activity'])->name('activity');
        Route::post('/{user}/activate', [App\Http\Controllers\HeadOffice\UserController::class, 'activate'])->name('activate');
        Route::post('/{user}/deactivate', [App\Http\Controllers\HeadOffice\UserController::class, 'deactivate'])->name('deactivate');
        Route::post('/{user}/suspend', [App\Http\Controllers\HeadOffice\UserController::class, 'suspend'])->name('suspend');
        Route::post('/{user}/approve', [App\Http\Controllers\HeadOffice\UserController::class, 'approve'])->name('approve');
        Route::post('/{user}/reject', [App\Http\Controllers\HeadOffice\UserController::class, 'reject'])->name('reject');
        Route::get('/search', [App\Http\Controllers\HeadOffice\UserController::class, 'search'])->name('search');
        Route::get('/export', [App\Http\Controllers\HeadOffice\UserController::class, 'export'])->name('export');

    });

    // Loan Management
   Route::prefix('loans')->name('loans.')->group(function () {
    // ========== LISTING ROUTES ==========
    Route::get('/', [App\Http\Controllers\HeadOffice\LoanController::class, 'index'])->name('index');
    Route::get('/pending', [App\Http\Controllers\HeadOffice\LoanController::class, 'pending'])->name('pending');
    Route::get('/approved', [App\Http\Controllers\HeadOffice\LoanController::class, 'approved'])->name('approved');
    Route::get('/disbursed', [App\Http\Controllers\HeadOffice\LoanController::class, 'disbursed'])->name('disbursed');
    Route::get('/active', [App\Http\Controllers\HeadOffice\LoanController::class, 'active'])->name('active');
    Route::get('/defaulted', [App\Http\Controllers\HeadOffice\LoanController::class, 'defaulted'])->name('defaulted');
    Route::get('/export-approved', [App\Http\Controllers\HeadOffice\LoanController::class, 'exportApproved'])->name('export-approved');

     Route::post('/{loan}/send-notification', [App\Http\Controllers\HeadOffice\LoanController::class, 'sendNotification'])->name('send-notification');
    Route::post('/penalty-waivers', [App\Http\Controllers\HeadOffice\LoanController::class, 'storePenaltyWaiver'])->name('penalty-waivers.store');
    Route::get('/{loan}/create-repayment', [App\Http\Controllers\HeadOffice\LoanController::class, 'createRepayment'])->name('create-repayment');
    Route::post('/{loan}/repayments', [App\Http\Controllers\HeadOffice\LoanController::class, 'storeRepayment'])->name('store-repayment');
    Route::post('/{loan}/send-reminder', [App\Http\Controllers\HeadOffice\LoanController::class, 'sendReminder'])->name('send-reminder');

    // ========== FEATURE ROUTES ==========
    Route::get('/portfolio', [App\Http\Controllers\HeadOffice\LoanController::class, 'portfolio'])->name('portfolio');
    Route::get('/penalty-waivers', [App\Http\Controllers\HeadOffice\LoanController::class, 'penaltyWaivers'])->name('penalty-waivers');
    Route::post('/penalty-waivers/{waiver}/approve', [App\Http\Controllers\HeadOffice\LoanController::class, 'approvePenaltyWaiver'])->name('penalty-waivers.approve');

    Route::get('/calculator', [App\Http\Controllers\HeadOffice\LoanController::class, 'calculator'])->name('calculator');
    Route::post('/calculate', [App\Http\Controllers\HeadOffice\LoanController::class, 'calculate'])->name('calculate');

    Route::get('/audit-logs', [App\Http\Controllers\HeadOffice\LoanController::class, 'auditLogs'])->name('audit-logs');

    // ========== SINGLE LOAN ROUTES ==========
    Route::get('/{loan}', [App\Http\Controllers\HeadOffice\LoanController::class, 'show'])->name('show');
    Route::post('/{loan}/approve', [App\Http\Controllers\HeadOffice\LoanController::class, 'approve'])->name('approve');
    Route::post('/{loan}/reject', [App\Http\Controllers\HeadOffice\LoanController::class, 'reject'])->name('reject');
    Route::post('/{loan}/request-info', [App\Http\Controllers\HeadOffice\LoanController::class, 'requestInfo'])->name('request-info');
    Route::post('/{loan}/disburse', [App\Http\Controllers\HeadOffice\LoanController::class, 'disburse'])->name('disburse');

    // ========== LOAN SUB-ROUTES ==========
    Route::get('/{loan}/repayments', [App\Http\Controllers\HeadOffice\LoanController::class, 'repayments'])->name('repayments');
    Route::get('/{loan}/repayments/create', [App\Http\Controllers\HeadOffice\LoanController::class, 'createRepayment'])->name('repayments.create');
    Route::post('/{loan}/repayments', [App\Http\Controllers\HeadOffice\LoanController::class, 'storeRepayment'])->name('repayments.store');

    Route::get('/{loan}/guarantors', [App\Http\Controllers\HeadOffice\LoanController::class, 'guarantors'])->name('guarantors');
    Route::get('/{loan}/collaterals', [App\Http\Controllers\HeadOffice\LoanController::class, 'collaterals'])->name('collaterals');
    Route::get('/{loan}/savings-buffer', [App\Http\Controllers\HeadOffice\LoanController::class, 'savingsBuffer'])->name('savings-buffer');
    Route::get('/{loan}/statement', [App\Http\Controllers\HeadOffice\LoanController::class, 'statement'])->name('statement');

    // ========== BULK OPERATION ROUTES ==========
    Route::post('/bulk-disburse', [App\Http\Controllers\HeadOffice\LoanController::class, 'bulkDisburse'])->name('bulk-disburse');
    Route::post('/bulk-penalty-waivers', [App\Http\Controllers\HeadOffice\LoanController::class, 'bulkPenaltyWaivers'])->name('bulk-penalty-waivers');
    Route::post('/bulk-notify', [App\Http\Controllers\HeadOffice\LoanController::class, 'bulkNotify'])->name('bulk-notify');

    // ========== EXPORT ROUTES ==========
    Route::get('/export/{status}', [App\Http\Controllers\HeadOffice\LoanController::class, 'export'])->name('export');
    Route::post('/export-sacco-report', [App\Http\Controllers\HeadOffice\LoanController::class, 'exportSaccoReport'])->name('export-sacco-report');

    // ========== SETTINGS ROUTES ==========
    Route::post('/update-settings', [App\Http\Controllers\HeadOffice\LoanController::class, 'updateSettings'])->name('update-settings');
    Route::post('/update-sacco-settings', [App\Http\Controllers\HeadOffice\LoanController::class, 'updateSaccoSettings'])->name('update-sacco-settings');

    // ========== NEW SACCO ROUTES ==========
    Route::get('/sacco-dashboard', [App\Http\Controllers\HeadOffice\LoanController::class, 'saccoDashboard'])->name('sacco-dashboard');
    Route::get('/overdue-guarantor-contacts', [App\Http\Controllers\HeadOffice\LoanController::class, 'overdueGuarantorContacts'])->name('overdue-guarantor-contacts');
    Route::post('/guarantors/{guarantor}/update-contact', [App\Http\Controllers\HeadOffice\LoanController::class, 'updateGuarantorContact'])->name('guarantors.update-contact');
    Route::get('/forced-savings-report', [App\Http\Controllers\HeadOffice\LoanController::class, 'forcedSavingsReport'])->name('forced-savings-report');
    Route::get('/savings-buffer-report', [App\Http\Controllers\HeadOffice\LoanController::class, 'savingsBufferReport'])->name('savings-buffer-report');
    Route::post('/{loan}/approve-with-forced-savings', [App\Http\Controllers\HeadOffice\LoanController::class, 'approveWithForcedSavings'])->name('approve-with-forced-savings');

    // Add these routes inside the 'head-office.loans.' route group

// ========== BUFFER REPAYMENT ROUTES ==========
Route::post('/{loan}/buffer-payment', [App\Http\Controllers\HeadOffice\LoanController::class, 'processBufferPayment'])
    ->name('buffer-payment');

Route::get('/{loan}/buffer-eligibility', [App\Http\Controllers\HeadOffice\LoanController::class, 'checkBufferEligibility'])
    ->name('buffer-eligibility');

// Buffer repayment specific route (for creating buffer-only payments)
Route::get('/{loan}/create-buffer-repayment', [App\Http\Controllers\HeadOffice\LoanController::class, 'createBufferRepayment'])
    ->name('create-buffer-repayment');

// ========== BULK BUFFER OPERATIONS ==========
Route::post('/bulk-buffer-payments', [App\Http\Controllers\HeadOffice\LoanController::class, 'bulkBufferPayments'])
    ->name('bulk-buffer-payments');

// ========== BUFFER REPAYMENT REVERSAL ==========
Route::post('/repayments/{repayment}/reverse-buffer', [App\Http\Controllers\HeadOffice\LoanController::class, 'reverseBufferRepayment'])
    ->name('repayments.reverse-buffer');


    });




Route::prefix('savings')->name('savings.')->group(function () {
    // ========== SPECIFIC ROUTES (MUST COME FIRST) ==========
    Route::get('/', [App\Http\Controllers\HeadOffice\SavingsController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\HeadOffice\SavingsController::class, 'create'])->name('create');
    Route::post('/store', [App\Http\Controllers\HeadOffice\SavingsController::class, 'store'])->name('store');
    Route::get('/deposits', [App\Http\Controllers\HeadOffice\SavingsController::class, 'deposits'])->name('deposits');
    Route::get('/withdrawals', [App\Http\Controllers\HeadOffice\SavingsController::class, 'withdrawals'])->name('withdrawals');
    Route::get('/dashboard', [App\Http\Controllers\HeadOffice\SavingsController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [App\Http\Controllers\HeadOffice\SavingsController::class, 'settings'])->name('settings');
    Route::get('/export', [App\Http\Controllers\HeadOffice\SavingsController::class, 'export'])->name('export');

    Route::get('/receipt', function () {
        return view('receipts.savings-receipt');
    })->name('receipt');

    Route::post('/{user}/statement', [App\Http\Controllers\HeadOffice\SavingsController::class, 'generateStatement'])
        ->name('generate-statement');

    // ========== ENHANCED AJAX/API ROUTES ==========
    Route::post('/search-members', [App\Http\Controllers\HeadOffice\SavingsController::class, 'searchMembers'])->name('search-members');
    Route::post('/recent-transactions', [App\Http\Controllers\HeadOffice\SavingsController::class, 'getRecentTransactions'])->name('recent-transactions');
    Route::get('/today-statistics', [App\Http\Controllers\HeadOffice\SavingsController::class, 'getTodayStatistics'])->name('today-statistics');
    Route::post('/check-balance', [App\Http\Controllers\HeadOffice\SavingsController::class, 'checkBalance'])->name('check-balance');

    Route::get('/member-loans', [App\Http\Controllers\HeadOffice\SavingsController::class, 'getMemberLoans'])->name('member-loans');

    // ========== BULK OPERATIONS ==========
    Route::post('/bulk-verify', [App\Http\Controllers\HeadOffice\SavingsController::class, 'bulkVerify'])->name('bulk.verify');
    Route::post('/bulk-approve', [App\Http\Controllers\HeadOffice\SavingsController::class, 'bulkApprove'])->name('bulk.approve');

    // ========== ENHANCED EXPORT ==========
    Route::post('/export-enhanced', [App\Http\Controllers\HeadOffice\SavingsController::class, 'export'])->name('export.enhanced');
    Route::get('/member/{user}/statement', [App\Http\Controllers\HeadOffice\SavingsController::class, 'generateStatement'])->name('member.statement');

    // ========== MEMBER PORTFOLIO ==========
    Route::get('/member/{user}/portfolio', [App\Http\Controllers\HeadOffice\SavingsController::class, 'memberPortfolio'])->name('member.portfolio');

    // ========== SETTINGS ROUTES ==========
    Route::post('/settings/update', [App\Http\Controllers\HeadOffice\SavingsController::class, 'updateSettings'])->name('settings.update');

    // ========== INTEREST MANAGEMENT ==========
    Route::prefix('interest')->name('interest.')->group(function () {
        Route::get('/calculation', [App\Http\Controllers\HeadOffice\SavingsController::class, 'interestCalculation'])->name('calculation');
        Route::post('/calculate-preview', [App\Http\Controllers\HeadOffice\SavingsController::class, 'calculateInterestPreview'])->name('calculate.preview');
        Route::post('/post', [App\Http\Controllers\HeadOffice\SavingsController::class, 'postInterest'])->name('post');
        Route::get('/transactions', [App\Http\Controllers\HeadOffice\SavingsController::class, 'interestTransactions'])->name('transactions');
        Route::get('/batch/{id}', [App\Http\Controllers\HeadOffice\SavingsController::class, 'interestBatchDetails'])->name('batch.details');
        Route::post('/batch/{id}/reverse', [App\Http\Controllers\HeadOffice\SavingsController::class, 'reverseInterest'])->name('batch.reverse');
    });

    // ========== BUFFER TRANSACTIONS ==========
    Route::prefix('buffer')->name('buffer.')->group(function () {
        Route::get('/transactions', [App\Http\Controllers\HeadOffice\SavingsController::class, 'bufferTransactions'])->name('transactions');
        Route::get('/create', [App\Http\Controllers\HeadOffice\SavingsController::class, 'createBufferTransaction'])->name('create');
        Route::post('/store', [App\Http\Controllers\HeadOffice\SavingsController::class, 'storeBufferTransaction'])->name('store');
    });

    // ========== MEMBER STATEMENTS ==========
    Route::get('/member/{user}/portfolio', [App\Http\Controllers\HeadOffice\SavingsController::class, 'memberPortfolio'])->name('member-portfolio');
    Route::get('/member/{user}/statement', [App\Http\Controllers\HeadOffice\SavingsController::class, 'generateStatementForm'])->name('generate-statement-form');

    // ========== PARAMETERIZED ROUTES (MUST COME LAST) ==========
    Route::get('/{saving}', [App\Http\Controllers\HeadOffice\SavingsController::class, 'show'])->name('show');
    Route::get('/{saving}/edit', [App\Http\Controllers\HeadOffice\SavingsController::class, 'edit'])->name('edit');
    Route::put('/{saving}/update', [App\Http\Controllers\HeadOffice\SavingsController::class, 'update'])->name('update');
    Route::delete('/{saving}/destroy', [App\Http\Controllers\HeadOffice\SavingsController::class, 'destroy'])->name('destroy');
    Route::post('/{saving}/verify', [App\Http\Controllers\HeadOffice\SavingsController::class, 'verify'])->name('verify');
    Route::post('/{saving}/approve', [App\Http\Controllers\HeadOffice\SavingsController::class, 'approve'])->name('approve');
    Route::post('/{saving}/reject', [App\Http\Controllers\HeadOffice\SavingsController::class, 'reject'])->name('reject');
    Route::post('/{saving}/reverse', [App\Http\Controllers\HeadOffice\SavingsController::class, 'reverse'])->name('reverse');
});

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [App\Http\Controllers\HeadOffice\ReportController::class, 'financial'])->name('financial');
        Route::get('/branch-performance', [App\Http\Controllers\HeadOffice\ReportController::class, 'branchPerformance'])->name('branch-performance');
        Route::get('/membership', [App\Http\Controllers\HeadOffice\ReportController::class, 'membership'])->name('membership');
        Route::get('/savings', [App\Http\Controllers\HeadOffice\ReportController::class, 'savings'])->name('savings');
        Route::get('/loans', [App\Http\Controllers\HeadOffice\ReportController::class, 'loans'])->name('loans');
        Route::get('/expenses', [App\Http\Controllers\HeadOffice\ReportController::class, 'expenses'])->name('expenses');
        Route::get('/audit', [App\Http\Controllers\HeadOffice\ReportController::class, 'audit'])->name('audit');
        Route::get('/par', [App\Http\Controllers\HeadOffice\ReportController::class, 'par'])->name('par');
        Route::get('/cash-flow', [App\Http\Controllers\HeadOffice\ReportController::class, 'cashFlow'])->name('cash-flow');
        Route::get('/transaction-summary', [App\Http\Controllers\HeadOffice\ReportController::class, 'transactionSummary'])->name('transaction-summary');
        Route::get('/collection-summary', [App\Http\Controllers\HeadOffice\ReportController::class, 'collectionSummary'])->name('collection-summary');
        Route::get('/repayment-summary', [App\Http\Controllers\HeadOffice\ReportController::class, 'repaymentSummary'])->name('repayment-summary');
        Route::get('/export/{type}', [App\Http\Controllers\HeadOffice\ReportController::class, 'export'])->name('export');
        Route::post('/generate', [App\Http\Controllers\HeadOffice\ReportController::class, 'generate'])->name('generate');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/system', [App\Http\Controllers\HeadOffice\SettingController::class, 'system'])->name('system');
        Route::get('/financial', [App\Http\Controllers\HeadOffice\SettingController::class, 'financial'])->name('financial');
        Route::get('/users', [App\Http\Controllers\HeadOffice\SettingController::class, 'users'])->name('users');
        Route::get('/roles', [App\Http\Controllers\HeadOffice\SettingController::class, 'roles'])->name('roles');
        Route::get('/permissions', [App\Http\Controllers\HeadOffice\SettingController::class, 'permissions'])->name('permissions');
        Route::get('/email', [App\Http\Controllers\HeadOffice\SettingController::class, 'email'])->name('email');
        Route::get('/sms', [App\Http\Controllers\HeadOffice\SettingController::class, 'sms'])->name('sms');
        Route::get('/notifications', [App\Http\Controllers\HeadOffice\SettingController::class, 'notifications'])->name('notifications');
        Route::post('/system/update', [App\Http\Controllers\HeadOffice\SettingController::class, 'updateSystem'])->name('update-system');
        Route::post('/financial/update', [App\Http\Controllers\HeadOffice\SettingController::class, 'updateFinancial'])->name('update-financial');
        Route::post('/email/update', [App\Http\Controllers\HeadOffice\SettingController::class, 'updateEmail'])->name('update-email');
        Route::post('/sms/update', [App\Http\Controllers\HeadOffice\SettingController::class, 'updateSms'])->name('update-sms');
        Route::post('/notifications/update', [App\Http\Controllers\HeadOffice\SettingController::class, 'updateNotifications'])->name('update-notifications');
        Route::post('/roles/store', [App\Http\Controllers\HeadOffice\SettingController::class, 'storeRole'])->name('store-role');
        Route::put('/roles/{role}', [App\Http\Controllers\HeadOffice\SettingController::class, 'updateRole'])->name('update-role');
        Route::delete('/roles/{role}', [App\Http\Controllers\HeadOffice\SettingController::class, 'destroyRole'])->name('destroy-role');
        Route::post('/permissions/sync', [App\Http\Controllers\HeadOffice\SettingController::class, 'syncPermissions'])->name('sync-permissions');
    });

    // Audit
    Route::prefix('audit')->name('audit.')->group(function () {
        Route::get('/logs', [App\Http\Controllers\HeadOffice\AuditController::class, 'index'])->name('logs');
        Route::get('/activities', [App\Http\Controllers\HeadOffice\AuditController::class, 'activities'])->name('activities');
        Route::get('/login-history', [App\Http\Controllers\HeadOffice\AuditController::class, 'loginHistory'])->name('login-history');
        Route::get('/transactions', [App\Http\Controllers\HeadOffice\AuditController::class, 'transactions'])->name('transactions');
        Route::get('/users/{user}/activity', [App\Http\Controllers\HeadOffice\AuditController::class, 'userActivity'])->name('user.activity');
        Route::get('/export', [App\Http\Controllers\HeadOffice\AuditController::class, 'export'])->name('export');
    });

    // Transactions
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [App\Http\Controllers\HeadOffice\TransactionController::class, 'index'])->name('index');
        Route::get('/deposits', [App\Http\Controllers\HeadOffice\TransactionController::class, 'deposits'])->name('deposits');
        Route::get('/withdrawals', [App\Http\Controllers\HeadOffice\TransactionController::class, 'withdrawals'])->name('withdrawals');
        Route::get('/{transaction}', [App\Http\Controllers\HeadOffice\TransactionController::class, 'show'])->name('show');
        Route::post('/{transaction}/verify', [App\Http\Controllers\HeadOffice\TransactionController::class, 'verify'])->name('verify');
        Route::post('/{transaction}/reverse', [App\Http\Controllers\HeadOffice\TransactionController::class, 'reverse'])->name('reverse');
        Route::get('/export/{type}', [App\Http\Controllers\HeadOffice\TransactionController::class, 'export'])->name('export');
    });

    // Meetings
    Route::prefix('meetings')->name('meetings.')->group(function () {
        Route::get('/', [App\Http\Controllers\HeadOffice\MeetingController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\HeadOffice\MeetingController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\HeadOffice\MeetingController::class, 'store'])->name('store');
        Route::get('/{meeting}/edit', [App\Http\Controllers\HeadOffice\MeetingController::class, 'edit'])->name('edit');
        Route::put('/{meeting}', [App\Http\Controllers\HeadOffice\MeetingController::class, 'update'])->name('update');
        Route::get('/{meeting}', [App\Http\Controllers\HeadOffice\MeetingController::class, 'show'])->name('show');
        Route::delete('/{meeting}', [App\Http\Controllers\HeadOffice\MeetingController::class, 'destroy'])->name('destroy');
        Route::get('/{meeting}/attendance', [App\Http\Controllers\HeadOffice\MeetingController::class, 'attendance'])->name('attendance');
        Route::post('/{meeting}/attendance', [App\Http\Controllers\HeadOffice\MeetingController::class, 'storeAttendance'])->name('attendance.store');
        Route::get('/{meeting}/minutes', [App\Http\Controllers\HeadOffice\MeetingController::class, 'minutes'])->name('minutes');
        Route::post('/{meeting}/minutes', [App\Http\Controllers\HeadOffice\MeetingController::class, 'storeMinutes'])->name('minutes.store');
        Route::get('/export', [App\Http\Controllers\HeadOffice\MeetingController::class, 'export'])->name('export');
    });

    // Expenses
    Route::prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'store'])->name('store');
        Route::get('/{expense}/edit', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'edit'])->name('edit');
        Route::put('/{expense}', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'update'])->name('update');
        Route::get('/{expense}', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'show'])->name('show');
        Route::delete('/{expense}', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'destroy'])->name('destroy');
        Route::post('/{expense}/approve', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'approve'])->name('approve');
        Route::post('/{expense}/reject', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'reject'])->name('reject');
        Route::post('/{expense}/mark-paid', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'markPaid'])->name('mark.paid');
        Route::get('/categories', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'categories'])->name('categories');
        Route::get('/export', [App\Http\Controllers\HeadOffice\ExpenseController::class, 'export'])->name('export');
    });

    // API Endpoints for Dashboard
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/branch-stats/{branch}', [App\Http\Controllers\HeadOffice\ApiController::class, 'branchStats'])->name('branch-stats');
        Route::get('/monthly-comparison', [App\Http\Controllers\HeadOffice\ApiController::class, 'monthlyComparison'])->name('monthly-comparison');
        Route::get('/loan-portfolio', [App\Http\Controllers\HeadOffice\ApiController::class, 'loanPortfolio'])->name('loan-portfolio');
        Route::get('/member-growth', [App\Http\Controllers\HeadOffice\ApiController::class, 'memberGrowth'])->name('member-growth');
        Route::get('/performance-metrics', [App\Http\Controllers\HeadOffice\ApiController::class, 'performanceMetrics'])->name('performance-metrics');
    });

    // File Downloads
    Route::prefix('download')->name('download.')->group(function () {
        Route::get('/report/{type}/{id}', [App\Http\Controllers\HeadOffice\DownloadController::class, 'report'])->name('report');
        Route::get('/statement/{type}/{id}', [App\Http\Controllers\HeadOffice\DownloadController::class, 'statement'])->name('statement');
        Route::get('/receipt/{id}', [App\Http\Controllers\HeadOffice\DownloadController::class, 'receipt'])->name('receipt');
        Route::get('/minutes/{id}', [App\Http\Controllers\HeadOffice\DownloadController::class, 'minutes'])->name('minutes');
    });
});

    // ========== BRANCH MANAGER ROUTES ==========
    Route::middleware(['role:branch_manager'])->prefix('branch-manager')->name('branch-manager.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Branch\DashboardController::class, 'index'])->name('dashboard');

        // Members
        Route::prefix('members')->name('members.')->group(function () {
            Route::get('/', [App\Http\Controllers\Branch\MemberController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Branch\MemberController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Branch\MemberController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [App\Http\Controllers\Branch\MemberController::class, 'edit'])->name('edit');
            Route::put('/{user}', [App\Http\Controllers\Branch\MemberController::class, 'update'])->name('update');
            Route::get('/{user}', [App\Http\Controllers\Branch\MemberController::class, 'show'])->name('show');
            Route::post('/{user}/activate', [App\Http\Controllers\Branch\MemberController::class, 'activate'])->name('activate');
            Route::post('/{user}/deactivate', [App\Http\Controllers\Branch\MemberController::class, 'deactivate'])->name('deactivate');
            Route::get('/{user}/savings', [App\Http\Controllers\Branch\MemberController::class, 'savings'])->name('savings');
            Route::get('/{user}/loans', [App\Http\Controllers\Branch\MemberController::class, 'loans'])->name('loans');
            Route::get('/{user}/transactions', [App\Http\Controllers\Branch\MemberController::class, 'transactions'])->name('transactions');
        });

        // Transactions
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Branch\TransactionController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Branch\TransactionController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Branch\TransactionController::class, 'store'])->name('store');
            Route::get('/deposit/create', [App\Http\Controllers\Branch\TransactionController::class, 'createDeposit'])->name('deposit.create');
            Route::post('/deposit', [App\Http\Controllers\Branch\TransactionController::class, 'storeDeposit'])->name('deposit.store');
            Route::get('/withdrawal/create', [App\Http\Controllers\Branch\TransactionController::class, 'createWithdrawal'])->name('withdrawal.create');
            Route::post('/withdrawal', [App\Http\Controllers\Branch\TransactionController::class, 'storeWithdrawal'])->name('withdrawal.store');
            Route::get('/{transaction}', [App\Http\Controllers\Branch\TransactionController::class, 'show'])->name('show');
            Route::post('/{transaction}/verify', [App\Http\Controllers\Branch\TransactionController::class, 'verify'])->name('verify');
            Route::post('/{transaction}/reverse', [App\Http\Controllers\Branch\TransactionController::class, 'reverse'])->name('reverse');
        });

        // Loans
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/', [App\Http\Controllers\Branch\LoanController::class, 'index'])->name('index');
            Route::get('/pending', [App\Http\Controllers\Branch\LoanController::class, 'pending'])->name('pending');
            Route::get('/create', [App\Http\Controllers\Branch\LoanController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Branch\LoanController::class, 'store'])->name('store');
            Route::get('/{loan}/edit', [App\Http\Controllers\Branch\LoanController::class, 'edit'])->name('edit');
            Route::put('/{loan}', [App\Http\Controllers\Branch\LoanController::class, 'update'])->name('update');
            Route::get('/{loan}', [App\Http\Controllers\Branch\LoanController::class, 'show'])->name('show');
            Route::post('/{loan}/approve', [App\Http\Controllers\Branch\LoanController::class, 'approve'])->name('approve');
            Route::post('/{loan}/reject', [App\Http\Controllers\Branch\LoanController::class, 'reject'])->name('reject');
            Route::post('/{loan}/disburse', [App\Http\Controllers\Branch\LoanController::class, 'disburse'])->name('disburse');
            Route::get('/{loan}/repayments', [App\Http\Controllers\Branch\LoanController::class, 'repayments'])->name('repayments');
            Route::get('/{loan}/guarantors', [App\Http\Controllers\Branch\LoanController::class, 'guarantors'])->name('guarantors');
        });

        // Meetings
        Route::prefix('meetings')->name('meetings.')->group(function () {
            Route::get('/', [App\Http\Controllers\Branch\MeetingController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Branch\MeetingController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Branch\MeetingController::class, 'store'])->name('store');
            Route::get('/{meeting}/edit', [App\Http\Controllers\Branch\MeetingController::class, 'edit'])->name('edit');
            Route::put('/{meeting}', [App\Http\Controllers\Branch\MeetingController::class, 'update'])->name('update');
            Route::get('/{meeting}', [App\Http\Controllers\Branch\MeetingController::class, 'show'])->name('show');
            Route::get('/{meeting}/attendance', [App\Http\Controllers\Branch\MeetingController::class, 'attendance'])->name('attendance');
            Route::post('/{meeting}/attendance', [App\Http\Controllers\Branch\MeetingController::class, 'storeAttendance'])->name('attendance.store');
            Route::get('/{meeting}/minutes', [App\Http\Controllers\Branch\MeetingController::class, 'minutes'])->name('minutes');
            Route::post('/{meeting}/minutes', [App\Http\Controllers\Branch\MeetingController::class, 'storeMinutes'])->name('minutes.store');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/daily', [App\Http\Controllers\Branch\ReportController::class, 'daily'])->name('daily');
            Route::get('/monthly', [App\Http\Controllers\Branch\ReportController::class, 'monthly'])->name('monthly');
            Route::get('/membership', [App\Http\Controllers\Branch\ReportController::class, 'membership'])->name('membership');
            Route::get('/savings', [App\Http\Controllers\Branch\ReportController::class, 'savings'])->name('savings');
            Route::get('/loans', [App\Http\Controllers\Branch\ReportController::class, 'loans'])->name('loans');
            Route::get('/transactions', [App\Http\Controllers\Branch\ReportController::class, 'transactions'])->name('transactions');
            Route::get('/attendance', [App\Http\Controllers\Branch\ReportController::class, 'attendance'])->name('attendance');
            Route::get('/export/{type}', [App\Http\Controllers\Branch\ReportController::class, 'export'])->name('export');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/branch', [App\Http\Controllers\Branch\SettingController::class, 'branch'])->name('branch');
            Route::get('/staff', [App\Http\Controllers\Branch\SettingController::class, 'staff'])->name('staff');
            Route::get('/fees', [App\Http\Controllers\Branch\SettingController::class, 'fees'])->name('fees');
            Route::post('/branch/update', [App\Http\Controllers\Branch\SettingController::class, 'updateBranch'])->name('update-branch');
        });
    });

    // ========== BRANCH SECRETARY ROUTES ==========
    Route::middleware(['role:branch_secretary'])->prefix('secretary')->name('secretary.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Secretary\DashboardController::class, 'index'])->name('dashboard');

        // Members
        Route::prefix('members')->name('members.')->group(function () {
            Route::get('/', [App\Http\Controllers\Secretary\MemberController::class, 'index'])->name('index');
            Route::get('/register', [App\Http\Controllers\Secretary\MemberController::class, 'register'])->name('register');
            Route::post('/register', [App\Http\Controllers\Secretary\MemberController::class, 'store'])->name('store');
            Route::get('/{user}', [App\Http\Controllers\Secretary\MemberController::class, 'show'])->name('show');
            Route::post('/{user}/approve', [App\Http\Controllers\Secretary\MemberController::class, 'approve'])->name('approve');
            Route::post('/{user}/reject', [App\Http\Controllers\Secretary\MemberController::class, 'reject'])->name('reject');
        });

        // Meetings
        Route::prefix('meetings')->name('meetings.')->group(function () {
            Route::get('/', [App\Http\Controllers\Secretary\MeetingController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Secretary\MeetingController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Secretary\MeetingController::class, 'store'])->name('store');
            Route::get('/{meeting}/edit', [App\Http\Controllers\Secretary\MeetingController::class, 'edit'])->name('edit');
            Route::put('/{meeting}', [App\Http\Controllers\Secretary\MeetingController::class, 'update'])->name('update');
            Route::get('/{meeting}', [App\Http\Controllers\Secretary\MeetingController::class, 'show'])->name('show');
            Route::get('/manage', [App\Http\Controllers\Secretary\MeetingController::class, 'manage'])->name('manage');
            Route::get('/{meeting}/attendance', [App\Http\Controllers\Secretary\MeetingController::class, 'attendance'])->name('attendance');
            Route::post('/{meeting}/attendance', [App\Http\Controllers\Secretary\MeetingController::class, 'storeAttendance'])->name('attendance.store');
            Route::get('/minutes', [App\Http\Controllers\Secretary\MeetingController::class, 'minutes'])->name('minutes');
            Route::get('/{meeting}/minutes', [App\Http\Controllers\Secretary\MeetingController::class, 'getMinutes'])->name('minutes.get');
            Route::post('/{meeting}/minutes', [App\Http\Controllers\Secretary\MeetingController::class, 'storeMinutes'])->name('minutes.store');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/attendance', [App\Http\Controllers\Secretary\ReportController::class, 'attendance'])->name('attendance');
            Route::get('/membership', [App\Http\Controllers\Secretary\ReportController::class, 'membership'])->name('membership');
            Route::get('/meetings', [App\Http\Controllers\Secretary\ReportController::class, 'meetings'])->name('meetings');
            Route::get('/export/{type}', [App\Http\Controllers\Secretary\ReportController::class, 'export'])->name('export');
        });

        // Announcements
        Route::prefix('announcements')->name('announcements.')->group(function () {
            Route::get('/', [App\Http\Controllers\Secretary\AnnouncementController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Secretary\AnnouncementController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Secretary\AnnouncementController::class, 'store'])->name('store');
            Route::get('/{announcement}/edit', [App\Http\Controllers\Secretary\AnnouncementController::class, 'edit'])->name('edit');
            Route::put('/{announcement}', [App\Http\Controllers\Secretary\AnnouncementController::class, 'update'])->name('update');
            Route::delete('/{announcement}', [App\Http\Controllers\Secretary\AnnouncementController::class, 'destroy'])->name('destroy');
            Route::post('/{announcement}/publish', [App\Http\Controllers\Secretary\AnnouncementController::class, 'publish'])->name('publish');
            Route::post('/{announcement}/unpublish', [App\Http\Controllers\Secretary\AnnouncementController::class, 'unpublish'])->name('unpublish');
        });
    });

    // ========== BRANCH TREASURER ROUTES ==========
    Route::middleware(['role:branch_treasurer'])->prefix('branch-treasurer')->name('branch-treasurer.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Treasurer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/activity', [App\Http\Controllers\Treasurer\DashboardController::class, 'getActivity'])->name('dashboard.activity');

        // Branch Operations
        Route::prefix('branch')->name('branch.')->group(function () {
            Route::get('/', [App\Http\Controllers\Treasurer\BranchController::class, 'index'])->name('index');
            Route::post('/process-transaction', [App\Http\Controllers\Treasurer\BranchController::class, 'processTransaction'])->name('process.transaction');
            Route::get('/member-lookup', [App\Http\Controllers\Treasurer\BranchController::class, 'memberLookup'])->name('member.lookup');
            Route::get('/receipt/{reference}', [App\Http\Controllers\Treasurer\BranchController::class, 'printReceipt'])->name('print.receipt');
            Route::get('/quick-deposit', [App\Http\Controllers\Treasurer\BranchController::class, 'quickDeposit'])->name('quick.deposit');
            Route::get('/quick-withdrawal', [App\Http\Controllers\Treasurer\BranchController::class, 'quickWithdrawal'])->name('quick.withdrawal');
            Route::post('/drawer/open', [App\Http\Controllers\Treasurer\BranchController::class, 'openDrawer'])->name('drawer.open');
            Route::post('/drawer/close', [App\Http\Controllers\Treasurer\BranchController::class, 'closeDrawer'])->name('drawer.close');
            Route::get('/search-members', [App\Http\Controllers\Treasurer\BranchController::class, 'searchMembers'])->name('search.members');
            Route::get('/member/{id}', [App\Http\Controllers\Treasurer\BranchController::class, 'getMemberDetails'])->name('member.details');
        });

        // Transactions
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [App\Http\Controllers\Treasurer\TransactionController::class, 'index'])->name('index');
            Route::get('/deposits', [App\Http\Controllers\Treasurer\TransactionController::class, 'deposits'])->name('deposits');
            Route::get('/withdrawals', [App\Http\Controllers\Treasurer\TransactionController::class, 'withdrawals'])->name('withdrawals');
            Route::get('/record', [App\Http\Controllers\Treasurer\TransactionController::class, 'record'])->name('record');
            Route::post('/record', [App\Http\Controllers\Treasurer\TransactionController::class, 'store'])->name('store');
            Route::get('/verify', [App\Http\Controllers\Treasurer\TransactionController::class, 'verify'])->name('verify');
            Route::post('/verify/{transaction}', [App\Http\Controllers\Treasurer\TransactionController::class, 'verifyAction'])->name('verify.action');
            Route::get('/reverse', [App\Http\Controllers\Treasurer\TransactionController::class, 'reverse'])->name('reverse');
            Route::post('/reverse/{transaction}', [App\Http\Controllers\Treasurer\TransactionController::class, 'reverseAction'])->name('reverse.action');
            Route::get('/history', [App\Http\Controllers\Treasurer\TransactionController::class, 'history'])->name('history');
        });

        // Collections
        Route::prefix('collections')->name('collections.')->group(function () {
            Route::get('/daily', [App\Http\Controllers\Treasurer\CollectionController::class, 'daily'])->name('daily');
            Route::get('/reconcile', [App\Http\Controllers\Treasurer\CollectionController::class, 'reconcile'])->name('reconcile');
            Route::post('/reconcile', [App\Http\Controllers\Treasurer\CollectionController::class, 'storeReconcile'])->name('reconcile.store');
            Route::get('/zones', [App\Http\Controllers\Treasurer\CollectionController::class, 'zones'])->name('zones');
            Route::get('/collectors', [App\Http\Controllers\Treasurer\CollectionController::class, 'collectors'])->name('collectors');
        });

        // Cash Management
        Route::prefix('cash-management')->name('cash-management.')->group(function () {
            Route::get('/float', [App\Http\Controllers\Treasurer\CashManagementController::class, 'float'])->name('float');
            Route::post('/float', [App\Http\Controllers\Treasurer\CashManagementController::class, 'updateFloat'])->name('float.update');
            Route::get('/report', [App\Http\Controllers\Treasurer\CashManagementController::class, 'report'])->name('report');
            Route::get('/vault', [App\Http\Controllers\Treasurer\CashManagementController::class, 'vault'])->name('vault');
            Route::post('/vault', [App\Http\Controllers\Treasurer\CashManagementController::class, 'updateVault'])->name('vault.update');
            Route::get('/daily-cash', [App\Http\Controllers\Treasurer\CashManagementController::class, 'dailyCash'])->name('daily-cash');
        });

        // Expenses
        Route::prefix('expenses')->name('expenses.')->group(function () {
            Route::get('/', [App\Http\Controllers\Treasurer\ExpenseController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Treasurer\ExpenseController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Treasurer\ExpenseController::class, 'store'])->name('store');
            Route::get('/{expense}', [App\Http\Controllers\Treasurer\ExpenseController::class, 'show'])->name('show');
            Route::put('/{expense}', [App\Http\Controllers\Treasurer\ExpenseController::class, 'update'])->name('update');
            Route::delete('/{expense}', [App\Http\Controllers\Treasurer\ExpenseController::class, 'destroy'])->name('destroy');
            Route::post('/{expense}/approve', [App\Http\Controllers\Treasurer\ExpenseController::class, 'approve'])->name('approve');
            Route::post('/{expense}/reject', [App\Http\Controllers\Treasurer\ExpenseController::class, 'reject'])->name('reject');
            Route::post('/{expense}/mark-paid', [App\Http\Controllers\Treasurer\ExpenseController::class, 'markPaid'])->name('mark.paid');

            // Categories
            Route::prefix('categories')->name('categories.')->group(function () {
                Route::get('/', [App\Http\Controllers\Treasurer\ExpenseCategoryController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Treasurer\ExpenseCategoryController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Treasurer\ExpenseCategoryController::class, 'store'])->name('store');
                Route::get('/{category}/edit', [App\Http\Controllers\Treasurer\ExpenseCategoryController::class, 'edit'])->name('edit');
                Route::put('/{category}', [App\Http\Controllers\Treasurer\ExpenseCategoryController::class, 'update'])->name('update');
                Route::delete('/{category}', [App\Http\Controllers\Treasurer\ExpenseCategoryController::class, 'destroy'])->name('destroy');
            });

            // Budgets
            Route::prefix('budgets')->name('budgets.')->group(function () {
                Route::get('/', [App\Http\Controllers\Treasurer\BudgetController::class, 'index'])->name('index');
                Route::get('/create', [App\Http\Controllers\Treasurer\BudgetController::class, 'create'])->name('create');
                Route::post('/', [App\Http\Controllers\Treasurer\BudgetController::class, 'store'])->name('store');
                Route::get('/{budget}/edit', [App\Http\Controllers\Treasurer\BudgetController::class, 'edit'])->name('edit');
                Route::put('/{budget}', [App\Http\Controllers\Treasurer\BudgetController::class, 'update'])->name('update');
                Route::delete('/{budget}', [App\Http\Controllers\Treasurer\BudgetController::class, 'destroy'])->name('destroy');
                Route::get('/monitor', [App\Http\Controllers\Treasurer\BudgetController::class, 'monitor'])->name('monitor');
                Route::get('/report/{budget}', [App\Http\Controllers\Treasurer\BudgetController::class, 'report'])->name('report');
            });
        });

        // Transaction Categories
        Route::resource('transaction-categories', App\Http\Controllers\Treasurer\TransactionCategoryController::class)->except(['show']);

        // Repayments
        Route::prefix('repayments')->name('repayments.')->group(function () {
            Route::get('/', [App\Http\Controllers\Treasurer\RepaymentController::class, 'index'])->name('index');
            Route::get('/due', [App\Http\Controllers\Treasurer\RepaymentController::class, 'due'])->name('due');
            Route::get('/overdue', [App\Http\Controllers\Treasurer\RepaymentController::class, 'overdue'])->name('overdue');
            Route::get('/record/{loan}', [App\Http\Controllers\Treasurer\RepaymentController::class, 'create'])->name('record');
            Route::post('/record/{loan}', [App\Http\Controllers\Treasurer\RepaymentController::class, 'store'])->name('store');
            Route::get('/history', [App\Http\Controllers\Treasurer\RepaymentController::class, 'history'])->name('history');
            Route::post('/{repayment}/mark-paid', [App\Http\Controllers\Treasurer\RepaymentController::class, 'markPaid'])->name('mark.paid');
        });

        // Member Services
        Route::prefix('member-services')->name('member-services.')->group(function () {
            Route::get('/', [App\Http\Controllers\Treasurer\MemberServiceController::class, 'index'])->name('index');
            Route::get('/savings', [App\Http\Controllers\Treasurer\MemberServiceController::class, 'savings'])->name('savings');
            Route::get('/loans', [App\Http\Controllers\Treasurer\MemberServiceController::class, 'loans'])->name('loans');
            Route::get('/statements', [App\Http\Controllers\Treasurer\MemberServiceController::class, 'statements'])->name('statements');
            Route::get('/search', [App\Http\Controllers\Treasurer\MemberServiceController::class, 'search'])->name('search');
            Route::get('/{user}/statement', [App\Http\Controllers\Treasurer\MemberServiceController::class, 'statement'])->name('statement');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/daily-cash', [App\Http\Controllers\Treasurer\ReportController::class, 'dailyCash'])->name('daily-cash');
            Route::get('/transaction-summary', [App\Http\Controllers\Treasurer\ReportController::class, 'transactionSummary'])->name('transaction-summary');
            Route::get('/collection-summary', [App\Http\Controllers\Treasurer\ReportController::class, 'collectionSummary'])->name('collection-summary');
            Route::get('/expense-summary', [App\Http\Controllers\Treasurer\ReportController::class, 'expense-summary'])->name('expense-summary');
            Route::get('/repayment-summary', [App\Http\Controllers\Treasurer\ReportController::class, 'repayment-summary'])->name('repayment-summary');
            Route::get('/par-report', [App\Http\Controllers\Treasurer\ReportController::class, 'par-report'])->name('par-report');
            Route::get('/export/{type}', [App\Http\Controllers\Treasurer\ReportController::class, 'export'])->name('export');
        });

        // Audit
        Route::prefix('audit')->name('audit.')->group(function () {
            Route::get('/transactions', [App\Http\Controllers\Treasurer\AuditController::class, 'transactions'])->name('transactions');
            Route::get('/cash', [App\Http\Controllers\Treasurer\AuditController::class, 'cash'])->name('cash');
            Route::get('/vault', [App\Http\Controllers\Treasurer\AuditController::class, 'vault'])->name('vault');
            Route::get('/trail', [App\Http\Controllers\Treasurer\AuditController::class, 'trail'])->name('trail');
            Route::get('/exceptions', [App\Http\Controllers\Treasurer\AuditController::class, 'exceptions'])->name('exceptions');
            Route::get('/reports', [App\Http\Controllers\Treasurer\AuditController::class, 'reports'])->name('reports');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/limits', [App\Http\Controllers\Treasurer\SettingController::class, 'limits'])->name('limits');
            Route::get('/approvals', [App\Http\Controllers\Treasurer\SettingController::class, 'approvals'])->name('approvals');
            Route::get('/receipts', [App\Http\Controllers\Treasurer\SettingController::class, 'receipts'])->name('receipts');
            Route::post('/limits/update', [App\Http\Controllers\Treasurer\SettingController::class, 'updateLimits'])->name('update-limits');
            Route::post('/approvals/update', [App\Http\Controllers\Treasurer\SettingController::class, 'updateApprovals'])->name('update-approvals');
        });
    });

    // ========== MOBILE TREASURER ROUTES ==========
    Route::middleware(['role:mobile_treasurer'])->prefix('mobile-treasurer')->name('mobile-treasurer.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Mobile\DashboardController::class, 'index'])->name('dashboard');

        // Collections
        Route::prefix('collections')->name('collections.')->group(function () {
            Route::get('/today', [App\Http\Controllers\Mobile\CollectionController::class, 'today'])->name('today');
            Route::get('/record', [App\Http\Controllers\Mobile\CollectionController::class, 'record'])->name('record');
            Route::post('/record', [App\Http\Controllers\Mobile\CollectionController::class, 'store'])->name('store');
            Route::get('/history', [App\Http\Controllers\Mobile\CollectionController::class, 'history'])->name('history');
            Route::get('/settle', [App\Http\Controllers\Mobile\CollectionController::class, 'settle'])->name('settle');
            Route::post('/settle', [App\Http\Controllers\Mobile\CollectionController::class, 'storeSettle'])->name('settle.store');
            Route::get('/zone/{zone}', [App\Http\Controllers\Mobile\CollectionController::class, 'zone'])->name('zone');
        });

        // Members
        Route::prefix('members')->name('members.')->group(function () {
            Route::get('/list', [App\Http\Controllers\Mobile\MemberController::class, 'list'])->name('list');
            Route::get('/quick-search', [App\Http\Controllers\Mobile\MemberController::class, 'quickSearch'])->name('quick-search');
            Route::get('/{user}', [App\Http\Controllers\Mobile\MemberController::class, 'show'])->name('show');
            Route::get('/{user}/savings', [App\Http\Controllers\Mobile\MemberController::class, 'savings'])->name('savings');
            Route::get('/{user}/loans', [App\Http\Controllers\Mobile\MemberController::class, 'loans'])->name('loans');
            Route::get('/search', [App\Http\Controllers\Mobile\MemberController::class, 'search'])->name('search');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/daily-collections', [App\Http\Controllers\Mobile\ReportController::class, 'daily-collections'])->name('daily-collections');
            Route::get('/zone-performance', [App\Http\Controllers\Mobile\ReportController::class, 'zone-performance'])->name('zone-performance');
            Route::get('/member-contributions', [App\Http\Controllers\Mobile\ReportController::class, 'memberContributions'])->name('member-contributions');
            Route::get('/export/{type}', [App\Http\Controllers\Mobile\ReportController::class, 'export'])->name('export');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/profile', [App\Http\Controllers\Mobile\SettingController::class, 'profile'])->name('profile');
            Route::get('/zones', [App\Http\Controllers\Mobile\SettingController::class, 'zones'])->name('zones');
            Route::get('/device', [App\Http\Controllers\Mobile\SettingController::class, 'device'])->name('device');
            Route::post('/profile/update', [App\Http\Controllers\Mobile\SettingController::class, 'updateProfile'])->name('update-profile');
        });

        // Sync
        Route::prefix('sync')->name('sync.')->group(function () {
            Route::get('/data', [App\Http\Controllers\Mobile\SyncController::class, 'data'])->name('data');
            Route::post('/upload', [App\Http\Controllers\Mobile\SyncController::class, 'upload'])->name('upload');
            Route::get('/status', [App\Http\Controllers\Mobile\SyncController::class, 'status'])->name('status');
        });
    });

    // ========== MEMBER ROUTES ==========
    Route::middleware(['role:member', 'approved:member'])->prefix('member')->name('member.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Member\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [App\Http\Controllers\Member\DashboardController::class, 'getStats'])->name('dashboard.stats');
        Route::get('/dashboard/recent-transactions', [App\Http\Controllers\Member\DashboardController::class, 'getRecentTransactions'])->name('dashboard.recent-transactions');
        Route::get('/dashboard/upcoming-payments', [App\Http\Controllers\Member\DashboardController::class, 'getUpcomingPayments'])->name('dashboard.upcoming-payments');
        Route::get('/dashboard/notifications', [App\Http\Controllers\Member\DashboardController::class, 'getNotifications'])->name('dashboard.notifications');

        // Savings
        Route::prefix('savings')->name('savings.')->group(function () {
            Route::get('/', [App\Http\Controllers\Member\SavingsController::class, 'balance'])->name('index');
            Route::get('/balance', [App\Http\Controllers\Member\SavingsController::class, 'balance'])->name('balance');
            Route::get('/transactions', [App\Http\Controllers\Member\SavingsController::class, 'transactions'])->name('transactions');
            Route::get('/deposit-request', [App\Http\Controllers\Member\SavingsController::class, 'depositRequest'])->name('deposit-request');
            Route::post('/deposit-request', [App\Http\Controllers\Member\SavingsController::class, 'storeDeposit'])->name('deposit-request.store');
            Route::get('/withdrawal-request', [App\Http\Controllers\Member\SavingsController::class, 'withdrawalRequest'])->name('withdrawal-request');
            Route::post('/withdrawal-request', [App\Http\Controllers\Member\SavingsController::class, 'storeWithdrawal'])->name('withdrawal-request.store');
            Route::get('/statement', [App\Http\Controllers\Member\SavingsController::class, 'statement'])->name('statement');
            Route::get('/download-statement', [App\Http\Controllers\Member\SavingsController::class, 'downloadStatement'])->name('download-statement');
        });

        // Loans
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/my-loans', [App\Http\Controllers\Member\LoanController::class, 'myLoans'])->name('my-loans');
            Route::get('/apply', [App\Http\Controllers\Member\LoanController::class, 'apply'])->name('apply');
            Route::post('/apply', [App\Http\Controllers\Member\LoanController::class, 'store'])->name('store');
            Route::get('/{loan}', [App\Http\Controllers\Member\LoanController::class, 'show'])->name('show');
            Route::get('/{loan}/repayment-schedule', [App\Http\Controllers\Member\LoanController::class, 'repaymentSchedule'])->name('repayment-schedule');
            Route::get('/{loan}/repayment-history', [App\Http\Controllers\Member\LoanController::class, 'repaymentHistory'])->name('repayment-history');
            Route::get('/{loan}/guarantors', [App\Http\Controllers\Member\LoanController::class, 'guarantors'])->name('guarantors');
            Route::post('/{loan}/add-guarantor', [App\Http\Controllers\Member\LoanController::class, 'addGuarantor'])->name('add-guarantor');
            Route::get('/calculator', [App\Http\Controllers\Member\LoanController::class, 'calculator'])->name('calculator');
            Route::post('/calculate', [App\Http\Controllers\Member\LoanController::class, 'calculate'])->name('calculate');
        });

        // Transactions
        Route::get('/transactions', [App\Http\Controllers\Member\TransactionController::class, 'index'])->name('transactions');
        Route::get('/transactions/{transaction}', [App\Http\Controllers\Member\TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/download-receipt/{transaction}', [App\Http\Controllers\Member\TransactionController::class, 'downloadReceipt'])->name('transactions.download-receipt');

        // Meetings
        Route::prefix('meetings')->name('meetings.')->group(function () {
            Route::get('/upcoming', [App\Http\Controllers\Member\MeetingController::class, 'upcoming'])->name('upcoming');
            Route::get('/attendance', [App\Http\Controllers\Member\MeetingController::class, 'attendance'])->name('attendance');
            Route::get('/minutes', [App\Http\Controllers\Member\MeetingController::class, 'minutes'])->name('minutes');
            Route::get('/{meeting}', [App\Http\Controllers\Member\MeetingController::class, 'show'])->name('show');
            Route::post('/{meeting}/record-attendance', [App\Http\Controllers\Member\MeetingController::class, 'recordAttendance'])->name('record-attendance');
            Route::get('/{meeting}/download-minutes', [App\Http\Controllers\Member\MeetingController::class, 'downloadMinutes'])->name('download-minutes');
        });

        // Profile
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [App\Http\Controllers\Member\ProfileController::class, 'index'])->name('index');
            Route::get('/edit', [App\Http\Controllers\Member\ProfileController::class, 'edit'])->name('edit');
            Route::put('/update', [App\Http\Controllers\Member\ProfileController::class, 'update'])->name('update');
            Route::get('/change-password', [App\Http\Controllers\Member\ProfileController::class, 'changePassword'])->name('change-password');
            Route::post('/change-password', [App\Http\Controllers\Member\ProfileController::class, 'updatePassword'])->name('update-password');
            Route::get('/documents', [App\Http\Controllers\Member\ProfileController::class, 'documents'])->name('documents');
            Route::post('/documents/upload', [App\Http\Controllers\Member\ProfileController::class, 'uploadDocument'])->name('documents.upload');
            Route::delete('/documents/{document}', [App\Http\Controllers\Member\ProfileController::class, 'deleteDocument'])->name('documents.delete');
        });

        // Statements
        Route::prefix('statements')->name('statements.')->group(function () {
            Route::get('/savings', [App\Http\Controllers\Member\StatementController::class, 'savings'])->name('savings');
            Route::get('/loan', [App\Http\Controllers\Member\StatementController::class, 'loan'])->name('loan');
            Route::get('/download/{type}', [App\Http\Controllers\Member\StatementController::class, 'download'])->name('download');
            Route::get('/request/{type}', [App\Http\Controllers\Member\StatementController::class, 'request'])->name('request');
            Route::post('/generate/{type}', [App\Http\Controllers\Member\StatementController::class, 'generate'])->name('generate');
        });

        // Notifications
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [App\Http\Controllers\Member\NotificationController::class, 'index'])->name('index');
            Route::get('/settings', [App\Http\Controllers\Member\NotificationController::class, 'settings'])->name('settings');
            Route::post('/settings', [App\Http\Controllers\Member\NotificationController::class, 'updateSettings'])->name('update-settings');
            Route::post('/mark-all-read', [App\Http\Controllers\Member\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
            Route::get('/{notification}/read', [App\Http\Controllers\Member\NotificationController::class, 'markAsRead'])->name('mark-as-read');
            Route::get('/{notification}', [App\Http\Controllers\Member\NotificationController::class, 'show'])->name('show');
            Route::delete('/{notification}', [App\Http\Controllers\Member\NotificationController::class, 'destroy'])->name('destroy');
        });

        // Shared route for member details
        Route::get('/branch/member-details/{id}', [App\Http\Controllers\Treasurer\BranchController::class, 'getMemberDetails'])->name('branch.member.details');
    });

    // ========== SHARED ROUTES ==========

    // Meetings (shared between branch staff and members)
    Route::middleware(['role:branch_manager,branch_secretary,member'])->prefix('meetings')->name('meetings.')->group(function () {
        Route::get('/', [App\Http\Controllers\MeetingController::class, 'index'])->name('index');
        Route::get('/{meeting}', [App\Http\Controllers\MeetingController::class, 'show'])->name('show');
        Route::get('/{meeting}/attendance', [App\Http\Controllers\MeetingController::class, 'attendance'])->name('attendance');
        Route::get('/{meeting}/minutes', [App\Http\Controllers\MeetingController::class, 'minutes'])->name('minutes');
    });

    // Loans (shared view)
    Route::middleware(['role:branch_manager,member'])->prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [App\Http\Controllers\LoanController::class, 'index'])->name('index');
        Route::get('/{loan}', [App\Http\Controllers\LoanController::class, 'show'])->name('show');
        Route::get('/{loan}/repayments', [App\Http\Controllers\LoanController::class, 'repayments'])->name('repayments');
        Route::get('/{loan}/guarantors', [App\Http\Controllers\LoanController::class, 'guarantors'])->name('guarantors');
    });

    // Savings (shared view)
    Route::middleware(['role:member,branch_manager'])->prefix('savings')->name('savings.')->group(function () {
        Route::get('/', [App\Http\Controllers\SavingsController::class, 'index'])->name('index');
        Route::get('/transactions', [App\Http\Controllers\SavingsController::class, 'transactions'])->name('transactions');
        Route::get('/statement', [App\Http\Controllers\SavingsController::class, 'statement'])->name('statement');
    });

    // Expenses (shared view)
    Route::middleware(['role:branch_manager,branch_treasurer'])->prefix('expenses')->name('expenses.')->group(function () {
        Route::get('/', [App\Http\Controllers\ExpenseController::class, 'index'])->name('index');
        Route::get('/{expense}', [App\Http\Controllers\ExpenseController::class, 'show'])->name('show');
        Route::get('/categories', [App\Http\Controllers\ExpenseController::class, 'categories'])->name('categories');
    });

    // Reports (shared)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [App\Http\Controllers\ReportController::class, 'financial'])->name('financial');
        Route::get('/membership', [App\Http\Controllers\ReportController::class, 'membership'])->name('membership');
        Route::get('/transaction', [App\Http\Controllers\ReportController::class, 'transaction'])->name('transaction');
        Route::get('/loan-performance', [App\Http\Controllers\ReportController::class, 'loanPerformance'])->name('loan-performance');
        Route::get('/cash-flow', [App\Http\Controllers\ReportController::class, 'cashFlow'])->name('cash-flow');
        Route::get('/export/{type}', [App\Http\Controllers\ReportController::class, 'export'])->name('export');
    });

    // User Profile (shared by all roles)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [App\Http\Controllers\UserProfileController::class, 'index'])->name('index');
        Route::put('/', [App\Http\Controllers\UserProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [App\Http\Controllers\UserProfileController::class, 'changePassword'])->name('change-password');
        Route::put('/update-password', [App\Http\Controllers\UserProfileController::class, 'updatePassword'])->name('update-password');
        Route::get('/activity', [App\Http\Controllers\UserProfileController::class, 'activity'])->name('activity');
    });

    // Settings (shared by all roles)
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/general', [App\Http\Controllers\SettingController::class, 'general'])->name('general');
        Route::get('/notifications', [App\Http\Controllers\SettingController::class, 'notifications'])->name('notifications');
        Route::get('/security', [App\Http\Controllers\SettingController::class, 'security'])->name('security');
        Route::post('/general/update', [App\Http\Controllers\SettingController::class, 'updateGeneral'])->name('update-general');
        Route::post('/notifications/update', [App\Http\Controllers\SettingController::class, 'updateNotifications'])->name('update-notifications');
        Route::post('/security/update', [App\Http\Controllers\SettingController::class, 'updateSecurity'])->name('update-security');
    });

    // File Downloads
    Route::get('/download/receipt/{transaction}', [App\Http\Controllers\DownloadController::class, 'receipt'])->name('download.receipt');
    Route::get('/download/statement/{type}/{id}', [App\Http\Controllers\DownloadController::class, 'statement'])->name('download.statement');
    Route::get('/download/minutes/{meeting}', [App\Http\Controllers\DownloadController::class, 'minutes'])->name('download.minutes');
});

// ========== API ROUTES (for AJAX calls) ==========
Route::prefix('api')->middleware(['auth', 'verified'])->group(function () {
    // Member search
    Route::get('/members/search', [App\Http\Controllers\Api\MemberController::class, 'search'])->name('api.members.search');

    // Loan calculations
    Route::post('/loans/calculate', [App\Http\Controllers\Api\LoanController::class, 'calculate'])->name('api.loans.calculate');

    // Transaction verification
    Route::post('/transactions/verify', [App\Http\Controllers\Api\TransactionController::class, 'verify'])->name('api.transactions.verify');

    // Dashboard stats
    Route::get('/dashboard/stats', [App\Http\Controllers\Api\DashboardController::class, 'stats'])->name('api.dashboard.stats');

    // Notifications
    Route::get('/notifications', [App\Http\Controllers\Api\NotificationController::class, 'index'])->name('api.notifications');
    Route::post('/notifications/mark-read', [App\Http\Controllers\Api\NotificationController::class, 'markAsRead'])->name('api.notifications.mark-read');
    Route::get('/notifications/unread-count', [App\Http\Controllers\Api\NotificationController::class, 'unreadCount'])->name('api.notifications.unread-count');

    // Reports data
    Route::get('/reports/data', [App\Http\Controllers\Api\ReportController::class, 'data'])->name('api.reports.data');

    // Branch data
    Route::get('/branches/list', [App\Http\Controllers\Api\BranchController::class, 'list'])->name('api.branches.list');

    // User data
    Route::get('/users/profile', [App\Http\Controllers\Api\UserController::class, 'profile'])->name('api.users.profile');

    // Cash drawer
    Route::get('/cash-drawer/status', [App\Http\Controllers\Api\CashDrawerController::class, 'status'])->name('api.cash-drawer.status');
    Route::post('/cash-drawer/update', [App\Http\Controllers\Api\CashDrawerController::class, 'update'])->name('api.cash-drawer.update');
});

// ========== ERROR ROUTES ==========
Route::fallback(function () {
    return view('errors.404');
});


Route::get('/test-log', function() {
    $log = \App\Models\ActivityLog::create([
        'user_id' => 1,
        'type' => 'test',
        'action' => 'Test Action',
        'description' => 'Testing if logging works',
        'data' => ['test' => 'data'],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Test',
        'loggable_id' => 1,
        'loggable_type' => \App\Models\User::class
    ]);

    return "Log created: " . $log->id;
});
