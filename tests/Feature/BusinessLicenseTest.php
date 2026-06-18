<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\BusinessDocument;
use App\Models\DocumentType;
use App\Models\MotherBusiness;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessLicenseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed default document types for testing
        DocumentType::create(['name' => 'Trade License']);
        DocumentType::create(['name' => 'VAT Certificate']);
    }

    /**
     * Test that the guest login page is accessible.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sign in to manage compliance');
    }

    /**
     * Test user registration and automatic mother business creation.
     */
    public function test_user_can_register_and_create_mother_business(): void
    {
        $response = $this->post('/register', [
            // User Details
            'name' => 'Jane Admin',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',

            // Mother Business Details
            'business_name' => 'Jane Corporate Parent',
            'registration_number' => 'REG-JANE-8899',
            'business_type' => 'Consultancy',
            'owner_name' => 'Jane Doe',
            'contact_person' => 'Jane Representative',
            'business_email' => 'corporate@jane.com',
            'phone' => '+1-555-9988',
            'address' => '55 Jane Street, California, CA 90001',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('mother_businesses', [
            'name' => 'Jane Corporate Parent',
            'registration_number' => 'REG-JANE-8899',
        ]);

        $user = User::where('email', 'jane@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('business_admin', $user->role);
        $this->assertNotNull($user->mother_business_id);
    }

    /**
     * Test dynamic document status calculations.
     */
    public function test_document_status_calculation(): void
    {
        $mother = MotherBusiness::create([
            'name' => 'Test Mother Corp',
            'registration_number' => 'MB-101',
            'business_type' => 'Retail',
            'owner_name' => 'John',
            'contact_person' => 'John',
            'email' => 'john@test.com',
            'phone' => '123',
            'address' => 'Test Address',
        ]);

        $business = Business::create([
            'mother_business_id' => $mother->id,
            'name' => 'Test Child Shop',
            'registration_number' => 'CB-202',
            'contact_person' => 'Shop Manager',
            'phone' => '1234',
            'email' => 'shop@test.com',
            'address' => 'Shop Address',
        ]);

        $type = DocumentType::where('name', 'Trade License')->first();

        // 1. Expired Document
        $expiredDoc = BusinessDocument::create([
            'business_id' => $business->id,
            'document_type_id' => $type->id,
            'title' => 'Expired Doc Test',
            'document_number' => 'EX-101',
            'issue_date' => Carbon::now()->subMonths(6),
            'expiry_date' => Carbon::now()->subDays(10), // Passed
            'file_path' => 'documents/test.pdf',
        ]);
        $this->assertEquals('expired', $expiredDoc->status);

        // 2. Expiring Soon Document (within 30 days)
        $expiringDoc = BusinessDocument::create([
            'business_id' => $business->id,
            'document_type_id' => $type->id,
            'title' => 'Expiring Soon Doc Test',
            'document_number' => 'EXP-102',
            'issue_date' => Carbon::now()->subMonths(3),
            'expiry_date' => Carbon::now()->addDays(15), // Within 30 days
            'file_path' => 'documents/test.pdf',
        ]);
        $this->assertEquals('expiring_soon', $expiringDoc->status);

        // 3. Active Document (future, not within 30 days)
        $activeDoc = BusinessDocument::create([
            'business_id' => $business->id,
            'document_type_id' => $type->id,
            'title' => 'Active Doc Test',
            'document_number' => 'ACT-103',
            'issue_date' => Carbon::now(),
            'expiry_date' => Carbon::now()->addMonths(6), // Future
            'file_path' => 'documents/test.pdf',
        ]);
        $this->assertEquals('active', $activeDoc->status);
    }

    /**
     * Test authentication and business authorization security middleware.
     */
    public function test_user_cannot_access_foreign_mother_business_data(): void
    {
        // Setup User A and Mother Business A
        $motherA = MotherBusiness::create([
            'name' => 'Mother Company A',
            'registration_number' => 'MB-A',
            'business_type' => 'Retail',
            'owner_name' => 'A',
            'contact_person' => 'A',
            'email' => 'a@test.com',
            'phone' => '123',
            'address' => 'Address A',
        ]);
        $userA = User::create([
            'name' => 'Admin A',
            'email' => 'admina@test.com',
            'password' => bcrypt('password123'),
            'role' => 'business_admin',
            'mother_business_id' => $motherA->id,
        ]);
        $businessA = Business::create([
            'mother_business_id' => $motherA->id,
            'name' => 'Child A',
            'registration_number' => 'CB-A',
            'contact_person' => 'Manager A',
            'phone' => '123',
            'email' => 'a@test.com',
            'address' => 'Address A',
        ]);

        // Setup User B and Mother Business B
        $motherB = MotherBusiness::create([
            'name' => 'Mother Company B',
            'registration_number' => 'MB-B',
            'business_type' => 'Retail',
            'owner_name' => 'B',
            'contact_person' => 'B',
            'email' => 'b@test.com',
            'phone' => '456',
            'address' => 'Address B',
        ]);
        $userB = User::create([
            'name' => 'Admin B',
            'email' => 'adminb@test.com',
            'password' => bcrypt('password123'),
            'role' => 'business_admin',
            'mother_business_id' => $motherB->id,
        ]);
        $businessB = Business::create([
            'mother_business_id' => $motherB->id,
            'name' => 'Child B',
            'registration_number' => 'CB-B',
            'contact_person' => 'Manager B',
            'phone' => '456',
            'email' => 'b@test.com',
            'address' => 'Address B',
        ]);

        $type = DocumentType::where('name', 'Trade License')->first();
        $docB = BusinessDocument::create([
            'business_id' => $businessB->id,
            'document_type_id' => $type->id,
            'title' => 'Secret Doc B',
            'document_number' => 'SEC-B',
            'issue_date' => Carbon::now(),
            'expiry_date' => Carbon::now()->addMonths(6),
            'file_path' => 'documents/b.pdf',
        ]);

        // Act as User A: Try to view Child Business B (Should block with 403)
        $this->actingAs($userA)
            ->get(route('businesses.show', $businessB->id))
            ->assertStatus(403);

        // Act as User A: Try to edit Child Business B (Should block with 403)
        $this->actingAs($userA)
            ->get(route('businesses.edit', $businessB->id))
            ->assertStatus(403);

        // Act as User A: Try to view Document B (Should block with 403)
        $this->actingAs($userA)
            ->get(route('documents.show', $docB->id))
            ->assertStatus(403);

        // Act as User A: Try to download Document B (Should block with 403)
        $this->actingAs($userA)
            ->get(route('documents.download', $docB->id))
            ->assertStatus(403);

        // Act as User A: Try to view Mother Business B (Should block with 403)
        $this->actingAs($userA)
            ->get(route('mother-businesses.show', $motherB->id))
            ->assertStatus(403);

        // Act as User B: Try to view child Business B (Should succeed 200)
        $this->actingAs($userB)
            ->get(route('businesses.show', $businessB->id))
            ->assertStatus(200);

        // Act as User B: Try to view Document B (Should succeed 200)
        $this->actingAs($userB)
            ->get(route('documents.show', $docB->id))
            ->assertStatus(200);
    }

    /**
     * Test that staff users are blocked from all write/modification actions.
     */
    public function test_staff_user_cannot_perform_write_operations(): void
    {
        $mother = MotherBusiness::create([
            'name' => 'Corporate Corp',
            'registration_number' => 'REG-1234',
            'business_type' => 'Retail',
            'owner_name' => 'Owner Name',
            'contact_person' => 'Contact Person',
            'email' => 'corporate@corp.com',
            'phone' => '1234567890',
            'address' => 'Corporate Address',
        ]);

        $business = Business::create([
            'mother_business_id' => $mother->id,
            'name' => 'Store 1',
            'registration_number' => 'REG-STORE-1',
            'contact_person' => 'Manager 1',
            'phone' => '123456',
            'email' => 'store1@corp.com',
            'address' => 'Store 1 Address',
        ]);

        $staff = User::create([
            'name' => 'Staff Member',
            'email' => 'staff@corp.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
            'mother_business_id' => $mother->id,
        ]);

        $type = DocumentType::where('name', 'Trade License')->first();
        $document = BusinessDocument::create([
            'business_id' => $business->id,
            'document_type_id' => $type->id,
            'title' => 'Trade License 2026',
            'document_number' => 'TL-2026',
            'issue_date' => Carbon::now(),
            'expiry_date' => Carbon::now()->addMonths(6),
            'file_path' => 'documents/test.pdf',
        ]);

        // Act as Staff
        $this->actingAs($staff);

        // 1. Mother Business CRUD gates
        $this->get(route('mother-businesses.create'))->assertStatus(403);
        $this->post(route('mother-businesses.store'), [])->assertStatus(403);
        $this->get(route('mother-businesses.edit', $mother->id))->assertStatus(403);
        $this->put(route('mother-businesses.update', $mother->id), [])->assertStatus(403);
        $this->delete(route('mother-businesses.destroy', $mother->id))->assertStatus(403);

        // 2. Child Business CRUD gates
        $this->get(route('businesses.create'))->assertStatus(403);
        $this->post(route('businesses.store'), [])->assertStatus(403);
        $this->get(route('businesses.edit', $business->id))->assertStatus(403);
        $this->put(route('businesses.update', $business->id), [])->assertStatus(403);
        $this->delete(route('businesses.destroy', $business->id))->assertStatus(403);

        // 3. Document CRUD gates
        $this->get(route('documents.create'))->assertStatus(403);
        $this->post(route('documents.store'), [])->assertStatus(403);
        $this->get(route('documents.edit', $document->id))->assertStatus(403);
        $this->put(route('documents.update', $document->id), [])->assertStatus(403);
        $this->delete(route('documents.destroy', $document->id))->assertStatus(403);

        // 4. Staff Manager CRUD gates
        $this->post(route('settings.staff.store'), [])->assertStatus(403);
        $this->get(route('settings.staff.edit', $staff->id))->assertStatus(403);
        $this->put(route('settings.staff.update', $staff->id), [])->assertStatus(403);
        $this->delete(route('settings.staff.destroy', $staff->id))->assertStatus(403);
    }
}
