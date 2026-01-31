<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'report_number',
        'title',
        'report_type',
        'report_category',
        'start_date',
        'end_date',
        'generated_date',
        'generated_by',
        'total_savings',
        'total_loans',
        'total_shares',
        'total_income',
        'total_expenses',
        'net_cash_flow',
        'summary_data',
        'detailed_data',
        'notes',
        'pdf_path',
        'excel_path',
        'status',
        'version',
        'previous_version_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'generated_date' => 'date',
        'total_savings' => 'decimal:2',
        'total_loans' => 'decimal:2',
        'total_shares' => 'decimal:2',
        'total_income' => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'net_cash_flow' => 'decimal:2',
        'summary_data' => 'array',
        'detailed_data' => 'array',
    ];

    // Relationships
    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function previousVersion()
    {
        return $this->belongsTo(FinancialReport::class, 'previous_version_id');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeMonthly($query)
    {
        return $query->where('report_type', 'monthly');
    }

    public function scopeSavingsReports($query)
    {
        return $query->where('report_category', 'savings');
    }

    // Helpers
    public function generateReportNumber()
    {
        $prefix = match($this->report_type) {
            'daily' => 'DR',
            'weekly' => 'WR',
            'monthly' => 'MR',
            'quarterly' => 'QR',
            'annual' => 'AR',
            default => 'CR',
        };

        $date = now()->format('Ymd');
        $sequence = FinancialReport::whereDate('created_at', today())->count() + 1;

        return $prefix . '-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function getFileSize($type = 'pdf')
    {
        $path = $type === 'pdf' ? $this->pdf_path : $this->excel_path;

        if ($path && file_exists(storage_path('app/public/' . $path))) {
            $size = filesize(storage_path('app/public/' . $path));
            return $this->formatFileSize($size);
        }

        return 'N/A';
    }

    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
