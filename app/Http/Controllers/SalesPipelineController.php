<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesPipelineController extends Controller
{
    private const STATUSES = ['New', 'Contacted', 'Qualified', 'Won', 'Lost'];

    public function index(): View
    {
        $leads = Lead::with(['contact', 'sales'])
            ->latest()
            ->get()
            ->groupBy('pipeline_status');

        return view('sales.pipeline.index', [
            'statuses' => self::STATUSES,
            'leadsByStatus' => $leads,
        ]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'pipeline_status' => ['required', 'in:'.implode(',', self::STATUSES)],
        ]);
        $status = $data['pipeline_status'];
        $isClosed = in_array($status, ['Won', 'Lost'], true);
        $closedAt = $isClosed
            ? ($lead->pipeline_status === $status ? $lead->closed_at ?? now() : now())
            : null;

        DB::transaction(function () use ($lead, $status, $closedAt): void {
            $lead->update([
                'pipeline_status' => $status,
                'closed_at' => $closedAt,
            ]);

            if ($status === 'Won') {
                $lead->contact()->update(['lifecycle_status' => 'Customer']);
            }
        });

        return redirect()->route('pipeline.index')->with('success', 'Tahapan pipeline berhasil diperbarui.');
    }
}
