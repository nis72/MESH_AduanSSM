<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * SSM Service Desk, Report Builder: the report as an Excel workbook. A "Report" sheet first (name, period, who made it,
 * when), then one sheet for each item on the report, then "Tickets" with every ticket in the period.
 * The page works the tables out and sends them (SsmServiceDeskReportController@excel), so the workbook matches the screen.
 *
 * @param array $sheets [['title' => string, 'rows' => array of arrays], ...]
 */
class SsmDeskReportExport implements WithMultipleSheets
{
    protected array $sheets;

    public function __construct(array $sheets)
    {
        $this->sheets = $sheets;
    }

    public function sheets(): array
    {
        $used = [];

        return array_map(function ($sheet) use (&$used) {
            // Excel sheet names: at most 31 characters, none of : \ / ? * [ ], and no two the same
            $base = trim(preg_replace('/[:\\\\\/?*\[\]]/', ' ', (string) $sheet['title'])) ?: 'Sheet';
            $name = mb_substr($base, 0, 31);
            for ($n = 2; in_array(mb_strtolower($name), $used, true); $n++) {
                $name = mb_substr($base, 0, 31 - strlen(" ($n)"))." ($n)";
            }
            $used[] = mb_strtolower($name);

            return new class($name, $sheet['rows']) implements FromArray, WithTitle, ShouldAutoSize {
                private string $name;
                private array $rows;

                public function __construct(string $name, array $rows)
                {
                    $this->name = $name;
                    $this->rows = $rows;
                }

                public function array(): array
                {
                    return $this->rows;
                }

                public function title(): string
                {
                    return $this->name;
                }
            };
        }, $this->sheets);
    }
}
