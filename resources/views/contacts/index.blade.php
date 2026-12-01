
@extends('layouts.app')

@section('title', 'Contacts')

@section('content')

<div class="contacts-page">

    {{-- HEADER --}}
    <div class="contacts-heading">
        <div>
            <span class="welcome-label">CUSTOMER MANAGEMENT</span>
            <h1>Contacts</h1>
            <p class="muted">
                Kelola informasi pelanggan dan calon pelanggan dalam satu tempat.
            </p>
        </div>

        <a href="{{ route('contacts.create') }}" class="btn primary">
            + Tambah Contact
        </a>
    </div>

    {{-- SUMMARY --}}
    <div class="contact-summary">

        <div class="contact-summary-card">
            <span>Total Data Contact</span>
            <strong>{{ $contacts->total() }}</strong>
            <small>Data yang tersimpan</small>
        </div>

        <div class="contact-summary-card">
            <span>Halaman Saat Ini</span>
            <strong>{{ $contacts->currentPage() }}</strong>
            <small>Dari {{ $contacts->lastPage() }} halaman</small>
        </div>

        <div class="contact-summary-card">
            <span>Data Ditampilkan</span>
            <strong>{{ $contacts->count() }}</strong>
            <small>Contact pada halaman ini</small>
        </div>

    </div>

    {{-- TABLE --}}
    <section class="panel contacts-panel">

        <div class="contacts-toolbar">

            <div>
                <h3>Daftar Contact</h3>
                <p>Informasi seluruh pelanggan dan prospek.</p>
            </div>

            <form class="contacts-search" method="GET"
                  action="{{ route('contacts.index') }}">

                <input
                    type="text"
                    name="q"
                    placeholder="Cari nama atau perusahaan..."
                    value="{{ request('q') }}">

                <button type="submit" class="btn primary">
                    Cari
                </button>

                @if(request('q'))
                    <a href="{{ route('contacts.index') }}" class="btn">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        <div class="table-wrap" data-drag-scroll data-scroll-hint tabindex="0" role="region"
             aria-label="Tabel contacts, geser untuk melihat kolom lainnya">

            <table class="contacts-table">

                <thead>
                    <tr>
                        <th>Kode Contact</th>
                        <th>Nama Contact</th>
                        <th>Informasi Kontak</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Sales</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($contacts as $c)

                        <tr>

                            {{-- CODE --}}
                            <td>
                                <span class="contact-code">
                                    {{ $c->contact_code }}
                                </span>
                            </td>

                            {{-- NAME --}}
                            <td>
                                <div class="contact-name">
                                    <div class="contact-avatar">
                                        {{ strtoupper(substr($c->contact_person ?: 'C', 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $c->company_name ?: $c->contact_person }}
                                        </strong>

                                        <small>
                                            {{ $c->contact_person }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            {{-- CONTACT INFO --}}
                            <td>
                                <div class="contact-detail">
                                    <span>{{ $c->email ?: '-' }}</span>
                                    <small>{{ $c->phone ?: '-' }}</small>
                                </div>
                            </td>

                            {{-- LOCATION --}}
                            <td>
                                <div class="contact-detail">
                                    <span>{{ $c->city ?: '-' }}</span>
                                    <small>{{ $c->province ?: '-' }}</small>
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($c->lifecycle_status === 'Customer')
                                    <span class="contact-status status-customer">
                                        Customer
                                    </span>
                                @else
                                    <span class="contact-status status-prospect">
                                        Prospect
                                    </span>
                                @endif
                            </td>

                            {{-- SALES --}}
                            <td>
                                <span class="sales-name">
                                    {{ $c->sales?->full_name ?? 'Belum ditentukan' }}
                                </span>
                            </td>

                            {{-- ACTIONS --}}
                            <td>
                                <div class="contact-actions">

                                    <a href="{{ route('contacts.edit', $c) }}"
                                       class="action-edit">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('contacts.destroy', $c) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus contact ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="contacts-empty">
                                    <div>♙</div>
                                    <strong>Belum ada data Contact</strong>
                                    <p>
                                        Silakan tambahkan data pelanggan atau prospek baru.
                                    </p>

                                    <a href="{{ route('contacts.create') }}"
                                       class="btn primary">
                                        + Tambah Contact
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="contacts-pagination">
            <span>
                Menampilkan {{ $contacts->firstItem() ?? 0 }}
                - {{ $contacts->lastItem() ?? 0 }}
                dari {{ $contacts->total() }} data
            </span>

            {{ $contacts->withQueryString()->links() }}
        </div>

    </section>

</div>

@endsection
