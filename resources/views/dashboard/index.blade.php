
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    $maxPipeline = max(1, collect($pipeline)->max() ?? 0);

    $stages = [
        'New' => ['color' => '#3B82F6', 'icon' => '✦'],
        'Contacted' => ['color' => '#8B5CF6', 'icon' => '↗'],
        'Qualified' => ['color' => '#F59E0B', 'icon' => '◎'],
        'Won' => ['color' => '#10B981', 'icon' => '✓'],
        'Lost' => ['color' => '#EF4444', 'icon' => '×'],
    ];
@endphp

<div class="dashboard">

    {{-- PAGE HEADING --}}
    <div class="dashboard-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">OVERVIEW</span>
            <h1>Dashboard</h1>
            <p class="muted">Selamat datang kembali! Berikut ringkasan aktivitas CRM Anda.</p>
        </div>
    </div>

    {{-- STATISTICS --}}
    <div class="stats">

        <div class="stat stat-blue">
            <div class="stat-top">
                <span>Total Contact</span>
                <div class="stat-icon">♙</div>
            </div>
            <strong>{{ $totalContacts }}</strong>
            <small>Seluruh data pelanggan</small>
        </div>

        <div class="stat stat-purple">
            <div class="stat-top">
                <span>Total Lead</span>
                <div class="stat-icon">◎</div>
            </div>
            <strong>{{ $totalLeads }}</strong>
            <small>Total peluang penjualan</small>
        </div>

        <div class="stat stat-green">
            <div class="stat-top">
                <span>Deal Won</span>
                <div class="stat-icon">✓</div>
            </div>
            <strong>{{ $won }}</strong>
            <small>Penjualan berhasil</small>
        </div>

        <div class="stat stat-red">
            <div class="stat-top">
                <span>Deal Lost</span>
                <div class="stat-icon">×</div>
            </div>
            <strong>{{ $lost }}</strong>
            <small>Penjualan tidak berhasil</small>
        </div>

    </div>

    {{-- MAIN DASHBOARD GRID --}}
    <div class="dashboard-grid">

        {{-- SALES PIPELINE --}}
        <section class="panel pipeline-panel">

            <div class="panel-heading">
                <div>
                    <h3>Sales Pipeline</h3>
                    <p>Pantau tahapan seluruh peluang penjualan.</p>
                </div>

                <a class="activity-link" href="{{ route('pipeline.index') }}">Buka Pipeline <span>→</span></a>
            </div>

            <div class="pipeline-list">

                @foreach($stages as $s => $config)

                    @php
                        $count = $pipeline[$s] ?? 0;
                        $percentage = ($count / $maxPipeline) * 100;
                    @endphp

                    <div class="pipeline-item">

                        <div class="pipeline-info">
                            <div class="pipeline-name">
                                <span class="pipeline-dot"
                                      style="background: {{ $config['color'] }}">
                                </span>

                                <span>{{ $s }}</span>
                            </div>

                            <strong>{{ $count }}</strong>
                        </div>

                        <div class="pipeline-track">
                            <div class="pipeline-fill"
                                 style="width: {{ $percentage }}%; background: {{ $config['color'] }}">
                            </div>
                        </div>

                    </div>

                @endforeach

            </div>

            <div class="pipeline-footer">
                <span>Total peluang penjualan</span>
                <strong>{{ $totalLeads }} Leads</strong>
            </div>

        </section>

        {{-- FOLLOW UP ACTIVITIES --}}
        <section class="panel activity-panel">

            <div class="panel-heading">
                <div>
                    <h3>Aktivitas Follow-up Hari Ini</h3>
                    <p>Riwayat aktivitas komunikasi pelanggan.</p>
                </div>

                <span class="panel-icon">◷</span>
            </div>

            <div class="activity-list">

                @forelse($followups as $f)

                    <div class="activity-item">

                        <div class="activity-indicator"></div>

                        <div class="activity-content">

                            <div class="activity-top">
                                <strong>
                                    {{ $f->lead?->contact?->contact_person ?? 'Lead' }}
                                </strong>

                                <small>
                                    {{ $f->activity_datetime?->format('H:i') ?? '-' }}
                                </small>
                            </div>

                            <p>{{ $f->activity_summary }}</p>

                            <span class="activity-date">
                                {{ $f->activity_datetime?->format('d/m/Y') ?? '-' }}
                            </span>

                        </div>

                    </div>

                @empty

                    <div class="empty-activity">
                        <div class="empty-icon">◷</div>
                        <strong>Belum ada aktivitas</strong>
                        <p>Aktivitas follow-up hari ini akan muncul di sini.</p>
                    </div>

                @endforelse

            </div>

            <a href="{{ route('followups.index') }}" class="activity-link">
                Lihat semua aktivitas <span>→</span>
            </a>

        </section>

    </div>

    {{-- INFORMATION --}}
    <div class="dashboard-information">

        <div class="information-icon">✦</div>

        <div>
            <strong>Kelola hubungan pelanggan dengan lebih mudah.</strong>
            <p>
                Pantau perkembangan prospek, kelola pelanggan,
                dan pastikan setiap aktivitas follow-up tercatat.
            </p>
        </div>

    </div>

</div>

@endsection
