@extends('layouts.sales')

@section('title', 'Follow-up')
@section('page-heading', 'Follow-up Saya')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">HUBUNGAN PELANGGAN</span><h2>Riwayat Follow-up</h2><p>Aktivitas pada Lead yang ditangani oleh Anda.</p></div>
        <a class="sales-button sales-button-primary" href="{{ route('sales.followups.create') }}">＋ Catat Aktivitas</a>
    </div>
    <section class="sales-panel sales-table-panel">
        <div class="table-wrap">
            <table class="resource-table">
                <thead><tr><th>Tanggal</th><th>Lead / Kontak</th><th>Channel</th><th>Ringkasan</th><th>Hasil / Jadwal Berikutnya</th></tr></thead>
                <tbody>
                    @forelse($followups as $followup)
                        <tr>
                            <td><span class="table-primary-text">{{ $followup->activity_datetime?->format('d M Y') }}</span><small>{{ $followup->activity_datetime?->format('H:i') }}</small></td>
                            <td><a class="table-primary-text" href="{{ route('sales.leads.show', $followup->lead) }}">{{ $followup->lead?->lead_title }}</a><small>{{ $followup->lead?->contact?->contact_person }}</small></td>
                            <td><span class="status-pill channel-pill">{{ $followup->channel }}</span></td>
                            <td class="table-description">{{ $followup->activity_summary }}</td>
                            <td>{{ $followup->followup_result ?: '—' }}<small>{{ $followup->next_followup_at?->format('d M Y, H:i') ?: 'Belum dijadwalkan' }}</small></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="resource-empty"><strong>Belum ada Follow-up</strong><p>Catat hasil komunikasi pertama Anda.</p><a class="sales-button sales-button-primary" href="{{ route('sales.followups.create') }}">Catat Aktivitas</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="resource-pagination">{{ $followups->links() }}</div>
    </section>
@endsection
