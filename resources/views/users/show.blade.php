@extends('layouts.app')

@section('title', 'Performa Sales')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">PEMANTAUAN TIM</span>
            <h1>{{ $user->full_name }}</h1>
            <p class="muted">{{ $user->username }} · {{ $user->email }} · {{ $user->account_status ? 'Aktif' : 'Nonaktif' }}</p>
        </div>
        <a class="btn" href="{{ route('admin.sales.index') }}">← Kembali ke Pantau Sales</a>
    </div>

    <div class="stats sales-monitoring-stats">
        <div class="stat stat-blue"><div class="stat-top"><span>Total Lead</span><div class="stat-icon">↗</div></div><strong>{{ $user->leads_count }}</strong><small>Semua peluang Sales</small></div>
        <div class="stat stat-green"><div class="stat-top"><span>Lead Won</span><div class="stat-icon">✓</div></div><strong>{{ $user->won_leads_count }}</strong><small>Deal berhasil</small></div>
        <div class="stat stat-red"><div class="stat-top"><span>Lead Lost</span><div class="stat-icon">×</div></div><strong>{{ $user->lost_leads_count }}</strong><small>Deal tidak berlanjut</small></div>
        <div class="stat stat-purple"><div class="stat-top"><span>Customer</span><div class="stat-icon">◉</div></div><strong>{{ $user->customers_count }}</strong><small>Kontak berstatus Customer</small></div>
    </div>

    <section class="panel resource-table-panel">
        <div class="section-heading"><div><h2>Lead Terbaru</h2><p>Pipeline {{ $user->full_name }}</p></div></div>
        <div class="table-wrap">
            <table class="resource-table">
                <thead><tr><th>Lead</th><th>Contact</th><th>Status</th><th>Nilai Estimasi</th></tr></thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr><td><span class="table-primary-text">{{ $lead->lead_title }}</span><small>{{ $lead->lead_code }}</small></td><td>{{ $lead->contact?->contact_person }}</td><td><span class="status-pill pipeline-{{ strtolower($lead->pipeline_status) }}">{{ $lead->pipeline_status }}</span></td><td>Rp {{ number_format($lead->estimated_value, 0, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="table-empty-cell">Sales ini belum memiliki Lead.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel resource-table-panel">
        <div class="section-heading"><div><h2>Aktivitas Follow-up</h2><p>Aktivitas terkini pada Lead Sales ini</p></div></div>
        <div class="table-wrap">
            <table class="resource-table">
                <thead><tr><th>Waktu</th><th>Lead</th><th>Channel</th><th>Ringkasan</th></tr></thead>
                <tbody>
                    @forelse($followups as $followup)
                        <tr><td>{{ $followup->activity_datetime?->format('d M Y, H:i') }}</td><td>{{ $followup->lead?->lead_title }}</td><td>{{ $followup->channel }}</td><td class="table-description">{{ $followup->activity_summary }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="table-empty-cell">Belum ada aktivitas Follow-up.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
