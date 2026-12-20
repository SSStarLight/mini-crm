<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $leads = Lead::query();
        $contacts = Contact::query();
        $followups = FollowUp::with(['lead.contact'])
            ->whereDate('activity_datetime', today());

        $pipeline = (clone $leads)
            ->selectRaw('pipeline_status, COUNT(*) total')
            ->groupBy('pipeline_status')
            ->pluck('total', 'pipeline_status');

        return view('dashboard.index', [
            'totalContacts' => $contacts->count(),
            'totalLeads' => (clone $leads)->count(),
            'won' => $pipeline['Won'] ?? 0,
            'lost' => $pipeline['Lost'] ?? 0,
            'pipeline' => $pipeline,
            'followups' => $followups->latest('activity_datetime')->take(6)->get(),
        ]);
    }
}
