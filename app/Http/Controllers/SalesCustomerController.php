<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Contracts\View\View;

class SalesCustomerController extends Controller
{
    public function index(): View
    {
        $customers = Contact::with([
            'leads' => fn ($query) => $query
                ->where('assigned_sales_id', auth()->id())
                ->where('pipeline_status', 'Won'),
        ])
            ->where('assigned_sales_id', auth()->id())
            ->where('lifecycle_status', 'Customer')
            ->latest('updated_at')
            ->paginate(12);

        return view('sales.customers.index', compact('customers'));
    }
}
