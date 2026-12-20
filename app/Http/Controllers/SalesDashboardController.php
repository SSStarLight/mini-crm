<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Contracts\View\View;

class SalesDashboardController extends Controller
{
    public function index(): View
    {
        $sales = auth()->user();
        $leads = Lead::where('assigned_sales_id', $sales->id);
        $pipeline = (clone $leads)
            ->selectRaw('pipeline_status, COUNT(*) total')
            ->groupBy('pipeline_status')
            ->pluck('total', 'pipeline_status');
        $firstMonth = now()->startOfMonth()->subMonths(5);
        $wonLeads = (clone $leads)
            ->where('pipeline_status', 'Won')
            ->whereBetween('closed_at', [$firstMonth, now()->endOfMonth()])
            ->get(['closed_at', 'estimated_value'])
            ->groupBy(fn (Lead $lead): string => $lead->closed_at->format('Y-m'));
        $salesTrend = collect(range(5, 0))->map(function (int $monthsAgo) use ($firstMonth, $wonLeads): array {
            $month = $firstMonth->copy()->addMonths(5 - $monthsAgo);
            $monthLeads = $wonLeads->get($month->format('Y-m'), collect());

            return [
                'label' => $month->translatedFormat('M'),
                'total' => $monthLeads->count(),
                'value' => (float) $monthLeads->sum('estimated_value'),
            ];
        });

        return view('sales.dashboard', [
            'totalLeads' => (clone $leads)->count(),
            'pipeline' => $pipeline,
            'inProgress' => ($pipeline['Contacted'] ?? 0) + ($pipeline['Qualified'] ?? 0),
            'totalCustomers' => Contact::where('assigned_sales_id', $sales->id)
                ->where('lifecycle_status', 'Customer')
                ->count(),
            'salesTrend' => $salesTrend,
            'followups' => FollowUp::with('lead.contact')
                ->whereHas('lead', fn ($query) => $query->where('assigned_sales_id', $sales->id))
                ->latest('activity_datetime')
                ->take(6)
                ->get(),
            'recentLeads' => (clone $leads)->with('contact')->latest()->take(6)->get(),
        ]);
    }
}
