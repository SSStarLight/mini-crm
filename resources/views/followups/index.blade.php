@extends('layouts.app')

@section('title', 'Follow-up')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">HUBUNGAN PELANGGAN</span>
            <h1>Aktivitas Follow-up</h1>
            <p class="muted">Catat komunikasi dan pastikan setiap peluang mendapat tindak lanjut.</p>
        </div>
        <a class="btn primary" href="{{ route('followups.create') }}">
            <span aria-hidden="true">+</span> Catat Aktivitas
        </a>
    </div>

    <section class="panel resource-table-panel">
        <div class="section-heading">
            <div>
                <h2>Riwayat Aktivitas</h2>
                <p>Catatan komunikasi terbaru dengan pelanggan dan prospek.</p>
            </div>
        </div>

        <div class="table-wrap" data-drag-scroll data-scroll-hint tabindex="0" role="region"
             aria-label="Tabel aktivitas follow-up, geser untuk melihat kolom lainnya">
            <table class="resource-table">
                <thead>
                    <tr>
                        <th scope="col">Waktu</th>
                        <th scope="col">Lead / Contact</th>
                        <th scope="col">Channel</th>
                        <th scope="col">Ringkasan</th>
                        <th scope="col">Hasil</th>
                        <th scope="col">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followups as $followup)
                        <tr>
                            <td class="table-date">
                                <span class="table-primary-text">
                                    {{ $followup->activity_datetime?->format('d M Y') ?? '—' }}
                                </span>
                                <small>{{ $followup->activity_datetime?->format('H:i') ?? 'Waktu tidak tersedia' }}</small>
                            </td>
                            <td>
                                <span class="table-primary-text">{{ $followup->lead?->lead_title ?? 'Lead dihapus' }}</span>
                                <small>{{ $followup->lead?->contact?->contact_person ?? 'Contact tidak tersedia' }}</small>
                            </td>
                            <td>
                                <span class="status-pill channel-pill">{{ $followup->channel }}</span>
                            </td>
                            <td class="table-description">{{ $followup->activity_summary }}</td>
                            <td>{{ $followup->followup_result ?: '—' }}</td>
                            <td>
                                <span class="table-primary-text">{{ $followup->next_action ?: 'Belum dijadwalkan' }}</span>
                                @if($followup->next_followup_at)
                                    <small>{{ $followup->next_followup_at->format('d M Y, H:i') }}</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="resource-empty">
                                    <span class="resource-empty-icon" aria-hidden="true">◷</span>
                                    <strong>Belum ada aktivitas follow-up</strong>
                                    <p>Catat komunikasi pertama untuk mulai membangun riwayat pelanggan.</p>
                                    <a class="btn primary" href="{{ route('followups.create') }}">Catat Aktivitas</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="resource-pagination">{{ $followups->links() }}</div>
    </section>
@endsection
