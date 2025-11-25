<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'Cashier System', 'type' => 'text', 'group' => 'general', 'description' => 'Nama aplikasi'],
            ['key' => 'tax_rate', 'value' => '10', 'type' => 'number', 'group' => 'general', 'description' => 'Persentase pajak (%)'],
            ['key' => 'currency', 'value' => 'IDR', 'type' => 'text', 'group' => 'general', 'description' => 'Mata uang'],
            ['key' => 'receipt_footer', 'value' => 'Terima kasih atas kunjungan Anda', 'type' => 'text', 'group' => 'receipt', 'description' => 'Footer struk'],
            ['key' => 'auto_print_receipt', 'value' => '1', 'type' => 'boolean', 'group' => 'receipt', 'description' => 'Cetak struk otomatis'],
            ['key' => 'qris_code', 'value' => '', 'type' => 'image', 'group' => 'payment', 'description' => 'QR Code QRIS untuk pembayaran (upload gambar QR Code)'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
