<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanApplicationController;
use App\Http\Controllers\LoanProductController;
use App\Http\Controllers\LoanRepaymentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\MeetingController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/memberreg', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/memberreg', [RegisterController::class, 'register'])->name('register.submit');

// Password Reset Routes
Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [LoginController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [LoginController::class, 'resetPassword'])->name('password.update');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
    
    // Contribution Routes
    Route::get('/contribution', [ContributionController::class, 'create'])->name('contribution');
    Route::post('/contribution', [ContributionController::class, 'store'])->name('contribution.submit');
    
    // Enhanced Loan Routes
    Route::get('/loans', [LoanController::class, 'index'])->name('loans');
    
    // Loan Applications
    Route::get('/loan-applications', [LoanApplicationController::class, 'index'])->name('loan.applications');
    Route::get('/loan-applications/create', [LoanApplicationController::class, 'create'])->name('loan.applications.create');
    Route::post('/loan-applications', [LoanApplicationController::class, 'store'])->name('loan.applications.store');
    Route::get('/loan-applications/{id}', [LoanApplicationController::class, 'show'])->name('loan.applications.show');
    
    // Active Loans
    Route::get('/active-loans', [LoanController::class, 'activeLoans'])->name('active.loans');
    Route::get('/active-loans/{id}', [LoanController::class, 'showLoan'])->name('active.loans.show');
    
    // Loan Products
    Route::get('/loan-products', [LoanProductController::class, 'index'])->name('loan.products.index');
    Route::get('/loan-products/create', [LoanProductController::class, 'create'])->name('loan.products.create');
    Route::post('/loan-products', [LoanProductController::class, 'store'])->name('loan.products.store');
    
    // Loan Repayments
    Route::get('/loan-repayments', [LoanRepaymentController::class, 'index'])->name('loan.repayments');
    Route::get('/loan-repayments/create', [LoanRepaymentController::class, 'create'])->name('loan.repayments.create');
    Route::post('/loan-repayments', [LoanRepaymentController::class, 'store'])->name('loan.repayments.store');
    Route::get('/loan-statements/{id}', [LoanRepaymentController::class, 'statement'])->name('loan.statements');
    
    // Keep your existing loan routes for compatibility
    Route::post('/loans/apply', [LoanController::class, 'apply'])->name('loans.apply');
    Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
    Route::post('/loans/{loan}/repay', [LoanController::class, 'repay'])->name('loans.repay');
    
    // Transaction Routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
    Route::get('/transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
    
    // Meeting Routes
    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings');
    Route::post('/meetings/{meeting}/attend', [MeetingController::class, 'markAttendance'])->name('meetings.attend');
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');
});
        
// Public Routes
Route::get('/', function () {
    return view('index');
})->name('home');