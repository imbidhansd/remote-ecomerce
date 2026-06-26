<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SubscriptionsExport implements FromArray, WithHeadings
{
    protected $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function array(): array
    {
        // Return plain array rows
        return array_map(function ($r) {
            return array_values($r);
        }, $this->rows);
    }

    public function headings(): array
    {
        return ['Subscriber','Email','Seller Type','Package (with Expires at)','Service Category','Price','Duration','Platform Commission','Last Payment Amount','Last Payment Date','Total Paid'];
    }
}


