# Navigate to your Laravel project views directory
cd resources/views

# Create main directories
mkdir -Force admin, branch, treasurer, member, shared, auth, errors, layouts, partials, meetings, loans, savings, expenses, reports, users, settings, mobile, head-office

# Create subdirectories
mkdir -Force admin/dashboard, admin/branches, admin/users, admin/reports, admin/settings, admin/audit
mkdir -Force branch/dashboard, branch/members, branch/transactions, branch/loans, branch/meetings, branch/reports, branch/settings
mkdir -Force treasurer/dashboard, treasurer/transactions, treasurer/collections, treasurer/reports, treasurer/cash-management, treasurer/settings
mkdir -Force member/dashboard, member/savings, member/loans, member/meetings, member/profile, member/statements, member/notifications
mkdir -Force head-office/dashboard, head-office/overview, head-office/branches, head-office/reports, head-office/settings
mkdir -Force mobile/dashboard, mobile/collections, mobile/members, mobile/reports
mkdir -Force partials/sidebars, partials/modals, partials/alerts, partials/forms, partials/cards

# ==================== AUTH VIEWS ====================
New-Item -ItemType File -Path "auth/login.blade.php" -Force
New-Item -ItemType File -Path "auth/register.blade.php" -Force
New-Item -ItemType File -Path "auth/forgot-password.blade.php" -Force
New-Item -ItemType File -Path "auth/reset-password.blade.php" -Force
New-Item -ItemType File -Path "auth/verify-email.blade.php" -Force

# ==================== LAYOUT VIEWS ====================
New-Item -ItemType File -Path "layouts/app.blade.php" -Force
New-Item -ItemType File -Path "layouts/auth.blade.php" -Force
New-Item -ItemType File -Path "layouts/admin.blade.php" -Force
New-Item -ItemType File -Path "layouts/branch.blade.php" -Force
New-Item -ItemType File -Path "layouts/treasurer.blade.php" -Force
New-Item -ItemType File -Path "layouts/member.blade.php" -Force
New-Item -ItemType File -Path "layouts/mobile.blade.php" -Force
New-Item -ItemType File -Path "layouts/head-office.blade.php" -Force

# ==================== PARTIALS ====================
# Header & Footer
New-Item -ItemType File -Path "partials/header.blade.php" -Force
New-Item -ItemType File -Path "partials/footer.blade.php" -Force
New-Item -ItemType File -Path "partials/navbar.blade.php" -Force
New-Item -ItemType File -Path "partials/sidebar.blade.php" -Force



# Common components
New-Item -ItemType File -Path "partials/alerts/success.blade.php" -Force
New-Item -ItemType File -Path "partials/alerts/error.blade.php" -Force
New-Item -ItemType File -Path "partials/alerts/warning.blade.php" -Force
New-Item -ItemType File -Path "partials/alerts/info.blade.php" -Force

# Modals
New-Item -ItemType File -Path "partials/modals/confirmation.blade.php" -Force
New-Item -ItemType File -Path "partials/modals/deposit.blade.php" -Force
New-Item -ItemType File -Path "partials/modals/withdrawal.blade.php" -Force
New-Item -ItemType File -Path "partials/modals/loan-application.blade.php" -Force
New-Item -ItemType File -Path "partials/modals/repayment.blade.php" -Force

# Cards
New-Item -ItemType File -Path "partials/cards/stats.blade.php" -Force
New-Item -ItemType File -Path "partials/cards/member-info.blade.php" -Force
New-Item -ItemType File -Path "partials/cards/transaction-card.blade.php" -Force
New-Item -ItemType File -Path "partials/cards/loan-card.blade.php" -Force

# Forms
New-Item -ItemType File -Path "partials/forms/member-search.blade.php" -Force
New-Item -ItemType File -Path "partials/forms/transaction-form.blade.php" -Force
New-Item -ItemType File -Path "partials/forms/loan-form.blade.php" -Force

# ==================== HEAD OFFICE VIEWS ====================
# Head Office Admin
New-Item -ItemType File -Path "head-office/dashboard/index.blade.php" -Force
New-Item -ItemType File -Path "head-office/overview/index.blade.php" -Force
New-Item -ItemType File -Path "head-office/branches/index.blade.php" -Force
New-Item -ItemType File -Path "head-office/branches/create.blade.php" -Force
New-Item -ItemType File -Path "head-office/branches/edit.blade.php" -Force
New-Item -ItemType File -Path "head-office/branches/show.blade.php" -Force
New-Item -ItemType File -Path "head-office/reports/financial.blade.php" -Force
New-Item -ItemType File -Path "head-office/reports/branch-performance.blade.php" -Force
New-Item -ItemType File -Path "head-office/reports/membership.blade.php" -Force
New-Item -ItemType File -Path "head-office/settings/system.blade.php" -Force
New-Item -ItemType File -Path "head-office/settings/financial.blade.php" -Force

# ==================== ADMIN VIEWS ====================
New-Item -ItemType File -Path "admin/dashboard/index.blade.php" -Force
New-Item -ItemType File -Path "admin/users/index.blade.php" -Force
New-Item -ItemType File -Path "admin/users/create.blade.php" -Force
New-Item -ItemType File -Path "admin/users/edit.blade.php" -Force
New-Item -ItemType File -Path "admin/users/show.blade.php" -Force
New-Item -ItemType File -Path "admin/branches/index.blade.php" -Force
New-Item -ItemType File -Path "admin/branches/show.blade.php" -Force
New-Item -ItemType File -Path "admin/reports/savings.blade.php" -Force
New-Item -ItemType File -Path "admin/reports/loans.blade.php" -Force
New-Item -ItemType File -Path "admin/reports/transactions.blade.php" -Force
New-Item -ItemType File -Path "admin/settings/general.blade.php" -Force
New-Item -ItemType File -Path "admin/audit/logs.blade.php" -Force

# ==================== BRANCH MANAGER VIEWS ====================
New-Item -ItemType File -Path "branch/dashboard/index.blade.php" -Force
New-Item -ItemType File -Path "branch/members/index.blade.php" -Force
New-Item -ItemType File -Path "branch/members/create.blade.php" -Force
New-Item -ItemType File -Path "branch/members/edit.blade.php" -Force
New-Item -ItemType File -Path "branch/members/show.blade.php" -Force
New-Item -ItemType File -Path "branch/transactions/index.blade.php" -Force
New-Item -ItemType File -Path "branch/transactions/create.blade.php" -Force
New-Item -ItemType File -Path "branch/transactions/show.blade.php" -Force
New-Item -ItemType File -Path "branch/loans/index.blade.php" -Force
New-Item -ItemType File -Path "branch/loans/create.blade.php" -Force
New-Item -ItemType File -Path "branch/loans/edit.blade.php" -Force
New-Item -ItemType File -Path "branch/loans/show.blade.php" -Force
New-Item -ItemType File -Path "branch/loans/approve.blade.php" -Force
New-Item -ItemType File -Path "branch/meetings/index.blade.php" -Force
New-Item -ItemType File -Path "branch/meetings/create.blade.php" -Force
New-Item -ItemType File -Path "branch/meetings/edit.blade.php" -Force
New-Item -ItemType File -Path "branch/meetings/show.blade.php" -Force
New-Item -ItemType File -Path "branch/reports/daily.blade.php" -Force
New-Item -ItemType File -Path "branch/reports/monthly.blade.php" -Force
New-Item -ItemType File -Path "branch/settings/branch.blade.php" -Force

# ==================== BRANCH SECRETARY VIEWS ====================
New-Item -ItemType File -Path "branch/dashboard/secretary.blade.php" -Force
New-Item -ItemType File -Path "branch/members/register.blade.php" -Force
New-Item -ItemType File -Path "branch/meetings/manage.blade.php" -Force
New-Item -ItemType File -Path "branch/meetings/minutes.blade.php" -Force
New-Item -ItemType File -Path "branch/reports/attendance.blade.php" -Force
New-Item -ItemType File -Path "branch/reports/membership.blade.php" -Force

# ==================== BRANCH TREASURER VIEWS ====================
New-Item -ItemType File -Path "treasurer/dashboard/branch.blade.php" -Force
New-Item -ItemType File -Path "treasurer/transactions/deposits.blade.php" -Force
New-Item -ItemType File -Path "treasurer/transactions/withdrawals.blade.php" -Force
New-Item -ItemType File -Path "treasurer/transactions/record.blade.php" -Force
New-Item -ItemType File -Path "treasurer/transactions/verify.blade.php" -Force
New-Item -ItemType File -Path "treasurer/transactions/reverse.blade.php" -Force
New-Item -ItemType File -Path "treasurer/collections/daily.blade.php" -Force
New-Item -ItemType File -Path "treasurer/collections/reconcile.blade.php" -Force
New-Item -ItemType File -Path "treasurer/cash-management/float.blade.php" -Force
New-Item -ItemType File -Path "treasurer/cash-management/report.blade.php" -Force
New-Item -ItemType File -Path "treasurer/reports/daily-cash.blade.php" -Force
New-Item -ItemType File -Path "treasurer/reports/transaction-summary.blade.php" -Force
New-Item -ItemType File -Path "treasurer/settings/limits.blade.php" -Force

# ==================== MOBILE TREASURER VIEWS ====================
New-Item -ItemType File -Path "mobile/dashboard/index.blade.php" -Force
New-Item -ItemType File -Path "mobile/collections/today.blade.php" -Force
New-Item -ItemType File -Path "mobile/collections/record.blade.php" -Force
New-Item -ItemType File -Path "mobile/collections/history.blade.php" -Force
New-Item -ItemType File -Path "mobile/collections/settle.blade.php" -Force
New-Item -ItemType File -Path "mobile/members/list.blade.php" -Force
New-Item -ItemType File -Path "mobile/members/quick-search.blade.php" -Force
New-Item -ItemType File -Path "mobile/reports/daily-collections.blade.php" -Force
New-Item -ItemType File -Path "mobile/reports/zone-performance.blade.php" -Force
New-Item -ItemType File -Path "mobile/settings/profile.blade.php" -Force

# ==================== MEMBER VIEWS ====================
New-Item -ItemType File -Path "member/dashboard/index.blade.php" -Force
New-Item -ItemType File -Path "member/savings/balance.blade.php" -Force
New-Item -ItemType File -Path "member/savings/transactions.blade.php" -Force
New-Item -ItemType File -Path "member/savings/deposit-request.blade.php" -Force
New-Item -ItemType File -Path "member/savings/withdrawal-request.blade.php" -Force
New-Item -ItemType File -Path "member/loans/my-loans.blade.php" -Force
New-Item -ItemType File -Path "member/loans/apply.blade.php" -Force
New-Item -ItemType File -Path "member/loans/repayment-schedule.blade.php" -Force
New-Item -ItemType File -Path "member/loans/repayment-history.blade.php" -Force
New-Item -ItemType File -Path "member/meetings/upcoming.blade.php" -Force
New-Item -ItemType File -Path "member/meetings/attendance.blade.php" -Force
New-Item -ItemType File -Path "member/meetings/minutes.blade.php" -Force
New-Item -ItemType File -Path "member/profile/index.blade.php" -Force
New-Item -ItemType File -Path "member/profile/edit.blade.php" -Force
New-Item -ItemType File -Path "member/statements/savings.blade.php" -Force
New-Item -ItemType File -Path "member/statements/loan.blade.php" -Force
New-Item -ItemType File -Path "member/notifications/index.blade.php" -Force
New-Item -ItemType File -Path "member/notifications/settings.blade.php" -Force

# ==================== SHARED MODULES VIEWS ====================
# Meetings (shared between roles)
New-Item -ItemType File -Path "meetings/index.blade.php" -Force
New-Item -ItemType File -Path "meetings/create.blade.php" -Force
New-Item -ItemType File -Path "meetings/edit.blade.php" -Force
New-Item -ItemType File -Path "meetings/show.blade.php" -Force
New-Item -ItemType File -Path "meetings/attendance.blade.php" -Force
New-Item -ItemType File -Path "meetings/minutes.blade.php" -Force

# Loans (shared)
New-Item -ItemType File -Path "loans/index.blade.php" -Force
New-Item -ItemType File -Path "loans/create.blade.php" -Force
New-Item -ItemType File -Path "loans/edit.blade.php" -Force
New-Item -ItemType File -Path "loans/show.blade.php" -Force
New-Item -ItemType File -Path "loans/repayments.blade.php" -Force
New-Item -ItemType File -Path "loans/guarantors.blade.php" -Force

# Savings (shared)
New-Item -ItemType File -Path "savings/index.blade.php" -Force
New-Item -ItemType File -Path "savings/transactions.blade.php" -Force
New-Item -ItemType File -Path "savings/statement.blade.php" -Force

# Expenses (shared)
New-Item -ItemType File -Path "expenses/index.blade.php" -Force
New-Item -ItemType File -Path "expenses/create.blade.php" -Force
New-Item -ItemType File -Path "expenses/edit.blade.php" -Force
New-Item -ItemType File -Path "expenses/show.blade.php" -Force
New-Item -ItemType File -Path "expenses/categories.blade.php" -Force

# Reports (shared)
New-Item -ItemType File -Path "reports/financial.blade.php" -Force
New-Item -ItemType File -Path "reports/membership.blade.php" -Force
New-Item -ItemType File -Path "reports/transaction.blade.php" -Force
New-Item -ItemType File -Path "reports/loan-performance.blade.php" -Force
New-Item -ItemType File -Path "reports/cash-flow.blade.php" -Force

# Users (shared)
New-Item -ItemType File -Path "users/profile.blade.php" -Force
New-Item -ItemType File -Path "users/edit-profile.blade.php" -Force
New-Item -ItemType File -Path "users/change-password.blade.php" -Force

# Settings (shared)
New-Item -ItemType File -Path "settings/general.blade.php" -Force
New-Item -ItemType File -Path "settings/notifications.blade.php" -Force
New-Item -ItemType File -Path "settings/security.blade.php" -Force

# ==================== ERROR VIEWS ====================
New-Item -ItemType File -Path "errors/404.blade.php" -Force
New-Item -ItemType File -Path "errors/403.blade.php" -Force
New-Item -ItemType File -Path "errors/500.blade.php" -Force
New-Item -ItemType File -Path "errors/419.blade.php" -Force
New-Item -ItemType File -Path "errors/503.blade.php" -Force

# ==================== WELCOME & HOME ====================
New-Item -ItemType File -Path "welcome.blade.php" -Force
New-Item -ItemType File -Path "home.blade.php" -Force

Write-Host "✅ All view files created successfully!" -ForegroundColor Green
Write-Host "Total files created: $((Get-ChildItem -Path . -Recurse -File -Filter *.blade.php).Count)" -ForegroundColor Cyan



@echo off
echo Creating all SACCO system controllers...
echo.

REM ========== HEAD OFFICE CONTROLLERS ==========
php artisan make:controller HeadOffice/DashboardController
php artisan make:controller HeadOffice/OverviewController
php artisan make:controller HeadOffice/BranchController
php artisan make:controller HeadOffice/ReportController
php artisan make:controller HeadOffice/SettingController

REM ========== ADMIN CONTROLLERS ==========
php artisan make:controller Admin/DashboardController
php artisan make:controller Admin/UserController
php artisan make:controller Admin/LoanController
php artisan make:controller Admin/BranchController
php artisan make:controller Admin/ReportController
php artisan make:controller Admin/SettingController
php artisan make:controller Admin/AuditController

REM ========== BRANCH MANAGER CONTROLLERS ==========
php artisan make:controller Branch/DashboardController
php artisan make:controller Branch/MemberController
php artisan make:controller Branch/TransactionController
php artisan make:controller Branch/LoanController
php artisan make:controller Branch/MeetingController
php artisan make:controller Branch/ReportController
php artisan make:controller Branch/SettingController

REM ========== BRANCH SECRETARY CONTROLLERS ==========
php artisan make:controller Secretary/DashboardController
php artisan make:controller Secretary/MeetingController
php artisan make:controller Secretary/MemberController
php artisan make:controller Secretary/ReportController
php artisan make:controller Secretary/AnnouncementController

REM ========== BRANCH TREASURER CONTROLLERS ==========
php artisan make:controller Treasurer/DashboardController
php artisan make:controller Treasurer/BranchController
php artisan make:controller Treasurer/TransactionController
php artisan make:controller Treasurer/CollectionController
php artisan make:controller Treasurer/CashManagementController
php artisan make:controller Treasurer/ExpenseController
php artisan make:controller Treasurer/ReportController
php artisan make:controller Treasurer/MemberServiceController
php artisan make:controller Treasurer/AuditController
php artisan make:controller Treasurer/SettingController
php artisan make:controller Treasurer/TransactionCategoryController
php artisan make:controller Treasurer/ExpenseCategoryController
php artisan make:controller Treasurer/BudgetController
php artisan make:controller Treasurer/RepaymentController

REM ========== MOBILE TREASURER CONTROLLERS ==========
php artisan make:controller Mobile/DashboardController
php artisan make:controller Mobile/CollectionController
php artisan make:controller Mobile/MemberController
php artisan make:controller Mobile/ReportController
php artisan make:controller Mobile/SettingController

REM ========== MEMBER CONTROLLERS ==========
php artisan make:controller Member/DashboardController
php artisan make:controller Member/SavingsController
php artisan make:controller Member/LoanController
php artisan make:controller Member/TransactionController
php artisan make:controller Member/ProfileController
php artisan make:controller Member/MeetingController
php artisan make:controller Member/StatementController
php artisan make:controller Member/NotificationController

REM ========== SHARED/CORE CONTROLLERS ==========
php artisan make:controller HomeController
php artisan make:controller MeetingController
php artisan make:controller LoanController
php artisan make:controller SavingsController
php artisan make:controller ExpenseController
php artisan make:controller ReportController
php artisan make:controller UserProfileController
php artisan make:controller SettingController

echo.
echo All controllers created successfully!
pause
