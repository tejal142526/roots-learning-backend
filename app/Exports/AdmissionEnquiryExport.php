<?php
namespace App\Exports;
use App\Models\Admissionenquiry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdmissionEnquiryExport implements FromCollection, WithHeadings
{
    protected $admissionenquiries;

    public function __construct($admissionenquiries)
    {
        $this->admissionenquiries = $admissionenquiries;
    }

    public function collection()
    {
        return $this->admissionenquiries;
    }

    public function headings(): array
    {
        return [
            'First Name',
            'Email',
            'Mobile',
            'Qrganization',
            'Queries',
            'Date'
        ];
    }
}
