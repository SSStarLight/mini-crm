@extends('layouts.app')

@section('title', 'Catat Follow-up')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">HUBUNGAN PELANGGAN</span>
            <h1>Catat Aktivitas</h1>
            <p class="muted">Simpan detail komunikasi dan rencana tindak lanjut berikutnya.</p>
        </div>
        <a class="btn" href="{{ route('followups.index') }}">← Kembali ke Follow-up</a>
    </div>

    <form class="panel form-grid resource-form" method="POST" action="{{ route('followups.store') }}">
        @csrf

        <div class="form-section-heading wide">
            <span class="section-number">01</span>
            <div>
                <h3>Detail Aktivitas</h3>
                <p>Pilih peluang dan catat komunikasi yang sudah dilakukan.</p>
            </div>
        </div>

        <label class="wide">
            <span>Lead <span class="required">*</span></span>
            <select name="lead_id" required>
                <option value="">Pilih lead</option>
                @foreach($leads as $lead)
                    <option value="{{ $lead->lead_id }}" @selected(old('lead_id') == $lead->lead_id)>
                        {{ $lead->lead_code }} — {{ $lead->lead_title }}
                        @if($lead->contact?->contact_person)
                            ({{ $lead->contact->contact_person }})
                        @endif
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            <span>Tanggal &amp; Waktu <span class="required">*</span></span>
            <input type="datetime-local" name="activity_datetime" required
                   value="{{ old('activity_datetime', now()->format('Y-m-d\TH:i')) }}">
        </label>
        <label>
            <span>Channel <span class="required">*</span></span>
            <select name="channel" required>
                @foreach(['Phone', 'WhatsApp', 'Email', 'Meeting'] as $channel)
                    <option value="{{ $channel }}" @selected(old('channel', 'Phone') === $channel)>
                        {{ $channel }}
                    </option>
                @endforeach
            </select>
        </label>
        <label class="wide">
            <span>Ringkasan Aktivitas <span class="required">*</span></span>
            <textarea name="activity_summary" required
                      placeholder="Apa yang dibicarakan dengan pelanggan?">{{ old('activity_summary') }}</textarea>
        </label>

        <div class="form-section-heading wide form-section-spaced">
            <span class="section-number">02</span>
            <div>
                <h3>Hasil dan Tindak Lanjut</h3>
                <p>Dokumentasikan hasil komunikasi dan jadwalkan langkah berikutnya.</p>
            </div>
        </div>

        <label class="wide">
            Hasil Follow-up
            <textarea name="followup_result" placeholder="Catat hasil atau respons pelanggan">{{ old('followup_result') }}</textarea>
        </label>
        <label class="wide">
            Tindak Lanjut Berikutnya
            <textarea name="next_action" placeholder="Apa langkah selanjutnya?">{{ old('next_action') }}</textarea>
        </label>
        <label class="wide">
            Jadwal Follow-up Berikutnya
            <input type="datetime-local" name="next_followup_at" value="{{ old('next_followup_at') }}">
        </label>

        <div class="form-actions wide">
            <a class="btn" href="{{ route('followups.index') }}">Batal</a>
            <button class="btn primary" type="submit">Simpan Aktivitas</button>
        </div>
    </form>
@endsection
