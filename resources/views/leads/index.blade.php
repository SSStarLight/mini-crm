@extends('layouts.app')

@section('title', 'Leads')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">PELUANG PENJUALAN</span>
            <h1>Kelola Leads</h1>
            <p class="muted">Pantau setiap peluang dan perkembangannya hingga menjadi pelanggan.</p>
        </div>
        <a class="btn primary" href="{{ route('leads.create') }}">
            <span aria-hidden="true">+</span> Tambah Lead
        </a>
    </div>

    <form class="search resource-filter" method="GET" action="{{ route('leads.index') }}">
        <label class="sr-only" for="lead-search">Cari Lead</label>
        <input id="lead-search" type="search" name="q" value="{{ request('q') }}"
               placeholder="Cari nama, perusahaan, atau kode Lead">
        <label class="sr-only" for="lead-status">Filter berdasarkan status</label>
        <select id="lead-status" name="status">
            <option value="">Semua status</option>
            @foreach(['New', 'Contacted', 'Qualified', 'Won', 'Lost'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        <button class="btn" type="submit">Terapkan Filter</button>
        @if(request('status') || request('q'))
            <a class="btn" href="{{ route('leads.index') }}">Reset</a>
        @endif
    </form>

    <section class="panel resource-table-panel">
        <div class="section-heading">
            <div>
                <h2>Daftar Lead</h2>
                <p>{{ $leads->total() }} peluang penjualan terdaftar</p>
            </div>
        </div>

        <div class="table-wrap" data-drag-scroll data-scroll-hint tabindex="0" role="region"
             aria-label="Tabel leads, geser untuk melihat kolom lainnya">
            <table class="resource-table">
                <thead>
                    <tr>
                        <th scope="col">Lead</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Nilai Estimasi</th>
                        <th scope="col">Prioritas</th>
                        <th scope="col">Status</th>
                        <th scope="col">Sales</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td>
                                <span class="table-primary-text">{{ $lead->lead_title }}</span>
                                <small>{{ $lead->lead_code }}</small>
                            </td>
                            <td>{{ $lead->contact?->contact_person ?? 'Belum ditentukan' }}</td>
                            <td class="table-numeric">Rp {{ number_format($lead->estimated_value, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-pill priority-{{ strtolower($lead->priority) }}">
                                    {{ $lead->priority }}
                                </span>
                            </td>
                            <td>
                                <span class="status-pill pipeline-{{ strtolower($lead->pipeline_status) }}">
                                    {{ $lead->pipeline_status }}
                                </span>
                            </td>
                            <td>{{ $lead->sales?->full_name ?? '—' }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="action-edit" href="{{ route('leads.edit', $lead) }}">Edit</a>
                                    <form method="POST" action="{{ route('leads.destroy', $lead) }}"
                                          onsubmit="return confirm('Hapus lead ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-delete" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="resource-empty">
                                    <span class="resource-empty-icon" aria-hidden="true">↗</span>
                                    <strong>Belum ada lead</strong>
                                    <p>Tambahkan peluang penjualan pertama untuk mulai mengelola pipeline.</p>
                                    <a class="btn primary" href="{{ route('leads.create') }}">Tambah Lead</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="resource-pagination">{{ $leads->withQueryString()->links() }}</div>
    </section>
@endsection
