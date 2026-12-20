@extends('layouts.sales')

@section('title', $lead->exists ? 'Edit Lead' : 'Tambah Lead')
@section('page-heading', $lead->exists ? 'Edit Lead' : 'Lead Baru')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">INFORMASI PROSPEK</span><h2>{{ $lead->exists ? 'Perbarui Lead' : 'Input Lead Baru' }}</h2><p>Kode Lead dan akun Sales akan diisi otomatis.</p></div>
        <a class="sales-button" href="{{ $lead->exists ? route('sales.leads.show', $lead) : route('sales.leads.index') }}">← Kembali</a>
    </div>

    <form class="sales-panel sales-form-grid" method="POST" action="{{ $lead->exists ? route('sales.leads.update', $lead) : route('sales.leads.store') }}">
        @csrf
        @if($lead->exists) @method('PUT') @endif
        <label>Nama Lead <span class="required">*</span><input name="contact_person" required value="{{ old('contact_person', $contact->contact_person) }}" autocomplete="name"></label>
        <label>Nama Perusahaan<input name="company_name" value="{{ old('company_name', $contact->company_name) }}" autocomplete="organization"></label>
        <label>Email<input type="email" name="email" value="{{ old('email', $contact->email) }}" autocomplete="email"></label>
        <label>Nomor Telepon<input type="tel" name="phone" value="{{ old('phone', $contact->phone) }}" autocomplete="tel"></label>
        <label>Jenis Kontak <span class="required">*</span>
            <select name="contact_type" required>
                @foreach(['Individual', 'Company'] as $type)
                    <option value="{{ $type }}" @selected(old('contact_type', $contact->contact_type ?? 'Individual') === $type)>{{ $type === 'Individual' ? 'Perorangan' : 'Perusahaan' }}</option>
                @endforeach
            </select>
        </label>
        <label>Judul Lead <span class="required">*</span><input name="lead_title" required value="{{ old('lead_title', $lead->lead_title) }}" placeholder="Contoh: Implementasi CRM"></label>
        <label class="sales-field-wide">Catatan<textarea name="notes" rows="5" placeholder="Kebutuhan atau catatan penting">{{ old('notes', $lead->exists ? $lead->requirement : '') }}</textarea></label>
        @if($lead->exists)
            <p class="sales-field-wide sales-helper">Kode Lead: <strong>{{ $lead->lead_code }}</strong> · Dibuat {{ $lead->created_at?->format('d M Y, H:i') }}</p>
        @endif
        <div class="sales-form-actions sales-field-wide">
            <a class="sales-button" href="{{ $lead->exists ? route('sales.leads.show', $lead) : route('sales.leads.index') }}">Batal</a>
            <button class="sales-button sales-button-primary" type="submit">{{ $lead->exists ? 'Simpan Perubahan' : 'Simpan Lead' }}</button>
        </div>
    </form>
@endsection
