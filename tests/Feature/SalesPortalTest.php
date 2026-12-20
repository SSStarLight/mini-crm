<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SalesPortalTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_and_sales_have_separate_dashboards_and_shared_allowed_crm_routes(): void
    {
        $sales = $this->createUser('Sales', 'sales-one');
        $admin = $this->createUser('Admin', 'admin-one');

        $this->get(route('leads.index'))->assertRedirectToRoute('login');

        $this->post(route('login.post'), [
            'username' => $sales->username,
            'password' => 'password-123',
        ])->assertSessionHasErrors('username');

        $this->post(route('sales.login.post'), [
            'username' => $sales->username,
            'password' => 'password-123',
        ])->assertRedirectToRoute('sales.dashboard');

        $this->get(route('sales.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.index')
            ->assertSee('Dashboard')
            ->assertSee('Seluruh data pelanggan')
            ->assertSee(route('leads.index'))
            ->assertDontSee('Pengguna');

        $this->get(route('leads.index'))->assertOk();
        $this->get(route('pipeline.index'))->assertOk();
        $this->get(route('followups.index'))->assertOk();
        $this->get(route('contacts.index'))->assertOk();
        $this->get(route('reports.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
        $this->get('/sales/customers')->assertNotFound();
        $this->get('/sales/profile')->assertNotFound();
        $this->get(route('admin.dashboard'))->assertForbidden();

        $this->post(route('logout'));
        $this->post(route('login.post'), [
            'username' => $admin->username,
            'password' => 'password-123',
        ])->assertRedirectToRoute('admin.dashboard');

        $this->get(route('sales.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('leads.index'))->assertOk();
    }

    public function test_admin_and_sales_dashboard_show_the_same_global_crm_data(): void
    {
        $firstSales = $this->createUser('Sales', 'sales-first');
        $secondSales = $this->createUser('Sales', 'sales-second');
        $wonLead = $this->createLead($firstSales);
        $wonLead->update(['pipeline_status' => 'Won', 'closed_at' => now()]);
        $wonLead->contact()->update(['lifecycle_status' => 'Customer']);
        $otherLead = $this->createLead($secondSales);
        $followup = $this->createFollowUp($otherLead, $secondSales);
        $admin = $this->createUser('Admin', 'admin-one');

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalLeads', 2)
            ->assertViewHas('totalContacts', 2)
            ->assertViewHas('won', 1)
            ->assertSee($followup->activity_summary);

        $this->actingAs($firstSales)->get(route('sales.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.index')
            ->assertViewHas('totalLeads', 2)
            ->assertViewHas('totalContacts', 2)
            ->assertViewHas('won', 1)
            ->assertSee($followup->activity_summary);
    }

    public function test_sales_can_create_edit_search_and_delete_leads_in_the_shared_crm(): void
    {
        $sales = $this->createUser('Sales', 'sales-one');
        $otherSales = $this->createUser('Sales', 'sales-two');
        $otherLead = $this->createLead($otherSales);
        $this->actingAs($sales);

        $this->post(route('leads.store'), [
            'contact_person' => 'Dina Pelanggan',
            'company_name' => 'PT Contoh',
            'email' => 'dina@example.test',
            'phone' => '08123456789',
            'contact_type' => 'Company',
            'lead_title' => 'Implementasi Mini CRM',
            'requirement' => 'Membutuhkan demo produk.',
            'priority' => 'Medium',
            'pipeline_status' => 'New',
            'assigned_sales_id' => $otherSales->id,
        ])->assertRedirectToRoute('leads.index');

        $contact = Contact::where('contact_person', 'Dina Pelanggan')->firstOrFail();
        $createdLead = Lead::where('lead_title', 'Implementasi Mini CRM')->firstOrFail();

        $this->assertDatabaseHas('contacts', [
            'contact_id' => $contact->contact_id,
            'contact_person' => 'Dina Pelanggan',
            'assigned_sales_id' => $sales->id,
        ]);
        $this->assertDatabaseHas('leads', [
            'lead_id' => $createdLead->lead_id,
            'lead_title' => 'Implementasi Mini CRM',
            'assigned_sales_id' => $sales->id,
        ]);
        $this->assertStringStartsWith('LD-', $createdLead->lead_code);

        $this->get(route('leads.index', ['q' => 'PT Contoh', 'status' => 'New']))
            ->assertOk()
            ->assertSee('Dina Pelanggan')
            ->assertSee('Implementasi Mini CRM');

        $this->put(route('leads.update', $otherLead), [
            'contact_person' => 'Dina P.',
            'company_name' => 'PT Contoh Baru',
            'email' => 'dina@example.test',
            'phone' => '08123456789',
            'contact_type' => 'Company',
            'lead_title' => 'Peluang bersama',
            'requirement' => 'Catatan terbaru.',
            'priority' => 'High',
            'pipeline_status' => 'Contacted',
            'assigned_sales_id' => $sales->id,
        ])->assertRedirectToRoute('leads.index');

        $this->assertDatabaseHas('leads', [
            'lead_id' => $otherLead->lead_id,
            'lead_title' => 'Peluang bersama',
            'assigned_sales_id' => $otherSales->id,
        ]);
        $this->assertDatabaseHas('contacts', [
            'contact_id' => $otherLead->contact_id,
            'contact_person' => 'Dina P.',
            'company_name' => 'PT Contoh Baru',
        ]);

        $this->delete(route('leads.destroy', $createdLead))
            ->assertRedirect(route('leads.index', ['q' => 'PT Contoh', 'status' => 'New']));

        $this->assertDatabaseMissing('leads', ['lead_id' => $createdLead->lead_id]);
        $this->assertDatabaseHas('contacts', ['contact_id' => $contact->contact_id]);
    }

    public function test_sales_can_manage_only_contacts_assigned_to_them(): void
    {
        $sales = $this->createUser('Sales', 'sales-one');
        $otherSales = $this->createUser('Sales', 'sales-two');

        $ownContact = Contact::create([
            'contact_code' => 'CT-OWN001',
            'contact_type' => 'Individual',
            'contact_person' => 'Kontak Milik Sales',
            'email' => 'own@example.test',
            'lifecycle_status' => 'Prospect',
            'assigned_sales_id' => $sales->id,
        ]);
        $otherContact = Contact::create([
            'contact_code' => 'CT-OTHER001',
            'contact_type' => 'Individual',
            'contact_person' => 'Kontak Sales Lain',
            'email' => 'other@example.test',
            'lifecycle_status' => 'Prospect',
            'assigned_sales_id' => $otherSales->id,
        ]);

        $this->actingAs($sales);

        $this->get(route('contacts.index'))
            ->assertOk()
            ->assertSee('Kontak Milik Sales')
            ->assertDontSee('Kontak Sales Lain');

        $this->post(route('contacts.store'), [
            'contact_type' => 'Company',
            'company_name' => 'PT Kontak Baru',
            'contact_person' => 'Budi Baru',
            'email' => 'budi@example.test',
            'lifecycle_status' => 'Prospect',
            'assigned_sales_id' => $otherSales->id,
        ])
            ->assertRedirectToRoute('contacts.index');

        $createdContact = Contact::where('contact_person', 'Budi Baru')->firstOrFail();
        $this->assertDatabaseHas('contacts', [
            'contact_id' => $createdContact->contact_id,
            'assigned_sales_id' => $sales->id,
        ]);

        $this->put(route('contacts.update', $ownContact), [
            'contact_type' => 'Individual',
            'contact_person' => 'Kontak Milik Sales Diperbarui',
            'email' => 'own-updated@example.test',
            'lifecycle_status' => 'Customer',
            'assigned_sales_id' => $otherSales->id,
        ])
            ->assertRedirectToRoute('contacts.index');

        $this->assertDatabaseHas('contacts', [
            'contact_id' => $ownContact->contact_id,
            'contact_person' => 'Kontak Milik Sales Diperbarui',
            'assigned_sales_id' => $sales->id,
        ]);

        $this->get(route('contacts.edit', $otherContact))->assertForbidden();
        $this->put(route('contacts.update', $otherContact), [
            'contact_type' => 'Individual',
            'contact_person' => 'Tidak Boleh Diubah',
            'lifecycle_status' => 'Prospect',
        ])
            ->assertForbidden();

        $this->delete(route('contacts.destroy', $ownContact))
            ->assertRedirect();

        $this->assertModelMissing($ownContact);
    }

    public function test_sales_can_change_pipeline_status_for_any_shared_lead(): void
    {
        $sales = $this->createUser('Sales', 'sales-one');
        $otherSales = $this->createUser('Sales', 'sales-two');
        $lead = $this->createLead($otherSales);

        $this->actingAs($sales)
            ->get(route('pipeline.index'))
            ->assertOk()
            ->assertSee($lead->lead_title);

        $this->patch(route('pipeline.update', $lead), ['pipeline_status' => 'Won'])
            ->assertRedirectToRoute('pipeline.index');

        $this->assertDatabaseHas('leads', [
            'lead_id' => $lead->lead_id,
            'pipeline_status' => 'Won',
        ]);
        $this->assertSame('Customer', $lead->contact->fresh()->lifecycle_status);
    }

    public function test_pipeline_keeps_the_original_close_date_when_status_is_unchanged(): void
    {
        $sales = $this->createUser('Sales', 'sales-one');
        $lead = $this->createLead($sales);
        $closedAt = now()->subDays(3);
        $lead->update([
            'pipeline_status' => 'Won',
            'closed_at' => $closedAt,
        ]);

        $this->actingAs($sales)
            ->patch(route('pipeline.update', $lead), ['pipeline_status' => 'Won'])
            ->assertRedirectToRoute('pipeline.index');

        $this->assertSame(
            $closedAt->format('Y-m-d H:i:s'),
            $lead->fresh()->closed_at->format('Y-m-d H:i:s'),
        );
    }

    public function test_sales_can_record_followups_for_any_lead_and_admin_can_see_them(): void
    {
        $sales = $this->createUser('Sales', 'sales-one');
        $otherSales = $this->createUser('Sales', 'sales-two');
        $lead = $this->createLead($otherSales);

        $this->actingAs($sales)
            ->post(route('followups.store'), [
                'lead_id' => $lead->lead_id,
                'activity_datetime' => now()->format('Y-m-d H:i:s'),
                'channel' => 'WhatsApp',
                'activity_summary' => 'Mengirim katalog produk.',
                'followup_result' => 'Pelanggan meminta proposal.',
                'next_action' => 'Kirim proposal',
                'next_followup_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirectToRoute('followups.index');

        $this->assertDatabaseHas('follow_ups', [
            'lead_id' => $lead->lead_id,
            'created_by' => $sales->id,
            'channel' => 'WhatsApp',
            'activity_summary' => 'Mengirim katalog produk.',
        ]);

        $this->get(route('followups.index'))
            ->assertOk()
            ->assertSee('Mengirim katalog produk.')
            ->assertSee('Pelanggan meminta proposal.');

        $admin = $this->createUser('Admin', 'admin-one');
        $this->actingAs($admin)
            ->get(route('followups.index'))
            ->assertOk()
            ->assertSee('Mengirim katalog produk.');

        $this->get(route('admin.sales.show', $sales))
            ->assertOk()
            ->assertSee('Mengirim katalog produk.');
        $this->get(route('admin.sales.show', $otherSales))
            ->assertOk()
            ->assertDontSee('Mengirim katalog produk.');

        $this->get(route('admin.sales.index'))
            ->assertOk()
            ->assertViewHas('isSalesMonitoring', true)
            ->assertViewHas('users', function ($users) use ($sales): bool {
                $salesRecord = collect($users->items())->firstWhere('id', $sales->id);

                return $users->total() === 2
                    && $salesRecord?->followups_count === 1;
            })
            ->assertSee($sales->full_name)
            ->assertSee($otherSales->full_name)
            ->assertDontSee('admin-one@example.test');
    }

    public function test_admin_created_sales_account_can_log_in_and_use_the_shared_dashboard(): void
    {
        $admin = $this->createUser('Admin', 'admin-one');

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'full_name' => 'Sales Baru',
                'username' => 'sales-new',
                'email' => 'sales-new@example.test',
                'password' => 'sales-password',
                'role' => 'Sales',
                'account_status' => true,
            ])
            ->assertRedirectToRoute('users.index');

        $this->post(route('logout'));
        $this->post(route('sales.login.post'), [
            'username' => 'sales-new',
            'password' => 'sales-password',
        ])->assertRedirectToRoute('sales.dashboard');

        $this->get(route('sales.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.index')
            ->assertSee('Dashboard')
            ->assertDontSee('Pengguna');
    }

    public function test_admin_can_reset_sales_password_and_deactivate_the_account(): void
    {
        $admin = $this->createUser('Admin', 'admin-one');
        $sales = $this->createUser('Sales', 'sales-one');

        $this->actingAs($admin)
            ->put(route('users.update', $sales), [
                'full_name' => $sales->full_name,
                'username' => $sales->username,
                'email' => $sales->email,
                'password' => 'reset-password-123',
                'role' => 'Sales',
                'account_status' => true,
            ])
            ->assertRedirectToRoute('users.index');

        $this->post(route('logout'));
        $this->post(route('sales.login.post'), [
            'username' => $sales->username,
            'password' => 'reset-password-123',
        ])->assertRedirectToRoute('sales.dashboard');

        $this->post(route('logout'));
        $this->post(route('login.post'), [
            'username' => $admin->username,
            'password' => 'password-123',
        ])->assertRedirectToRoute('admin.dashboard');

        $this->put(route('users.update', $sales), [
            'full_name' => $sales->full_name,
            'username' => $sales->username,
            'email' => $sales->email,
            'password' => '',
            'role' => 'Sales',
            'account_status' => false,
        ])->assertRedirectToRoute('users.index');

        $this->post(route('logout'));
        $this->post(route('sales.login.post'), [
            'username' => $sales->username,
            'password' => 'reset-password-123',
        ])->assertSessionHasErrors('username');
    }

    public function test_admin_can_see_all_sales_leads_and_followups(): void
    {
        $firstSales = $this->createUser('Sales', 'sales-first');
        $secondSales = $this->createUser('Sales', 'sales-second');
        $firstLead = $this->createLead($firstSales);
        $secondLead = $this->createLead($secondSales);
        $firstFollowUp = $this->createFollowUp($firstLead, $firstSales);
        $secondFollowUp = $this->createFollowUp($secondLead, $secondSales);
        $admin = $this->createUser('Admin', 'admin-one');

        $this->actingAs($admin)
            ->get(route('leads.index'))
            ->assertOk()
            ->assertSee($firstLead->lead_title)
            ->assertSee($secondLead->lead_title);

        $this->get(route('followups.index'))
            ->assertOk()
            ->assertSee($firstFollowUp->activity_summary)
            ->assertSee($secondFollowUp->activity_summary);
    }

    public function test_deactivated_sales_account_cannot_log_in_or_use_shared_routes(): void
    {
        $sales = $this->createUser('Sales', 'sales-disabled');
        $sales->update(['account_status' => false]);

        $this->post(route('sales.login.post'), [
            'username' => $sales->username,
            'password' => 'password-123',
        ])->assertSessionHasErrors('username');

        $this->actingAs($sales)
            ->get(route('sales.dashboard'))
            ->assertForbidden();
        $this->get(route('leads.index'))->assertForbidden();
    }

    private function createUser(string $role, string $username): User
    {
        return User::create([
            'full_name' => ucfirst($username),
            'username' => $username,
            'email' => $username.'@example.test',
            'password_hash' => 'password-123',
            'role' => $role,
            'account_status' => true,
        ]);
    }

    private function createLead(User $sales): Lead
    {
        $code = strtoupper(Str::random(8));
        $contact = Contact::create([
            'contact_code' => 'CT-'.$code,
            'contact_type' => 'Individual',
            'contact_person' => 'Dina Contoh',
            'company_name' => 'PT Contoh',
            'email' => 'dina@example.test',
            'phone' => '08123456789',
            'lifecycle_status' => 'Prospect',
            'assigned_sales_id' => $sales->id,
        ]);

        return Lead::create([
            'lead_code' => 'LD-'.$code,
            'contact_id' => $contact->contact_id,
            'lead_title' => 'Lead '.$sales->username.' '.$code,
            'priority' => 'Medium',
            'pipeline_status' => 'New',
            'assigned_sales_id' => $sales->id,
        ]);
    }

    private function createFollowUp(Lead $lead, User $sales): FollowUp
    {
        return FollowUp::create([
            'lead_id' => $lead->lead_id,
            'activity_datetime' => now(),
            'channel' => 'Phone',
            'activity_summary' => 'Follow-up privat '.$sales->username,
            'created_by' => $sales->id,
            'created_at' => now(),
        ]);
    }
}
