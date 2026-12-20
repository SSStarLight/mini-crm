<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    private const LEAD_FIELDS = [
        'lead_title',
        'product_or_service',
        'requirement',
        'lead_source',
        'estimated_value',
        'priority',
        'pipeline_status',
        'expected_close_date',
        'lost_reason',
    ];

    public function index(Request $request): View
    {
        $leads = Lead::with(['contact', 'sales'])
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

        return view('leads.index', compact('leads'));
    }

    public function create(): View
    {
        return view('leads.form', [
            'lead' => new Lead,
            'contact' => new Contact,
            'contacts' => Contact::query()->orderBy('contact_person')->get(),
            'sales' => User::where('role', 'Sales')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $leadData = Arr::only($data, self::LEAD_FIELDS);
        $leadData['lead_code'] = 'LD-'.Str::upper(Str::random(8));

        if ($request->user()->role === 'Sales') {
            DB::transaction(function () use ($data, $leadData, $request): void {
                $contact = Contact::create([
                    'contact_code' => 'CT-'.Str::upper(Str::random(8)),
                    'contact_type' => $data['contact_type'],
                    'company_name' => $data['company_name'] ?? null,
                    'contact_person' => $data['contact_person'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'lifecycle_status' => 'Prospect',
                    'assigned_sales_id' => $request->user()->id,
                    'notes' => $data['requirement'] ?? null,
                ]);

                Lead::create([
                    ...$leadData,
                    'contact_id' => $contact->contact_id,
                    'assigned_sales_id' => $request->user()->id,
                ]);
            });
        } else {
            Lead::create([
                ...$leadData,
                'contact_id' => $data['contact_id'],
                'assigned_sales_id' => $data['assigned_sales_id'] ?? null,
            ]);
        }

        return redirect()->route('leads.index')->with('success', 'Lead berhasil ditambahkan.');
    }

    public function edit(Lead $lead): View
    {
        return view('leads.form', [
            'lead' => $lead->load('contact'),
            'contact' => $lead->contact,
            'contacts' => Contact::query()->orderBy('contact_person')->get(),
            'sales' => User::where('role', 'Sales')->get(),
        ]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $this->validated($request);
        $leadData = Arr::only($data, self::LEAD_FIELDS);
        $leadData['closed_at'] = in_array($data['pipeline_status'], ['Won', 'Lost'], true)
            ? ($lead->closed_at ?? now())
            : null;

        DB::transaction(function () use ($data, $lead, $leadData, $request): void {
            if ($request->user()->role === 'Sales') {
                $lead->contact()->update([
                    'contact_type' => $data['contact_type'],
                    'company_name' => $data['company_name'] ?? null,
                    'contact_person' => $data['contact_person'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'notes' => $data['requirement'] ?? null,
                ]);

                $leadData['contact_id'] = $lead->contact_id;
                $leadData['assigned_sales_id'] = $lead->assigned_sales_id;
            } else {
                $leadData['contact_id'] = $data['contact_id'];
                $leadData['assigned_sales_id'] = $data['assigned_sales_id'] ?? null;
            }

            $lead->update($leadData);

            if ($lead->pipeline_status === 'Won') {
                $lead->contact()->update(['lifecycle_status' => 'Customer']);
            }
        });

        return redirect()->route('leads.index')->with('success', 'Lead diperbarui.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return back()->with('success', 'Lead dihapus.');
    }

    private function validated(Request $request): array
    {
        $rules = [
            'lead_title' => ['required', 'string', 'max:150'],
            'product_or_service' => ['nullable', 'string', 'max:150'],
            'requirement' => ['nullable', 'string'],
            'lead_source' => ['nullable', 'string', 'max:100'],
            'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'priority' => ['required', 'in:Low,Medium,High'],
            'pipeline_status' => ['required', 'in:New,Contacted,Qualified,Won,Lost'],
            'expected_close_date' => ['nullable', 'date'],
            'lost_reason' => ['nullable', 'string'],
        ];

        if ($request->user()->role === 'Sales') {
            $rules = [
                'contact_person' => ['required', 'string', 'max:150'],
                'company_name' => ['nullable', 'string', 'max:150'],
                'email' => ['nullable', 'email', 'max:150'],
                'phone' => ['nullable', 'string', 'max:30'],
                'contact_type' => ['required', 'in:Individual,Company'],
                ...$rules,
            ];
        } else {
            $rules['contact_id'] = ['required', 'exists:contacts,contact_id'];
            $rules['assigned_sales_id'] = ['nullable', 'exists:users,id'];
        }

        return $request->validate($rules);
    }
}
