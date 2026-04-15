<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'school_name',    'value' => 'SMA Trinitas Bandung'],
            ['key' => 'school_tagline', 'value' => 'Disiplin, Berprestasi, dan Berkarakter'],
            ['key' => 'school_logo',    'value' => null],
            ['key' => 'address',        'value' => 'Jl. Kebon Jati No. 209'],
            ['key' => 'phone',          'value' => '022-123456'],
            ['key' => 'email',          'value' => 'info@smatrinitas.sch.id'],
            ['key' => 'whatsapp',       'value' => '628123456789'],
            ['key' => 'theme',          'value' => 'pink'], 
            ['key' => 'footer_text',    'value' => '© 2026 SMA Trinitas Bandung. All Rights Reserved.'],
            
            // Perbaikan Key CTA agar sinkron dengan Frontend & Resource
            ['key' => 'cta_judul',      'value' => 'Tertarik Bergabung Bersama Kami?'],
            ['key' => 'cta_text',       'value' => 'Pendaftaran Siswa Baru (SPMB) tahun ajaran 2026/2027 telah dibuka secara online.'],
            ['key' => 'cta_url',        'value' => 'https://ppdb.smatrinitas.sch.id'], 
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']], // Cari berdasarkan key
                ['value' => $setting['value']] // Update nilainya
            );
        }
    }
}