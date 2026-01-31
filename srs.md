# ========== CREATE DIRECTORIES ==========

# Create main directories
New-Item -ItemType Directory -Force -Path "resources/views/layouts"
New-Item -ItemType Directory -Force -Path "resources/views/partials"
New-Item -ItemType Directory -Force -Path "resources/views/partials/modals"
New-Item -ItemType Directory -Force -Path "resources/views/auth"
New-Item -ItemType Directory -Force -Path "resources/views/components"
New-Item -ItemType Directory -Force -Path "resources/views/errors"

# Create components subdirectories
New-Item -ItemType Directory -Force -Path "resources/views/components/cards"
New-Item -ItemType Directory -Force -Path "resources/views/components/forms"
New-Item -ItemType Directory -Force -Path "resources/views/components/tables"
New-Item -ItemType Directory -Force -Path "resources/views/components/widgets"

# Create member directories
New-Item -ItemType Directory -Force -Path "resources/views/member/dashboard"
New-Item -ItemType Directory -Force -Path "resources/views/member/contributions"
New-Item -ItemType Directory -Force -Path "resources/views/member/loans"
New-Item -ItemType Directory -Force -Path "resources/views/member/transactions"
New-Item -ItemType Directory -Force -Path "resources/views/member/profile"
New-Item -ItemType Directory -Force -Path "resources/views/member/meetings"

# Create admin directories
New-Item -ItemType Directory -Force -Path "resources/views/admin/dashboard"
New-Item -ItemType Directory -Force -Path "resources/views/admin/users"
New-Item -ItemType Directory -Force -Path "resources/views/admin/loans"
New-Item -ItemType Directory -Force -Path "resources/views/admin/loans/products"
New-Item -ItemType Directory -Force -Path "resources/views/admin/contributions"
New-Item -ItemType Directory -Force -Path "resources/views/admin/settings"
New-Item -ItemType Directory -Force -Path "resources/views/admin/reports"

# Create treasurer directories
New-Item -ItemType Directory -Force -Path "resources/views/treasurer/dashboard"
New-Item -ItemType Directory -Force -Path "resources/views/treasurer/contributions"
New-Item -ItemType Directory -Force -Path "resources/views/treasurer/repayments"
New-Item -ItemType Directory -Force -Path "resources/views/treasurer/expenses"
New-Item -ItemType Directory -Force -Path "resources/views/treasurer/reports"

# Create secretary directories
New-Item -ItemType Directory -Force -Path "resources/views/secretary/dashboard"
New-Item -ItemType Directory -Force -Path "resources/views/secretary/meetings"
New-Item -ItemType Directory -Force -Path "resources/views/secretary/members"
New-Item -ItemType Directory -Force -Path "resources/views/secretary/announcements"

# ========== CREATE LAYOUT FILES ==========
New-Item -ItemType File -Force -Path "resources/views/layouts/app.blade.php"
New-Item -ItemType File -Force -Path "resources/views/layouts/auth.blade.php"
New-Item -ItemType File -Force -Path "resources/views/layouts/guest.blade.php"
New-Item -ItemType File -Force -Path "resources/views/layouts/member.blade.php"
New-Item -ItemType File -Force -Path "resources/views/layouts/admin.blade.php"
New-Item -ItemType File -Force -Path "resources/views/layouts/treasurer.blade.php"
New-Item -ItemType File -Force -Path "resources/views/layouts/secretary.blade.php"

# ========== CREATE PARTIAL FILES ==========
New-Item -ItemType File -Force -Path "resources/views/partials/header.blade.php"
New-Item -ItemType File -Force -Path "resources/views/partials/sidebar.blade.php"
New-Item -ItemType File -Force -Path "resources/views/partials/footer.blade.php"
New-Item -ItemType File -Force -Path "resources/views/partials/alerts.blade.php"
New-Item -ItemType File -Force -Path "resources/views/partials/modals/confirm.blade.php"
New-Item -ItemType File -Force -Path "resources/views/partials/modals/success.blade.php"

# ========== CREATE AUTH FILES ==========
New-Item -ItemType File -Force -Path "resources/views/auth/login.blade.php"
New-Item -ItemType File -Force -Path "resources/views/auth/register.blade.php"
New-Item -ItemType File -Force -Path "resources/views/auth/forgot-password.blade.php"
New-Item -ItemType File -Force -Path "resources/views/auth/reset-password.blade.php"
New-Item -ItemType File -Force -Path "resources/views/auth/verify-email.blade.php"

# ========== CREATE MEMBER FILES ==========
# Dashboard
New-Item -ItemType File -Force -Path "resources/views/member/dashboard/index.blade.php"

# Contributions
New-Item -ItemType File -Force -Path "resources/views/member/contributions/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/contributions/history.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/contributions/request.blade.php"

# Loans
New-Item -ItemType File -Force -Path "resources/views/member/loans/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/loans/apply.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/loans/my-loans.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/loans/show.blade.php"

# Transactions
New-Item -ItemType File -Force -Path "resources/views/member/transactions/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/transactions/statement.blade.php"

# Profile
New-Item -ItemType File -Force -Path "resources/views/member/profile/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/profile/edit.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/profile/security.blade.php"

# Meetings
New-Item -ItemType File -Force -Path "resources/views/member/meetings/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/meetings/upcoming.blade.php"
New-Item -ItemType File -Force -Path "resources/views/member/meetings/past.blade.php"

# ========== CREATE ADMIN FILES ==========
# Dashboard
New-Item -ItemType File -Force -Path "resources/views/admin/dashboard/index.blade.php"

# Users
New-Item -ItemType File -Force -Path "resources/views/admin/users/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/users/pending.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/users/create.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/users/edit.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/users/show.blade.php"

# Loans
New-Item -ItemType File -Force -Path "resources/views/admin/loans/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/loans/applications.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/loans/pending.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/loans/approved.blade.php"

# Loan Products
New-Item -ItemType File -Force -Path "resources/views/admin/loans/products/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/loans/products/create.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/loans/products/edit.blade.php"

# Contributions
New-Item -ItemType File -Force -Path "resources/views/admin/contributions/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/contributions/reports.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/contributions/summary.blade.php"

# Settings
New-Item -ItemType File -Force -Path "resources/views/admin/settings/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/settings/general.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/settings/notifications.blade.php"

# Reports
New-Item -ItemType File -Force -Path "resources/views/admin/reports/financial.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/reports/members.blade.php"
New-Item -ItemType File -Force -Path "resources/views/admin/reports/export.blade.php"

# ========== CREATE TREASURER FILES ==========
# Dashboard
New-Item -ItemType File -Force -Path "resources/views/treasurer/dashboard/index.blade.php"

# Contributions
New-Item -ItemType File -Force -Path "resources/views/treasurer/contributions/record.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/contributions/bulk-upload.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/contributions/verify.blade.php"

# Repayments
New-Item -ItemType File -Force -Path "resources/views/treasurer/repayments/record.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/repayments/overdue.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/repayments/schedule.blade.php"

# Expenses
New-Item -ItemType File -Force -Path "resources/views/treasurer/expenses/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/expenses/create.blade.php"

# Reports
New-Item -ItemType File -Force -Path "resources/views/treasurer/reports/daily.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/reports/monthly.blade.php"
New-Item -ItemType File -Force -Path "resources/views/treasurer/reports/ledger.blade.php"

# ========== CREATE SECRETARY FILES ==========
# Dashboard
New-Item -ItemType File -Force -Path "resources/views/secretary/dashboard/index.blade.php"

# Meetings
New-Item -ItemType File -Force -Path "resources/views/secretary/meetings/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/meetings/create.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/meetings/edit.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/meetings/agenda.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/meetings/minutes.blade.php"

# Members
New-Item -ItemType File -Force -Path "resources/views/secretary/members/directory.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/members/communications.blade.php"

# Announcements
New-Item -ItemType File -Force -Path "resources/views/secretary/announcements/index.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/announcements/create.blade.php"
New-Item -ItemType File -Force -Path "resources/views/secretary/announcements/edit.blade.php"

# ========== CREATE COMPONENT FILES ==========
# Cards
New-Item -ItemType File -Force -Path "resources/views/components/cards/stat-card.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/cards/info-card.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/cards/summary-card.blade.php"

# Forms
New-Item -ItemType File -Force -Path "resources/views/components/forms/input-group.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/forms/select-group.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/forms/file-upload.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/forms/checkbox-group.blade.php"

# Tables
New-Item -ItemType File -Force -Path "resources/views/components/tables/data-table.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/tables/pagination.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/tables/filter-bar.blade.php"

# Widgets
New-Item -ItemType File -Force -Path "resources/views/components/widgets/activity-feed.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/widgets/quick-stats.blade.php"
New-Item -ItemType File -Force -Path "resources/views/components/widgets/upcoming-payments.blade.php"

# ========== CREATE ERROR PAGES ==========
New-Item -ItemType File -Force -Path "resources/views/errors/403.blade.php"
New-Item -ItemType File -Force -Path "resources/views/errors/404.blade.php"
New-Item -ItemType File -Force -Path "resources/views/errors/500.blade.php"

# ========== CREATE OTHER PAGES ==========
New-Item -ItemType File -Force -Path "resources/views/welcome.blade.php"
New-Item -ItemType File -Force -Path "resources/views/home.blade.php"

# ========== VERIFICATION ==========
Write-Host "All view files created successfully!" -ForegroundColor Green
Write-Host "Total files created: $((Get-ChildItem -Path resources/views -Recurse -File -Filter *.blade.php | Measure-Object).Count)" -ForegroundColor Cyan
