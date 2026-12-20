@extends('layouts.app')

@section('title', $lead->exists ? 'Edit Lead' : 'Tambah Lead')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">PELUANG PENJUALAN</span>
            <h1>{{ $lead->exists ? 'Edit Lead' : 'Tambah Lead Baru' }}</h1>
            <p class="muted">Lengkapi informasi peluang agar tim dapat menindaklanjutinya.</p>
        </div>
        <a class="btn" href="{{ route('leads.index') }}">← Kembali ke Leads</a>
    </div>

    <form class="panel form-grid resource-form" method="POST"
          action="{{ $lead->exists ? route('leads.update', $lead) : route('leads.store') }}">
        @csrf
        @if($lead->exists)
            @method('PUT')
        @endif

        <div class="form-section-heading wide">
            <span class="section-number">01</span>
            <div>
                <h3>Informasi Peluang</h3>
                <p>Kontak, kebutuhan, dan nilai penjualan yang diperkirakan.</p>
            </div>
        </div>

        @if(auth()->user()->role === 'Sales')
            <label>
                <span>Nama Lead / Kontak <span class="required">*</span></span>
                <input name="contact_person" required
                       value="{{ old('contact_person', $contact->contact_person) }}"
                       placeholder="Nama calon pelanggan">
            </label>
            <label>
                Jenis Kontak <span class="required">*</span>
                <select name="contact_type" required>
                    @foreach(['Individual', 'Company'] as $type)
                        <option value="{{ $type }}"
                            @selected(old('contact_type', $contact->contact_type ?? 'Individual') === $type)>
                            {{ $type === 'Individual' ? 'Perorangan' : 'Perusahaan' }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Nama Perusahaan
                <input name="company_name" value="{{ old('company_name', $contact->company_name) }}"
                       placeholder="Nama perusahaan">
            </label>
            <label>
                Email
                <input type="email" name="email" value="{{ old('email', $contact->email) }}"
                       placeholder="nama@perusahaan.com">
            </label>
            <label>
                Nomor Telepon
                <input type="tel" name="phone" value="{{ old('phone', $contact->phone) }}"
                       placeholder="Nomor telepon">
            </label>
        @else
            <label class="wide">
                <span>Contact <span class="required">*</span></span>
                <select name="contact_id" required>
                    <option value="">Pilih contact</option>
                    @foreach($contacts as $availableContact)
                        <option value="{{ $availableContact->contact_id }}"
                            @selected(old('contact_id', $lead->contact_id) == $availableContact->contact_id)>
                            {{ $availableContact->contact_person }}{{ $availableContact->company_name ? ' — '.$availableContact->company_name : '' }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif

        <label>
            <span>Judul Lead <span class="required">*</span></span>
            <input name="lead_title" required value="{{ old('lead_title', $lead->lead_title) }}"
                   placeholder="Contoh: Implementasi sistem CRM">
        </label>
        <label>
            Produk / Layanan
            <input name="product_or_service" value="{{ old('product_or_service', $lead->product_or_service) }}"
                   placeholder="Produk atau layanan yang dibutuhkan">
        </label>
        <label>
            Sumber Lead
            <input name="lead_source" value="{{ old('lead_source', $lead->lead_source) }}"
                   placeholder="Contoh: Website, referral">
        </label>
        <label>
            Estimasi Nilai (Rp)
            <input type="number" min="0" name="estimated_value"
                   value="{{ old('estimated_value', $lead->estimated_value) }}" placeholder="0">
        </label>

        <div class="form-section-heading wide form-section-spaced">
            <span class="section-number">02</span>
            <div>
                <h3>Pipeline dan Penanggung Jawab</h3>
                <p>Atur prioritas, status proses, dan target penyelesaian.</p>
            </div>
        </div>

        <label>
            Prioritas
            <select name="priority">
                @foreach(['Low', 'Medium', 'High'] as $priority)
                    <option value="{{ $priority }}"
                        @selected(old('priority', $lead->priority ?? 'Medium') === $priority)>
                        {{ $priority }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Status Pipeline
            <select name="pipeline_status">
                @foreach(['New', 'Contacted', 'Qualified', 'Won', 'Lost'] as $status)
                    <option value="{{ $status }}"
                        @selected(old('pipeline_status', $lead->pipeline_status ?? 'New') === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Target Closing
            <input type="date" name="expected_close_date"
                   value="{{ old('expected_close_date', $lead->expected_close_date?->format('Y-m-d')) }}">
        </label>
        @if(auth()->user()->role === 'Admin')
            <label>
                Sales Penanggung Jawab
                <select name="assigned_sales_id">
                    <option value="">Pilih Sales</option>
                    @foreach($sales as $salesperson)
                        <option value="{{ $salesperson->id }}"
                            @selected(old('assigned_sales_id', $lead->assigned_sales_id) == $salesperson->id)>
                            {{ $salesperson->full_name }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endif
        <label class="wide">
            {{ auth()->user()->role === 'Sales' ? 'Catatan / Kebutuhan' : 'Kebutuhan' }}
            <textarea name="requirement" placeholder="Jelaskan kebutuhan calon pelanggan">{{ old('requirement', $lead->requirement) }}</textarea>
        </label>
        <label class="wide">
            Alasan Lost <span class="field-hint">(isi jika peluang berstatus Lost)</span>
            <textarea name="lost_reason" placeholder="Catat alasan peluang tidak berlanjut">{{ old('lost_reason', $lead->lost_reason) }}</textarea>
        </label>

        <div class="form-actions wide">
            <a class="btn" href="{{ route('leads.index') }}">Batal</a>
            <button class="btn primary" type="submit">{{ $lead->exists ? 'Simpan Perubahan' : 'Simpan Lead' }}</button>
        </div>
    </form>
@endsection
