<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    public function index(): View
    {
        $followups = FollowUp::with(['lead.contact', 'creator'])
            ->latest('activity_datetime')
            ->paginate(12);

        return view('followups.index', compact('followups'));
    }

    public function create(): View
    {
        $leads = Lead::with('contact')->latest()->get();

        return view('followups.form', compact('leads'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lead_id' => ['required', 'exists:leads,lead_id'],
            'activity_datetime' => ['required', 'date'],
            'channel' => ['required', 'in:Phone,WhatsApp,Email,Meeting'],
            'activity_summary' => ['required', 'string'],
            'followup_result' => ['nullable', 'string'],
            'next_action' => ['nullable', 'string'],
            'next_followup_at' => ['nullable', 'date'],
        ]);
        $data['created_by'] = $request->user()->id;
        $data['created_at'] = now();

        FollowUp::create($data);

        return redirect()->route('followups.index')->with('success', 'Aktivitas follow-up disimpan.');
    }
}
