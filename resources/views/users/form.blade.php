@extends('layouts.app')

@section('title', $person->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">TIM CERIA</span>
            <h1>{{ $person->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
            <p class="muted">Kelola informasi akun dan akses anggota tim.</p>
        </div>
        <a class="btn" href="{{ route('users.index') }}">← Kembali ke Pengguna</a>
    </div>

    <form class="panel form-grid resource-form" method="POST"
          action="{{ $person->exists ? route('users.update', $person) : route('users.store') }}">
        @csrf
        @if($person->exists)
            @method('PUT')
        @endif

        <div class="form-section-heading wide">
            <span class="section-number">01</span>
            <div>
                <h3>Informasi Akun</h3>
                <p>Gunakan informasi yang dapat dikenali oleh anggota tim.</p>
            </div>
        </div>

        <label>
            <span>Nama Lengkap <span class="required">*</span></span>
            <input name="full_name" required autocomplete="name"
                   value="{{ old('full_name', $person->full_name) }}" placeholder="Nama lengkap">
        </label>
        <label>
            <span>Username <span class="required">*</span></span>
            <input name="username" required autocomplete="username"
                   value="{{ old('username', $person->username) }}" placeholder="Username untuk masuk">
        </label>
        <label>
            <span>Email <span class="required">*</span></span>
            <input type="email" name="email" required autocomplete="email"
                   value="{{ old('email', $person->email) }}" placeholder="nama@perusahaan.com">
        </label>
        <label>
            Nomor Telepon
            <input name="phone" type="tel" autocomplete="tel"
                   value="{{ old('phone', $person->phone) }}" placeholder="Nomor telepon">
        </label>

        <div class="form-section-heading wide form-section-spaced">
            <span class="section-number">02</span>
            <div>
                <h3>Akses dan Keamanan</h3>
                <p>Tentukan peran, status akun, dan password pengguna.</p>
            </div>
        </div>

        <label>
            <span>Password @unless($person->exists)<span class="required">*</span>@endunless</span>
            @if($person->exists)
                <span class="field-hint">Kosongkan jika tidak ingin mengganti password.</span>
            @endif
            <input type="password" name="password" autocomplete="new-password"
                @required(!$person->exists) placeholder="{{ $person->exists ? 'Password baru' : 'Buat password' }}">
        </label>
        <label>
            Role
            <select name="role">
                <option value="Sales" @selected(old('role', $person->role ?? 'Sales') === 'Sales')>Sales</option>
                <option value="Admin" @selected(old('role', $person->role) === 'Admin')>Admin</option>
            </select>
        </label>
        <label>
            Status Akun
            <select name="account_status">
                <option value="1" @selected(old('account_status', $person->account_status ?? 1) == 1)>Aktif</option>
                <option value="0" @selected(old('account_status', $person->account_status ?? 1) == 0)>Nonaktif</option>
            </select>
        </label>

        <div class="form-actions wide">
            <a class="btn" href="{{ route('users.index') }}">Batal</a>
            <button class="btn primary" type="submit">{{ $person->exists ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
        </div>
    </form>
@endsection
