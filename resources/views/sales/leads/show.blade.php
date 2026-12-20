@extends('layouts.sales')

@section('title', 'Detail Lead')
@section('page-heading', 'Detail Lead')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">{{ $lead->lead_code }}</span><h2>{{ $lead->lead_title }}</h2><p>Dibuat {{ $lead->created_at?->format('d M Y, H:i') }}</p></div>
        <div class="sales-actions-inline">
            <a class="sales-button" href="{{ route('sales.leads.edit', $lead) }}">Edit Lead</a>
            <a class="sales-button" href="{{ route('sales.leads.index') }}">← Kembali</a>
        </div>
    </div>

    <section class="sales-panel">
        <div class="sales-panel-heading"><div><span class="sales-kicker">INFORMASI KONTAK</span><h2>{{ $lead->contact?->contact_person }}</h2></div><span class="status-pill pipeline-{{ strtolower($lead->pipeline_status) }}">{{ $lead->pipeline_status }}</span></div>
        <dl class="sales-detail-grid">
            <div><dt>Perusahaan</dt><dd>{{ $lead->contact?->company_name ?: '—' }}</dd></div>
            <div><dt>Email</dt><dd>{{ $lead->contact?->email ?: '—' }}</dd></div>
            <div><dt>Telepon</dt><dd>{{ $lead->contact?->phone ?: '—' }}</dd></div>
            <div><dt>Jenis kontak</dt><dd>{{ $lead->contact?->contact_type }}</dd></div>
            <div class="sales-field-wide"><dt>Catatan</dt><dd>{{ $lead->requirement ?: 'Belum ada catatan.' }}</dd></div>
        </dl>
        @if($lead->pipeline_status === 'Won' && $lead->contact?->lifecycle_status !== 'Customer')
            <form method="POST" action="{{ route('sales.leads.convert', $lead) }}" class="sales-convert-form">
                @csrf
                <p>Lead Won siap dikonversi ke Customer. Informasi kontak yang sudah ada akan digunakan kembali.</p>
                <button class="sales-button sales-button-primary" type="submit">Konversi menjadi Customer</button>
            </form>
        @elseif($lead->contact?->lifecycle_status === 'Customer')
            <p class="sales-converted-note">✓ Kontak ini sudah terdaftar sebagai Customer.</p>
        @endif
    </section>

    <section class="sales-panel sales-table-panel">
        <div class="sales-panel-heading">
            <div><span class="sales-kicker">RIWAYAT KOMUNIKASI</span><h2>Follow-up</h2></div>
            <a class="sales-button sales-button-primary" href="{{ route('sales.followups.create', ['lead_id' => $lead->lead_id]) }}">＋ Catat Follow-up</a>
        </div>
        <div class="sales-activity-list">
            @forelse($lead->followups as $followup)
                <div class="sales-activity"><span class="sales-activity-dot"></span><div><strong>{{ $followup->activity_datetime?->format('d M Y, H:i') }} · {{ $followup->channel }}</strong><p>{{ $followup->activity_summary }}</p><small>{{ $followup->followup_result ?: 'Belum ada hasil' }} @if($followup->next_followup_at) · Berikutnya {{ $followup->next_followup_at->format('d M Y, H:i') }} @endif</small></div></div>
            @empty
                <p class="sales-empty">Belum ada riwayat Follow-up untuk Lead ini.</p>
            @endforelse
        </div>
    </section>
@endsection
