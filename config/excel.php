<?php

use Maatwebsite\Excel\Transactions\DbTransactionHandler;

return [
    'exports' => [
        'chunk_size'          => 1000,
        'pre_calculate_formulas' => false,
        'strict_null_comparison' => false,
        'csv' => [
            'delimiter' => ',',
            'enclosure' => '"',
            'line_ending' => PHP_EOL,
            'use_bom' => false,
            'include_separator_line' => false,
            'excel_compatibility' => false,
            'output_encoding' => '',
            'test_auto_filter' => false,
        ],
        'properties' => [
            'creator' => '',
            'lastModifiedBy' => '',
            'title' => '',
            'description' => '',
            'subject' => '',
            'keywords' => '',
            'category' => '',
            'manager' => '',
            'company' => 'DBC Cup',
        ],
    ],
    'imports' => [
        'read_only' => true,
        'ignore_empty' => false,
        'heading_row' => [
            'formatter' => 'slug',
        ],
        'csv' => [
            'delimiter' => ',',
            'enclosure' => '"',
            'escape_character' => '\\',
            'contiguous' => false,
            'input_encoding' => 'UTF-8',
        ],
        'properties' => [
            'creator' => '',
        ],
    ],
    'extension_detector' => [
        'xlsx' => \PhpOffice\PhpSpreadsheet\Writer\Xlsx::class,
        'xlsm' => \PhpOffice\PhpSpreadsheet\Writer\Xlsx::class,
        'xltx' => \PhpOffice\PhpSpreadsheet\Writer\Xlsx::class,
        'xltm' => \PhpOffice\PhpSpreadsheet\Writer\Xlsx::class,
        'xls' => \PhpOffice\PhpSpreadsheet\Writer\Xls::class,
        'xlt' => \PhpOffice\PhpSpreadsheet\Writer\Xls::class,
        'ods' => \PhpOffice\PhpSpreadsheet\Writer\Ods::class,
        'ots' => \PhpOffice\PhpSpreadsheet\Writer\Ods::class,
        'slk' => \PhpOffice\PhpSpreadsheet\Writer\Slk::class,
        'xml' => \PhpOffice\PhpSpreadsheet\Writer\Xml::class,
        'gnumeric' => \PhpOffice\PhpSpreadsheet\Writer\Gnumeric::class,
        'html' => \PhpOffice\PhpSpreadsheet\Writer\Html::class,
        'htm' => \PhpOffice\PhpSpreadsheet\Writer\Html::class,
        'csv' => \PhpOffice\PhpSpreadsheet\Writer\Csv::class,
        'tsv' => \PhpOffice\PhpSpreadsheet\Writer\Csv::class,

        'pdf' => \Maatwebsite\Excel\Writers\PdfWriter::class,
    ],
    'value_binder' => [
        'default' => Maatwebsite\Excel\DefaultValueBinder::class,
    ],
    'cache' => [
        'driver' => 'memory',
        'batch' => [
            'memory_limit' => 60000,
        ],
        'illuminate' => [
            'store' => null,
        ],
    ],
    'transactions' => [
        'handler' => DbTransactionHandler::class,
    ],
    'temporary_files' => [
        'local_path' => sys_get_temp_dir(),
        'remote_disk' => null,
        'remote_prefix' => null,
        'force_resync_remote' => null,
    ],
];
