<?php

namespace Database\Seeders;

use App\Models\ClientInquiry;
use Illuminate\Database\Seeder;

class ClientInquirySeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'name' => 'Maria Clara Santos',
                'company' => 'Santos Mini Mart & Pharmacy',
                'contact' => '0917-542-8810 / maria@santosmart.ph',
                'interest' => 'LikhaPOS (Retail / SaaS POS)',
                'message' => "Hi Likha Technologies! We have 3 retail branches in Surigao and want to see a live demo of LikhaPOS with offline Windows desktop and Android mobile sync. Available this week afternoon.",
                'status' => 'new',
                'ip_address' => '127.0.0.1',
            ],
            [
                'name' => 'Engr. Mark Anthony Reyes',
                'company' => 'Reyes Hardware & Builders Supply',
                'contact' => 'mreyes@reyeshardware.com',
                'interest' => 'Windows Desktop (.EXE) App',
                'message' => "Interested in your Windows .EXE POS with thermal receipt printing, barcode scanner support, and Suki/Utang credit ledger for our hardware store.",
                'status' => 'new',
                'ip_address' => '127.0.0.1',
            ],
            [
                'name' => 'Principal Elena Villanueva',
                'company' => 'St. Jude Academy',
                'contact' => '0918-334-9021',
                'interest' => 'School / Institution System',
                'message' => "Good day! We are inquiring about an NFC/QR student attendance system with automated SMS alerts for parents. Kindly send a proposal and demo schedule.",
                'status' => 'contacted',
                'ip_address' => '127.0.0.1',
            ],
            [
                'name' => 'Carlo Mendoza',
                'company' => 'Brew & Bean Cafe',
                'contact' => 'carlo@brewbeancafe.ph',
                'interest' => 'Android Mobile (.APK) App',
                'message' => "Looking for a fast Android tablet POS for our 2 coffee shop kiosks. Can we test the APK build?",
                'status' => 'closed',
                'ip_address' => '127.0.0.1',
            ],
        ];

        foreach ($samples as $item) {
            ClientInquiry::firstOrCreate(
                ['name' => $item['name'], 'contact' => $item['contact']],
                $item
            );
        }
    }
}
