
@extends('layouts.app')

@section('title', $contact->exists ? 'Edit Contact' : 'Tambah Contact')

@section('content')

<div class="contact-page">

    {{-- HEADER --}}
    <div class="contact-page-heading">
        <div>
            <span class="welcome-label">CUSTOMER MANAGEMENT</span>
            <h1>{{ $contact->exists ? 'Edit Contact' : 'Tambah Contact' }}</h1>
            <p class="muted">
                {{ $contact->exists
                    ? 'Perbarui informasi pelanggan atau prospek.'
                    : 'Tambahkan informasi pelanggan atau prospek baru ke sistem CRM.' }}
            </p>
        </div>

        <a href="{{ route('contacts.index') }}" class="btn contact-back">
            ← Kembali
        </a>
    </div>

    {{-- FORM --}}
    <form class="panel contact-form"
          method="POST"
          action="{{ $contact->exists
              ? route('contacts.update', $contact)
              : route('contacts.store') }}">

        @csrf

        @if($contact->exists)
            @method('PUT')
        @endif

        {{-- SECTION 1 --}}
        <div class="form-section">

            <div class="form-section-heading">
                <div class="section-number">01</div>
                <div>
                    <h3>Informasi Contact</h3>
                    <p>Informasi dasar pelanggan atau perusahaan.</p>
                </div>
            </div>

            <div class="form-grid">

                <label>
                    Tipe Contact
                    <select name="contact_type">
                        <option value="Individual"
                            @selected(old('contact_type', $contact->contact_type) === 'Individual')>
                            Individual
                        </option>
                        <option value="Company"
                            @selected(old('contact_type', $contact->contact_type) === 'Company')>
                            Company
                        </option>
                    </select>
                </label>

                <label>
                    Nama Perusahaan
                    <input
                        type="text"
                        name="company_name"
                        placeholder="Masukkan nama perusahaan"
                        value="{{ old('company_name', $contact->company_name) }}">
                </label>

                <label>
                    Nama Contact Person <span class="required">*</span>
                    <input
                        type="text"
                        name="contact_person"
                        placeholder="Masukkan nama lengkap"
                        required
                        value="{{ old('contact_person', $contact->contact_person) }}">
                </label>

                <label>
                    Jabatan
                    <input
                        type="text"
                        name="job_title"
                        placeholder="Contoh: Manager"
                        value="{{ old('job_title', $contact->job_title) }}">
                </label>

                <label>
                    Industri
                    <input
                        type="text"
                        name="industry"
                        placeholder="Contoh: Teknologi Informasi"
                        value="{{ old('industry', $contact->industry) }}">
                </label>

                <label>
                    Sumber Contact
                    <input
                        type="text"
                        name="source"
                        placeholder="Contoh: Website, Instagram"
                        value="{{ old('source', $contact->source) }}">
                </label>

            </div>

        </div>

        <div class="form-divider"></div>

        {{-- SECTION 2 --}}
        <div class="form-section">

            <div class="form-section-heading">
                <div class="section-number">02</div>
                <div>
                    <h3>Informasi Kontak</h3>
                    <p>Detail komunikasi pelanggan.</p>
                </div>
            </div>

            <div class="form-grid">

                <label>
                    Email
                    <input
                        type="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email', $contact->email) }}">
                </label>

                <label>
                    Nomor Telepon
                    <input
                        type="text"
                        name="phone"
                        placeholder="Contoh: 081234567890"
                        value="{{ old('phone', $contact->phone) }}">
                </label>

                <label>
                    WhatsApp
                    <input
                        type="text"
                        name="whatsapp"
                        placeholder="Nomor WhatsApp"
                        value="{{ old('whatsapp', $contact->whatsapp) }}">
                </label>

                <label>
                    Website
                    <input
                        type="url"
                        name="website"
                        placeholder="https://website.com"
                        value="{{ old('website', $contact->website) }}">
                </label>

            </div>

        </div>

        <div class="form-divider"></div>

        {{-- SECTION 3 --}}
        <div class="form-section">

            <div class="form-section-heading">
                <div class="section-number">03</div>
                <div>
                    <h3>Alamat Contact</h3>
                    <p>Informasi lokasi dan alamat pelanggan.</p>
                </div>
            </div>

            <div class="form-grid">

                <label>
                    Kota
                    <input
                        type="text"
                        name="city"
                        placeholder="Masukkan kota"
                        value="{{ old('city', $contact->city) }}">
                </label>

                <label>
                    Provinsi
                    <input
                        type="text"
                        name="province"
                        placeholder="Masukkan provinsi"
                        value="{{ old('province', $contact->province) }}">
                </label>

                <label class="wide">
                    Alamat Lengkap
                    <textarea
                        name="address"
                        placeholder="Masukkan alamat lengkap">{{ old('address', $contact->address) }}</textarea>
                </label>

            </div>

        </div>

        <div class="form-divider"></div>

        {{-- SECTION 4 --}}
        <div class="form-section">

            <div class="form-section-heading">
                <div class="section-number">04</div>
                <div>
                    <h3>Status dan Penanggung Jawab</h3>
                    <p>Atur status hubungan dan Sales yang menangani Contact.</p>
                </div>
            </div>

            <div class="form-grid">

                <label>
                    Lifecycle Status
                    <select name="lifecycle_status">

                        <option value="Prospect"
                            @selected(old('lifecycle_status', $contact->lifecycle_status) === 'Prospect')>
                            Prospect
                        </option>

                        <option value="Customer"
                            @selected(old('lifecycle_status', $contact->lifecycle_status) === 'Customer')>
                            Customer
                        </option>

                    </select>
                </label>

                @if(auth()->user()->role === 'Admin')

                    <label>
                        Sales Penanggung Jawab
                        <select name="assigned_sales_id">

                            <option value="">Belum ditentukan</option>

                            @foreach($sales as $s)
                                <option
                                    value="{{ $s->id }}"
                                    @selected(old('assigned_sales_id', $contact->assigned_sales_id) == $s->id)>
                                    {{ $s->full_name }}
                                </option>
                            @endforeach

                        </select>
                    </label>

                @endif

                <label class="wide">
                    Catatan Tambahan
                    <textarea
                        name="notes"
                        placeholder="Tambahkan informasi atau catatan mengenai Contact">{{ old('notes', $contact->notes) }}</textarea>
                </label>

            </div>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="form-actions">

            <a href="{{ route('contacts.index') }}" class="btn">
                Batal
            </a>

            <button type="submit" class="btn primary">
                {{ $contact->exists ? '✓ Perbarui Contact' : '+ Simpan Contact' }}
            </button>

        </div>

    </form>

</div>

@endsection
