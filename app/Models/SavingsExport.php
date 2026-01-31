<?php

namespace App\Exports;

use App\Models\Saving;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SavingsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $transactions;

    public function __construct($transactions)
    {
        $this->transactions = $transactions;
    }

    public function collection()
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'Reference Number',
            'Transaction Date',
            'Member Name',
            'Member Number',
            'Transaction Type',
            'Amount',
            'Payment Method',
            'Branch',
            'Status',
            'Description',
            'Receipt Number',
            'Verified By',
            'Verified At',
            'Created At',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->reference_number,
            $transaction->transaction_date->format('Y-m-d'),
            $transaction->user->full_name ?? 'N/A',
            $transaction->user->member_number ?? 'N/A',
            ucfirst($transaction->transaction_type),
            number_format($transaction->amount, 2),
            ucfirst(str_replace('_', ' ', $transaction->payment_method)),
            $transaction->branch->name ?? 'N/A',
            ucfirst($transaction->status),
            $transaction->description ?? '',
            $transaction->receipt_number ?? '',
            $transaction->verifiedBy->full_name ?? '',
            $transaction->verified_at ? $transaction->verified_at->format('Y-m-d H:i') : '',
            $transaction->created_at->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
