<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RegisterExport implements FromCollection, WithHeadings
{
    protected $eventRegisters;

    public function __construct($eventRegisters)
    {
        $this->eventRegisters = $eventRegisters;
    }

    public function collection()
    {
        return $this->eventRegisters->map(function ($event_register) {
            return [
                $event_register->fname,             
                $event_register->lname,         
                $event_register->email,             
                $event_register->mobile,           
                $event_register->organization_name,
                $event_register->article_name ?? 'N/A', 
                $event_register->created_date,   
            ];
        });
    }


    public function headings(): array
    {
        return [
            'First Name',
            'Last Name',
            'Email',
            'Mobile',
            'Organization Name',
            'Article Name',
            'Date'
        ];
    }
}
