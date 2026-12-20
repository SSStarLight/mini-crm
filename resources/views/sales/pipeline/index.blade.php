@extends('layouts.app')

@section('title', 'Pipeline')

@section('content')
    <div class="resource-heading">
        <div class="resource-heading-copy">
            <span class="welcome-label">ALUR PENJUALAN</span>
            <h1>Sales Pipeline</h1>
            <p class="muted">Perbarui tahap Lead dan simpan perubahan ke database.</p>
        </div>
        <a class="btn primary" href="{{ route('leads.create') }}">＋ Tambah Lead</a>
    </div>
    <div class="pipeline-board" tabindex="0" role="region" aria-label="Pipeline penjualan">
        @foreach($statuses as $status)
            <section class="pipeline-column panel">
                <header><span>{{ $status }}</span><strong>{{ ($leadsByStatus->get($status) ?? collect())->count() }}</strong></header>
                <div class="pipeline-cards">
                    @forelse($leadsByStatus->get($status, collect()) as $lead)
                        <article class="pipeline-card">
                            <a class="pipeline-card-title" href="{{ route('leads.edit', $lead) }}">{{ $lead->lead_title }}</a>
                            <p>{{ $lead->contact?->company_name ?: $lead->contact?->contact_person }}</p>
                            <small>{{ $lead->lead_code }} · {{ $lead->sales?->full_name ?? 'Belum ditentukan' }}</small>
                            <form method="POST" action="{{ route('pipeline.update', $lead) }}">
                                @csrf @method('PATCH')
                                <label class="sr-only" for="status-{{ $lead->lead_id }}">Tahap untuk {{ $lead->lead_title }}</label>
                                <select id="status-{{ $lead->lead_id }}" name="pipeline_status">
                                    @foreach($statuses as $nextStatus)
                                        <option value="{{ $nextStatus }}" @selected($status === $nextStatus)>{{ $nextStatus }}</option>
                                    @endforeach
                                </select>
                                <button class="btn primary" type="submit">Simpan tahap</button>
                            </form>
                        </article>
                    @empty
                        <p class="pipeline-empty">Belum ada Lead</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
@endsection
