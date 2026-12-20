@extends('layouts.sales')

@section('title', 'Dashboard Sales')
@section('page-heading', 'Ringkasan Penjualan')

@section('content')
    @php
        $stages = [
            'New' => ['label' => 'Lead Baru', 'color' => '#3b82f6'],
            'Contacted' => ['label' => 'Contacted', 'color' => '#f59e0b'],
            'Qualified' => ['label' => 'Qualified', 'color' => '#8b5cf6'],
            'Won' => ['label' => 'Won', 'color' => '#10b981'],
            'Lost' => ['label' => 'Lost', 'color' => '#ef4444'],
        ];
        $maxPipeline = max(1, (int) collect($pipeline)->max());
    @endphp

    <section class="sales-welcome">
        <div>
            <span>WORKSPACE SAYA</span>
            <h2>Halo, {{ auth()->user()->full_name ?? auth()->user()->username }} 👋</h2>
            <p>Berikut perkembangan Lead dan aktivitas penjualan Anda.</p>
        </div>
        <a class="sales-button sales-button-primary" href="{{ route('sales.leads.create') }}">＋ Tambah Lead</a>
    </section>

    <section class="sales-stat-grid" aria-label="Ringkasan penjualan">
        <article class="sales-stat-card"><span>Total Lead</span><strong>{{ $totalLeads }}</strong><small>Semua peluang Anda</small></article>
        <article class="sales-stat-card"><span>Lead Baru</span><strong>{{ $pipeline['New'] ?? 0 }}</strong><small>Siap ditindaklanjuti</small></article>
        <article class="sales-stat-card"><span>Dalam Proses</span><strong>{{ $inProgress }}</strong><small>Contacted + Qualified</small></article>
        <article class="sales-stat-card"><span>Lead Won</span><strong>{{ $pipeline['Won'] ?? 0 }}</strong><small>Deal berhasil</small></article>
        <article class="sales-stat-card"><span>Lead Lost</span><strong>{{ $pipeline['Lost'] ?? 0 }}</strong><small>Deal tidak berlanjut</small></article>
        <article class="sales-stat-card"><span>Total Customer</span><strong>{{ $totalCustomers }}</strong><small>Hasil konversi Anda</small></article>
    </section>

    <section class="sales-chart-grid">
        <article class="sales-panel">
            <div class="sales-panel-heading">
                <div><span class="sales-kicker">PERFORMA</span><h2>Perkembangan penjualan</h2></div>
                <span class="sales-panel-icon">↗</span>
            </div>
            <p class="sales-helper">Jumlah Lead Won per bulan selama enam bulan terakhir.</p>
            <div class="sales-trend" role="img" aria-label="Grafik jumlah Lead Won per bulan">
                @foreach($salesTrend as $month)
                    <div class="sales-trend-column">
                        <strong>{{ $month['total'] }}</strong>
                        <div class="sales-trend-bar"><span style="height: {{ $month['total'] ? max(8, ($month['total'] / max(1, (int) $salesTrend->max('total'))) * 100) : 0 }}%"></span></div>
                        <small>{{ $month['label'] }}</small>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="sales-panel">
            <div class="sales-panel-heading">
                <div><span class="sales-kicker">PIPELINE</span><h2>Tahapan Lead</h2></div>
                <a class="sales-text-link" href="{{ route('sales.pipeline.index') }}">Buka pipeline →</a>
            </div>
            <div class="sales-pipeline-chart">
                @foreach($stages as $status => $stage)
                    @php $count = $pipeline[$status] ?? 0; @endphp
                    <div class="sales-pipeline-row">
                        <div><span style="--stage-color: {{ $stage['color'] }}"></span>{{ $stage['label'] }}<strong>{{ $count }}</strong></div>
                        <div class="sales-progress"><span style="width: {{ ($count / $maxPipeline) * 100 }}%; background: {{ $stage['color'] }}"></span></div>
                    </div>
                @endforeach
            </div>
        </article>
    </section>

    <section class="sales-dashboard-grid">
        <article class="sales-panel">
            <div class="sales-panel-heading">
                <div><span class="sales-kicker">AKTIVITAS</span><h2>Follow-up terbaru</h2></div>
                <a class="sales-text-link" href="{{ route('sales.followups.index') }}">Lihat semua →</a>
            </div>
            <div class="sales-activity-list">
                @forelse($followups as $followup)
                    <div class="sales-activity">
                        <span class="sales-activity-dot"></span>
                        <div><strong>{{ $followup->lead?->contact?->contact_person ?? 'Lead' }}</strong><p>{{ $followup->activity_summary }}</p><small>{{ $followup->activity_datetime?->format('d M Y, H:i') }} · {{ $followup->channel }}</small></div>
                    </div>
                @empty
                    <p class="sales-empty">Belum ada aktivitas Follow-up.</p>
                @endforelse
            </div>
        </article>

        <article class="sales-panel">
            <div class="sales-panel-heading">
                <div><span class="sales-kicker">PROSPEK</span><h2>Lead terbaru</h2></div>
                <a class="sales-text-link" href="{{ route('sales.leads.index') }}">Lihat semua →</a>
            </div>
            <div class="sales-recent-list">
                @forelse($recentLeads as $lead)
                    <a href="{{ route('sales.leads.show', $lead) }}">
                        <span><strong>{{ $lead->lead_title }}</strong><small>{{ $lead->contact?->contact_person }} · {{ $lead->created_at?->format('d M Y') }}</small></span>
                        <span class="sales-stage-pill">{{ $lead->pipeline_status }}</span>
                    </a>
                @empty
                    <p class="sales-empty">Belum ada Lead. Tambahkan prospek pertama Anda.</p>
                @endforelse
            </div>
        </article>
    </section>
@endsection
