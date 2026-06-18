<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Document Types
        $documentTypes = [
            'Trade License',
            'VAT Certificate',
            'Tax Certificate',
            'Fire License',
            'Environmental Certificate',
            'Import License',
            'Export License',
            'Other'
        ];

        foreach ($documentTypes as $type) {
            \App\Models\DocumentType::create(['name' => $type]);
        }

        // 2. Create Super Admin
        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'admin@license.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'super_admin',
            'mother_business_id' => null,
        ]);

        // 3. Create Sample Mother Business
        $mother = \App\Models\MotherBusiness::create([
            'name' => 'Acme Holdings Group',
            'registration_number' => 'MB-99887766',
            'business_type' => 'Conglomerate',
            'owner_name' => 'John Doe',
            'contact_person' => 'Jane Smith',
            'email' => 'contact@acmeholdings.com',
            'phone' => '+1-555-0199',
            'address' => '100 Enterprise Way, Suite 400, New York, NY 10001',
            'status' => 'active',
        ]);

        // 4. Create Business Admin for Acme Holdings Group
        \App\Models\User::create([
            'name' => 'Acme Admin',
            'email' => 'acme_admin@license.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'business_admin',
            'mother_business_id' => $mother->id,
        ]);

        // 5. Create Staff User for Acme Holdings Group
        \App\Models\User::create([
            'name' => 'Acme Staff',
            'email' => 'acme_staff@license.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'staff',
            'mother_business_id' => $mother->id,
        ]);

        // 6. Create Child Businesses
        $retail = \App\Models\Business::create([
            'mother_business_id' => $mother->id,
            'name' => 'Acme Retail Outlet',
            'branch_name' => 'Manhattan Branch',
            'registration_number' => 'CB-112233',
            'trade_license_number' => 'TL-554433',
            'contact_person' => 'Alice Johnson',
            'phone' => '+1-555-0231',
            'email' => 'manhattan@acmeretail.com',
            'address' => '450 Broadway, New York, NY 10013',
            'status' => 'active',
        ]);

        $factory = \App\Models\Business::create([
            'mother_business_id' => $mother->id,
            'name' => 'Acme Manufacturing Unit',
            'branch_name' => 'Brooklyn plant',
            'registration_number' => 'CB-445566',
            'trade_license_number' => 'TL-887766',
            'contact_person' => 'Bob Miller',
            'phone' => '+1-555-0844',
            'email' => 'brooklyn@acmemanufacturing.com',
            'address' => '12 Industrial Lane, Brooklyn, NY 11231',
            'status' => 'active',
        ]);

        // 7. Create Sample Documents with various states (based on local time 2026-06-17)
        $tradeLicenseType = \App\Models\DocumentType::where('name', 'Trade License')->first();
        $vatType = \App\Models\DocumentType::where('name', 'VAT Certificate')->first();
        $fireType = \App\Models\DocumentType::where('name', 'Fire License')->first();

        // Expired Document
        \App\Models\BusinessDocument::create([
            'business_id' => $retail->id,
            'document_type_id' => $tradeLicenseType->id,
            'title' => 'Retail Trade License 2025',
            'document_number' => 'TRD-2025-998',
            'issue_date' => '2025-05-01',
            'renewal_date' => null,
            'expiry_date' => '2026-05-01', // Already Expired as of 2026-06-17
            'file_path' => 'documents/sample_trade_license_expired.pdf',
            'notes' => 'Old retail shop trade license. Needs renewal.',
        ]);

        // Expiring Soon Document (within 30 days from 2026-06-17)
        \App\Models\BusinessDocument::create([
            'business_id' => $retail->id,
            'document_type_id' => $vatType->id,
            'title' => 'VAT Compliance Certificate Q2',
            'document_number' => 'VAT-2026-Q2',
            'issue_date' => '2026-04-01',
            'renewal_date' => '2026-06-25',
            'expiry_date' => '2026-07-05', // Expiring in 18 days (within 30 days)
            'file_path' => 'documents/sample_vat_expiring.pdf',
            'notes' => 'Q2 VAT certificate. Renewal request submitted to Finance.',
        ]);

        // Active Document
        \App\Models\BusinessDocument::create([
            'business_id' => $factory->id,
            'document_type_id' => $fireType->id,
            'title' => 'Factory Fire Safety Certificate',
            'document_number' => 'FIRE-2026-009',
            'issue_date' => '2026-06-01',
            'renewal_date' => null,
            'expiry_date' => '2027-06-01', // Future and active
            'file_path' => 'documents/sample_fire_safety.pdf',
            'notes' => 'Annual safety check passed. Fire drills completed in early June.',
        ]);
    }
}
