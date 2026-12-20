@extends('layouts.sales')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@section('content')
    <div class="sales-page-heading">
        <div><span class="sales-kicker">AKUN SALES</span><h2>Profil Saya</h2><p>Kelola informasi pribadi dan keamanan akun.</p></div>
    </div>

    <section class="sales-panel sales-profile-card">
        @if($sales->profile_photo)
            <img class="sales-profile-photo" src="{{ asset('storage/'.$sales->profile_photo) }}" alt="Foto {{ $sales->full_name }}">
        @else
            <span class="sales-profile-photo sales-profile-placeholder">{{ strtoupper(mb_substr($sales->full_name ?? $sales->username, 0, 1)) }}</span>
        @endif
        <div><span class="sales-kicker">PROFIL PENGGUNA</span><h2>{{ $sales->full_name }}</h2><p>{{ $sales->email }}</p></div>
    </section>

    <form class="sales-panel sales-form-grid" method="POST" action="{{ route('sales.profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="sales-form-heading sales-field-wide"><h3>Informasi Profil</h3><p>Username dan email harus unik di sistem CRM.</p></div>
        <label>Nama lengkap <input name="full_name" required value="{{ old('full_name', $sales->full_name) }}"></label>
        <label>Username <input name="username" required value="{{ old('username', $sales->username) }}"></label>
        <label>Email <input type="email" name="email" required value="{{ old('email', $sales->email) }}"></label>
        <label>Role <input value="Sales" disabled></label>
        <label>Foto profil <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png,.webp"><small>JPG, PNG, atau WebP, maksimal 2 MB.</small></label>
        <label>Tanggal bergabung <input value="{{ $sales->created_at?->format('d M Y') }}" disabled></label>
        <div class="sales-form-actions sales-field-wide"><button class="sales-button sales-button-primary" type="submit">Simpan Profil</button></div>
    </form>

    <form class="sales-panel sales-form-grid" method="POST" action="{{ route('sales.profile.password') }}">
        @csrf @method('PUT')
        <div class="sales-form-heading sales-field-wide"><h3>Ubah Password</h3><p>Masukkan password saat ini untuk melanjutkan.</p></div>
        <label>Password saat ini <input type="password" name="current_password" required autocomplete="current-password"></label>
        <label>Password baru <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <label>Konfirmasi password baru <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
        <div class="sales-form-actions sales-field-wide"><button class="sales-button sales-button-primary" type="submit">Perbarui Password</button></div>
    </form>
@endsection
