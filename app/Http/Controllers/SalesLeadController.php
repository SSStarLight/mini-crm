<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesLeadController extends Controller
{
    public function index(Request $request): View
    {
        $leads = Lead::with('contact')
            ->where('assigned_sales_id', auth()->id())
            ->when($request->filled('status'), fn ($query) => $query->where('pipeline_status', $request->string('status')->toString()))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = $request->string('q')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('lead_title', 'like', '%'.$search.'%')
                        ->orWhere('lead_code', 'like', '%'.$search.'%')
                        ->orWhereHas('contact', function ($query) use ($search): void {
                            $query->where('contact_person', 'like', '%'.$search.'%')
                                ->orWhere('company_name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sales.leads.index', compact('leads'));
    }

    public function create(): View
    {
        return view('sales.leads.form', ['lead' => new Lead, 'contact' => new Contact]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data): void {
            $salesId = auth()->id();
            $contact = Contact::create([
                'contact_code' => 'CT-'.strtoupper(Str::random(8)),
                'contact_type' => $data['contact_type'],
                'company_name' => $data['company_name'] ?? null,
                'contact_person' => $data['contact_person'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'lifecycle_status' => 'Prospect',
                'assigned_sales_id' => $salesId,
                'notes' => $data['notes'] ?? null,
            ]);

            Lead::create([
                'lead_code' => 'LD-'.strtoupper(Str::random(8)),
                'contact_id' => $contact->contact_id,
                'lead_title' => $data['lead_title'],
                'requirement' => $data['notes'] ?? null,
                'priority' => 'Medium',
                'pipeline_status' => 'New',
                'assigned_sales_id' => $salesId,
            ]);
        });

        return redirect()->route('sales.leads.index')->with('success', 'Lead berhasil ditambahkan.');
    }

    public function show(Lead $lead): View
    {
        $lead = $this->ownedLead($lead);
        $lead->load(['contact', 'followups.creator']);

        return view('sales.leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        $lead = $this->ownedLead($lead);
        $lead->load('contact');

        return view('sales.leads.form', ['lead' => $lead, 'contact' => $lead->contact]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $lead = $this->ownedLead($lead);
        $data = $this->validated($request);

        DB::transaction(function () use ($lead, $data): void {
            $lead->update([
                'lead_title' => $data['lead_title'],
                'requirement' => $data['notes'] ?? null,
            ]);
            $lead->contact()->update([
                'contact_type' => $data['contact_type'],
                'company_name' => $data['company_name'] ?? null,
                'contact_person' => $data['contact_person'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('sales.leads.show', $lead)->with('success', 'Lead berhasil diperbarui.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $this->ownedLead($lead)->delete();

        return redirect()->route('sales.leads.index')->with('success', 'Lead berhasil dihapus.');
    }

    public function convert(Lead $lead): RedirectResponse
    {
        $lead = $this->ownedLead($lead);

        if ($lead->pipeline_status !== 'Won') {
            return back()->with('error', 'Lead harus berstatus Won sebelum dikonversi menjadi Customer.');
        }

        $lead->contact()->update(['lifecycle_status' => 'Customer']);

        return redirect()->route('sales.customers.index')->with('success', 'Lead berhasil dikonversi menjadi Customer.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'contact_person' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'contact_type' => ['required', 'in:Individual,Company'],
            'lead_title' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function ownedLead(Lead $lead): Lead
    {
        abort_unless((int) $lead->assigned_sales_id === (int) auth()->id(), 404);

        return $lead;
    }
}
