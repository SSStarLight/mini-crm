@extends('layouts.sales')

@section('title', 'Catat Follow-up')
@section('page-heading', 'Aktivitas Follow-up')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">CATAT KOMUNIKASI</span><h2>Follow-up Baru</h2><p>Catat detail percakapan dan rencana tindak lanjut berikutnya.</p></div>
        <a class="sales-button" href="{{ route('sales.followups.index') }}">← Kembali</a>
    </div>
    <form class="sales-panel sales-form-grid" method="POST" action="{{ route('sales.followups.store') }}">
        @csrf
        <label class="sales-field-wide">Lead <span class="required">*</span>
            <select name="lead_id" required>
                <option value="">Pilih Lead</option>
                @foreach($leads as $lead)
                    <option value="{{ $lead->lead_id }}" @selected(old('lead_id', $selectedLeadId) == $lead->lead_id)>{{ $lead->lead_code }} — {{ $lead->lead_title }} ({{ $lead->contact?->contact_person }})</option>
                @endforeach
            </select>
        </label>
        <label>Tanggal dan waktu <span class="required">*</span><input type="datetime-local" name="activity_datetime" required value="{{ old('activity_datetime', now()->format('Y-m-d\TH:i')) }}"></label>
        <label>Channel <span class="required">*</span>
            <select name="channel" required>
                @foreach(['WhatsApp', 'Phone', 'Email', 'Meeting'] as $channel)
                    <option value="{{ $channel }}" @selected(old('channel', 'WhatsApp') === $channel)>{{ $channel === 'Phone' ? 'Telepon' : $channel }}</option>
                @endforeach
            </select>
        </label>
        <label class="sales-field-wide">Ringkasan Aktivitas <span class="required">*</span><textarea name="activity_summary" rows="4" required>{{ old('activity_summary') }}</textarea></label>
        <label class="sales-field-wide">Hasil komunikasi<textarea name="followup_result" rows="3">{{ old('followup_result') }}</textarea></label>
        <label>Tindak lanjut berikutnya<input name="next_action" value="{{ old('next_action') }}"></label>
        <label>Jadwal Follow-up berikutnya<input type="datetime-local" name="next_followup_at" value="{{ old('next_followup_at') }}"></label>
        <div class="sales-form-actions sales-field-wide">
            <a class="sales-button" href="{{ route('sales.followups.index') }}">Batal</a>
            <button class="sales-button sales-button-primary" type="submit">Simpan Follow-up</button>
        </div>
    </form>
@endsection
