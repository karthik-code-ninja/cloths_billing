<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Branch;
use App\Models\Counter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BranchAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Branches
        $mainBranch = Branch::updateOrCreate(
            ['is_main' => true],
            [
                'code' => 'SVG01',
                'name' => 'GENZ FASHION',
                'address' => '23/1, RADHAKRISHNAN STREET',
                'city' => 'SIVAGANGAI',
                'state' => 'Tamil Nadu',
                'state_code' => '33',
                'pincode' => '630561',
                'phone' => '6382769428',
                'email' => 'genzfashion@gmail.com',
                'gstin' => '33AAAAA0000A1Z5',
                'is_main' => true,
                'is_active' => true,
            ]
        );

        // 2. Counters
        Counter::firstOrCreate(
            ['branch_id' => $mainBranch->id, 'code' => 'CNT-01'],
            ['name' => 'Express Billing Counter 1', 'is_active' => true]
        );

        Counter::firstOrCreate(
            ['branch_id' => $mainBranch->id, 'code' => 'CNT-02'],
            ['name' => 'Main Billing Counter 2', 'is_active' => true]
        );

        // 3. Super Admin User Only
        $password = Hash::make('Nextdna@123');

        User::updateOrCreate(
            ['email' => 'admin@genzfashion.com'],
            [
                'name' => 'Super Admin',
                'password' => $password,
                'role' => 'admin',
                'phone' => '6382769428',
                'branch_id' => $mainBranch->id,
                'is_active' => true,
                'max_discount_percentage' => 100.00,
                'can_override_price' => true,
                'can_give_refund' => true,
            ]
        );

        // 4. Default Application Settings
        $settings = [
            'store_name' => 'GENZ FASHION',
            'store_phone' => '6382769428',
            'store_email' => 'genzfashion@gmail.com',
            'store_address' => '23/1, RADHAKRISHNAN STREET, SIVAGANGAI-630561',
            'store_city' => 'SIVAGANGAI',
            'store_pincode' => '630561',
            'store_gstin' => '33AAAAA0000A1Z5',
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'store_state_code' => '33',
            'store_state_name' => 'Tamil Nadu',
            'allow_negative_stock' => '0',
            'manager_discount_limit' => '30.00',
            'cashier_discount_limit' => '10.00',
            'loyalty_points_per_100_inr' => '1',
            'loyalty_redemption_rate' => '1.00',
            'receipt_paper_width' => '80',
            'receipt_header_title' => 'GENZ FASHION',
            'receipt_footer_message' => 'Thank you for shopping at GENZ FASHION! Exchange within 15 days.',
            'barcode_label_store_name' => 'GENZ FASHION',
            'enable_sound_effects' => '1',
            'barcode_symbology' => 'CODE128',
        ];

        foreach ($settings as $key => $val) {
            AppSetting::set($key, $val);
        }
    }
}
