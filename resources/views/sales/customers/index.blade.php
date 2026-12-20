@extends('layouts.sales')

@section('title', 'Customer Saya')
@section('page-heading', 'Customer Saya')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">HASIL KONVERSI</span><h2>Customer</h2><p>Kontak Won yang dikonversi dari Lead Anda.</p></div>
        <a class="sales-button" href="{{ route('sales.leads.index') }}">Lihat Lead</a>
    </div>
    <section class="sales-panel sales-table-panel">
        <div class="sales-panel-heading"><div><span class="sales-kicker">PELANGGAN AKTIF</span><h2>{{ $customers->total() }} Customer</h2></div></div>
        <div class="table-wrap">
            <table class="resource-table">
                <thead><tr><th>Customer</th><th>Perusahaan</th><th>Email</th><th>Telepon</th><th>Lead Won Asal</th><th>Dikonversi</th></tr></thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td><span class="table-primary-text">{{ $customer->contact_person }}</span><small>{{ $customer->contact_code }}</small></td>
                            <td>{{ $customer->company_name ?: '—' }}</td>
                            <td>{{ $customer->email ?: '—' }}</td>
                            <td>{{ $customer->phone ?: '—' }}</td>
                            <td>
                                @forelse($customer->leads as $lead)
                                    <a class="action-edit" href="{{ route('sales.leads.show', $lead) }}">{{ $lead->lead_title }}</a>@if(!$loop->last), @endif
                                @empty
                                    —
                                @endforelse
                            </td>
                            <td>{{ $customer->updated_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="resource-empty"><strong>Belum ada Customer</strong><p>Ubah Lead ke Won, lalu konversikan dari detail Lead.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="resource-pagination">{{ $customers->links() }}</div>
    </section>
@endsection
