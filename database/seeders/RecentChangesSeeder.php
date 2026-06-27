<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;
use App\Models\Rfq;
use App\Models\RfqItem;

class RecentChangesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Menghapus user superadmin jika ada
        User::where('email', 'superadmin@griyaalammulia.test')->delete();

        // 2. Mengisi mock data untuk mensimulasikan fitur B2B dan B2C yang baru dibuat
        $b2bUser = User::where('email', 'procurement@sinarpresisi.test')->first();
        $b2cUser = User::where('email', 'perorangan@gmail.test')->first();

        // --- Contoh Kasus 1: B2B Perusahaan dengan Dokumen PO (Net 30) ---
        if ($b2bUser) {
            $rfqB2B = Rfq::create([
                'user_id' => $b2bUser->id,
                'status' => 'approved',
                'setup_molding_fee' => 500000,
                'total_components_price' => 2000000,
                'shipping_fee' => 100000,
                'grand_total_price' => 2600000,
                'desired_delivery_date' => now()->addDays(14),
            ]);

            RfqItem::create([
                'rfq_id' => $rfqB2B->id,
                'component_name' => 'B2B Custom Bracket Solid',
                'manufacturing_process' => 'CNC Machining',
                'material_type' => 'Steel',
                'dimension_length' => 10,
                'dimension_width' => 10,
                'dimension_height' => 10,
                'tolerance_level' => 'High Precision',
                'quantity' => 100,
                'price_per_pcs' => 20000,
                'design_file_path' => 'designs/dummy_b2b_design.pdf',
            ]);

            Order::create([
                'rfq_id' => $rfqB2B->id,
                'user_id' => $b2bUser->id,
                'payment_status' => 'unpaid',
                'production_status' => 'molding', // Masuk tahap molding setelah PO divalidasi
                'term_of_payment' => 'net30',
                'po_internal_number' => 'PO-SPL-2026-99',
                'po_document_path' => 'orders/pos/dummy_po.pdf', 
            ]);
        }

        // --- Contoh Kasus 2: B2C Perorangan dengan Bukti Transfer Pembayaran (Cash) ---
        if ($b2cUser) {
            $rfqB2C = Rfq::create([
                'user_id' => $b2cUser->id,
                'status' => 'approved',
                'setup_molding_fee' => 100000,
                'total_components_price' => 500000,
                'shipping_fee' => 50000,
                'grand_total_price' => 650000,
                'desired_delivery_date' => now()->addDays(7),
            ]);

            RfqItem::create([
                'rfq_id' => $rfqB2C->id,
                'component_name' => 'B2C Hobbyist Gear',
                'manufacturing_process' => '3D Printing',
                'material_type' => 'Plastic',
                'dimension_length' => 5,
                'dimension_width' => 5,
                'dimension_height' => 5,
                'tolerance_level' => 'Standard',
                'quantity' => 10,
                'price_per_pcs' => 50000,
                'design_file_path' => 'designs/dummy_b2c_design.pdf',
            ]);

            Order::create([
                'rfq_id' => $rfqB2C->id,
                'user_id' => $b2cUser->id,
                'payment_status' => 'down_payment', // Masuk status DP setelah diverifikasi admin
                'production_status' => 'mass_production', // Lanjut produksi setelah DP
                'term_of_payment' => 'cash',
                'payment_proof_path' => 'orders/payments/dummy_dp.jpg',
            ]);
        }
    }
}
