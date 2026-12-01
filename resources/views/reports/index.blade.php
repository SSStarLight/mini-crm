@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">INSIGHT BISNIS</span>
            <h1>Laporan Penjualan</h1>
            <p class="muted">Lihat ringkasan pipeline dan aktivitas tim dalam satu tempat.</p>
        </div>
    </div>

    <section class="panel resource-table-panel report-panel">
        <div class="section-heading">
            <div>
                <span class="section-kicker">PIPELINE</span>
                <h2>Ringkasan Sales Pipeline</h2>
                <p>Jumlah peluang dan estimasi nilai berdasarkan status.</p>
            </div>
            <span class="section-icon" aria-hidden="true">▤</span>
        </div>

        <div class="table-wrap" data-drag-scroll data-scroll-hint tabindex="0" role="region"
             aria-label="Tabel ringkasan sales pipeline, geser untuk melihat kolom lainnya">
            <table class="resource-table">
                <thead>
                    <tr>
                        <th scope="col">Status</th>
                        <th scope="col">Jumlah Lead</th>
                        <th scope="col">Total Estimasi Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary as $item)
                        <tr>
                            <td>
                                <span class="status-pill pipeline-{{ strtolower($item->pipeline_status) }}">
                                    {{ $item->pipeline_status }}
                                </span>
                            </td>
                            <td>{{ $item->total }}</td>
                            <td class="table-numeric">Rp {{ number_format($item->value_total ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="table-empty-cell" colspan="3">Belum ada data pipeline untuk ditampilkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel resource-table-panel report-panel">
        <div class="section-heading">
            <div>
                <span class="section-kicker">AKTIVITAS TERBARU</span>
                <h2>Riwayat Follow-up</h2>
                <p>Aktivitas komunikasi terbaru yang dicatat oleh tim.</p>
            </div>
            <span class="section-icon" aria-hidden="true">◷</span>
        </div>

        <div class="table-wrap" data-drag-scroll data-scroll-hint tabindex="0" role="region"
             aria-label="Tabel riwayat follow-up, geser untuk melihat kolom lainnya">
            <table class="resource-table">
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Lead</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Channel</th>
                        <th scope="col">Ringkasan</th>
                        <th scope="col">Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $followup)
                        <tr>
                            <td>{{ $followup->activity_datetime?->format('d M Y, H:i') ?? '—' }}</td>
                            <td>{{ $followup->lead?->lead_title ?? '—' }}</td>
                            <td>{{ $followup->lead?->contact?->contact_person ?? '—' }}</td>
                            <td><span class="status-pill channel-pill">{{ $followup->channel }}</span></td>
                            <td class="table-description">{{ $followup->activity_summary }}</td>
                            <td>{{ $followup->creator?->full_name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="table-empty-cell" colspan="6">Belum ada aktivitas follow-up untuk ditampilkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
