@extends('layouts.app')

@section('title', $isSalesMonitoring ? 'Pantau Sales' : 'Pengguna')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">TIM CERIA</span>
            <h1>{{ $isSalesMonitoring ? 'Pantau Sales' : 'Kelola Pengguna' }}</h1>
            <p class="muted">
                {{ $isSalesMonitoring ? 'Pantau jumlah Lead, hasil penjualan, dan aktivitas setiap Sales.' : 'Atur akun, akses, dan status anggota tim Anda.' }}
            </p>
        </div>
        <div class="table-actions">
            @if($isSalesMonitoring)
                <a class="btn" href="{{ route('users.index') }}">Kelola Pengguna</a>
            @endif
            <a class="btn primary" href="{{ route('users.create') }}">
                <span aria-hidden="true">+</span> {{ $isSalesMonitoring ? 'Tambah Sales' : 'Tambah Pengguna' }}
            </a>
        </div>
    </div>

    <section class="panel resource-table-panel">
        <div class="section-heading">
            <div>
                <h2>{{ $isSalesMonitoring ? 'Daftar Sales' : 'Daftar Pengguna' }}</h2>
                <p>{{ $users->total() }} akun terdaftar</p>
            </div>
        </div>

        <div class="table-wrap" data-drag-scroll data-scroll-hint tabindex="0" role="region"
             aria-label="Tabel pengguna, geser untuk melihat kolom lainnya">
            <table class="resource-table">
                <thead>
                    <tr>
                        <th scope="col">Pengguna</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col">Lead / Won</th>
                        <th scope="col">Follow-up</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <span class="table-primary-text">{{ $user->full_name }}</span>
                                <small>{{ $user->phone ?: 'Nomor telepon belum ditambahkan' }}</small>
                            </td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="status-pill {{ $user->role === 'Admin' ? 'role-admin' : 'role-sales' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                <span class="status-pill {{ $user->account_status ? 'account-active' : 'account-inactive' }}">
                                    {{ $user->account_status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>{{ $user->leads_count }} / {{ $user->won_leads_count }}</td>
                            <td>{{ $user->followups_count }}</td>
                            <td>
                                <div class="table-actions">
                                    @if($user->role === 'Sales')
                                        <a class="action-edit" href="{{ route('admin.sales.show', $user) }}">Pantau</a>
                                    @endif
                                    <a class="action-edit" href="{{ route('users.edit', $user) }}">Edit</a>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                          onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-delete" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="resource-empty">
                                    <span class="resource-empty-icon" aria-hidden="true">♙</span>
                                    <strong>Belum ada pengguna</strong>
                                    <p>Tambahkan anggota tim agar dapat mengakses ruang kerja Ceria.</p>
                                    <a class="btn primary" href="{{ route('users.create') }}">Tambah Pengguna</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="resource-pagination">{{ $users->links() }}</div>
    </section>
@endsection
