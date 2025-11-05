<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActionsSeeder extends Seeder
{
    public function run(): void
    {
        $db  = DB::connection('tenant');
        $now = now();

        $resources = [
            "Master Data" => [
                'locations'        => 'Locations',
                'users'            => 'Users',
                'roles'            => 'Roles',
                'actions'          => 'Actions',
                'status-checklist' => 'Status Checklist',
                'shift'            => 'Shift',
                'manufactures'     => 'Pabrikan',
                'units'            => 'Data Unit',
                'unit-type'        => 'Jenis Unit',
                'vendors'          => 'Vendors',   // <<< penting untuk menu vendor
            ],
            "Report" => [
                'inspection'     => 'Supervisi Report',
                'daily-report'   => 'Laporan Checklist Harian',
                'monthly-report' => 'Laporan Checklist Bulanan',
            ],
            "Lainnya" => [
                'swp'                => 'SWP',
                'stbm'               => 'STBM',
                'checklist'          => 'Checklist',
                'checklist-sections' => 'Checklist Section',
                'checklist-items'    => 'Checklist Item',
            ],
        ];

        foreach ($resources as $parent => $items) {
            foreach ($items as $base => $name) {
                $db->table('actions')->updateOrInsert(
                    ['base_url' => $base],
                    [
                        'name'        => $name,
                        'parent_menu' => $parent,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]
                );
            }
        }
    }
}
