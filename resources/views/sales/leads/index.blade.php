@extends('layouts.sales')

@section('title', 'Lead Saya')
@section('page-heading', 'Lead Saya')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">PROSPEK SAYA</span><h2>Kelola Lead</h2><p>Lead dan kontak yang ditangani oleh akun Anda.</p></div>
        <a class="sales-button sales-button-primary" href="{{ route('sales.leads.create') }}">＋ Tambah Lead</a>
    </div>

    <form class="sales-filter" method="GET" action="{{ route('sales.leads.index') }}">
        <label class="sr-only" for="sales-lead-search">Cari Lead</label>
        <input id="sales-lead-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, perusahaan, atau kode Lead">
        <label class="sr-only" for="sales-lead-status">Filter status</label>
        <select id="sales-lead-status" name="status">
            <option value="">Semua status</option>
            @foreach(['New', 'Contacted', 'Qualified', 'Won', 'Lost'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button class="sales-button" type="submit">Cari / Filter</button>
    </form>

    <section class="sales-panel sales-table-panel">
        <div class="sales-panel-heading"><div><span class="sales-kicker">DATA PENJUALAN</span><h2>{{ $leads->total() }} Lead</h2></div></div>
        <div class="table-wrap">
            <table class="resource-table">
                <thead><tr><th>Lead</th><th>Perusahaan / Kontak</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td><span class="table-primary-text">{{ $lead->lead_title }}</span><small>{{ $lead->lead_code }}</small></td>
                            <td><span class="table-primary-text">{{ $lead->contact?->company_name ?: $lead->contact?->contact_person }}</span><small>{{ $lead->contact?->contact_person }} · {{ $lead->contact?->email ?: 'Tanpa email' }}</small></td>
                            <td><span class="status-pill pipeline-{{ strtolower($lead->pipeline_status) }}">{{ $lead->pipeline_status }}</span></td>
                            <td>{{ $lead->created_at?->format('d M Y') }}</td>
                            <td><div class="table-actions">
                                <a class="action-edit" href="{{ route('sales.leads.show', $lead) }}">Detail</a>
                                <a class="action-edit" href="{{ route('sales.leads.edit', $lead) }}">Edit</a>
                                <form method="POST" action="{{ route('sales.leads.destroy', $lead) }}" onsubmit="return confirm('Hapus Lead ini?')">
                                    @csrf @method('DELETE')
                                    <button class="action-delete" type="submit">Hapus</button>
                                </form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="resource-empty"><strong>Belum ada Lead</strong><p>Tambahkan prospek pertama untuk mulai mengisi pipeline Anda.</p><a class="sales-button sales-button-primary" href="{{ route('sales.leads.create') }}">Tambah Lead</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="resource-pagination">{{ $leads->links() }}</div>
    </section>
@endsection
