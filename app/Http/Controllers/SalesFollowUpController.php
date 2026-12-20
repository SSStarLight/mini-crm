<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SalesFollowUpController extends Controller
{
    public function index(): View
    {
        $followups = FollowUp::with(['lead.contact'])
            ->whereHas('lead', fn ($query) => $query->where('assigned_sales_id', auth()->id()))
            ->latest('activity_datetime')
            ->paginate(12);

        return view('sales.followups.index', compact('followups'));
    }

    public function create(Request $request): View
    {
        $leads = Lead::with('contact')
            ->where('assigned_sales_id', auth()->id())
            ->latest()
            ->get();
        $selectedLeadId = Lead::where('assigned_sales_id', auth()->id())
            ->whereKey($request->query('lead_id'))
            ->value('lead_id');

        return view('sales.followups.form', compact('leads', 'selectedLeadId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lead_id' => ['required', 'exists:leads,lead_id'],
            'activity_datetime' => ['required', 'date'],
            'channel' => ['required', 'in:Phone,WhatsApp,Email,Meeting'],
            'activity_summary' => ['required', 'string', 'max:5000'],
            'followup_result' => ['nullable', 'string', 'max:5000'],
            'next_action' => ['nullable', 'string', 'max:5000'],
            'next_followup_at' => ['nullable', 'date', 'after_or_equal:activity_datetime'],
        ]);

        Lead::where('assigned_sales_id', auth()->id())->findOrFail($data['lead_id']);

        FollowUp::create([
            ...$data,
            'created_by' => auth()->id(),
            'created_at' => now(),
        ]);

        return redirect()->route('sales.followups.index')->with('success', 'Aktivitas follow-up berhasil disimpan.');
    }
}
