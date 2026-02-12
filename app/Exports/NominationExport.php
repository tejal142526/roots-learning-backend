<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class NominationExport implements FromCollection, WithHeadings
{
    protected $nominateusers;

    public function __construct($nominateusers)
    {
        $this->nominateusers = $nominateusers;
    }

    public function collection()
    {
        return $this->nominateusers->map(function ($nominate_user) {
            return [
                $nominate_user->name,             
                $nominate_user->emails,             
                $nominate_user->organization,
                $nominate_user->article_name ?? 'N/A', 
                $nominate_user->created_date,   
            ];
        });
    }
    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Organization Name',
            'Article Name',
            'Date'
        ];
    }
}
