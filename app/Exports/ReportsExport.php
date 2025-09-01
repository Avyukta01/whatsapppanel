<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function collection()
    {
        return collect($this->reports);
    }

    public function headings(): array
    {
        return [
            'Date/Time',
            'Company',
            'Contact',
            'Phone',
            'Message',
            'Status',
            'Message ID',
            'Message Type',
            'Created At',
            'Updated At'
        ];
    }

    public function map($report): array
    {
        return [
            $report->created_at ? $report->created_at->format('Y-m-d H:i:s') : '',
            $report->company_name ?? '',
            $report->contact_name ?? '',
            $report->contact_phone ?? '',
            $report->header_text ?? $report->footer_text ?? '',
            $report->status ?? 'pending',
            $report->id ?? '',
            $report->message_type ?? '',
            $report->created_at ?? '',
            $report->updated_at ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'f5f5f5']
                ]
            ],
        ];
    }
}
