@extends('layouts.app')
@section('title', 'Demo: Include & Each')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Include & Each</h4>
            <p class="text-muted small mb-0">Partial views dengan @@include, @@includeWhen, dan @@each.</p>
        </div>
        <a href="{{ route('demo-blade.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-1-circle me-2 text-primary"></i>@@include</h6>
                    <p class="text-muted small mb-3">Menyertakan partial view ke dalam view lain.</p>

                    <div class="small fw-semibold text-muted mb-2">Include dengan data:</div>
                    <div class="p-3 bg-light rounded mb-3 small">
                        @include('partials.flash-message')
                        <span class="text-success"><i class="bi bi-check me-1"></i>Flash messages partial berhasil di-include</span>
                    </div>

                    <div class="small fw-semibold text-muted mb-2">@@includeWhen (conditional include):</div>
                    <div class="p-3 bg-light rounded small">
                        @php $isAdmin = true; @endphp
                        @includeWhen($isAdmin, 'partials.navigation')
                        <span class="text-muted">Navigation partial di-include karena $isAdmin = true</span>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>@@include('partials.header')
@@include('partials.card', ['ticket' => $ticket])
@@includeWhen($isAdmin, 'partials.admin-menu')
@@includeIf('partials.maybe-exists')</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-2-circle me-2 text-success"></i>@@each (Loop Include)</h6>
                    <p class="text-muted small mb-3">Syntax: <code>@@each('view', $array, 'variableName', 'emptyView')</code></p>

                    <div class="small fw-semibold text-muted mb-2">Dengan data:</div>
                    <div class="table-responsive mb-3">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">ID</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Title</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Status</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                @each('partials.ticket-row', $tickets, 'ticket', 'partials.no-tickets')
                            </tbody>
                        </table>
                    </div>

                    <div class="small fw-semibold text-muted mb-2">Dengan data kosong:</div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">ID</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Title</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Status</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                @each('partials.ticket-row', $emptyTickets, 'ticket', 'partials.no-tickets')
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">{{-- Sama dengan forelse, tapi lebih ringkas: --}}</span>
@@each('partials.ticket-row', $tickets, 'ticket', 'partials.no-tickets')</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-file-code me-2 text-dark"></i>Contoh Partial Files</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="small fw-semibold text-muted mb-2">partials/ticket-row.blade.php</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;tr&gt;
    &lt;td&gt;@{{ $ticket->id }}&lt;/td&gt;
    &lt;td&gt;@{{ $ticket->title }}&lt;/td&gt;
    &lt;td&gt;
        &lt;span class="badge"&gt;
            @{{ $ticket->status }}
        &lt;/span&gt;
    &lt;/td&gt;
&lt;/tr&gt;</code></pre>
                </div>
                <div class="col-md-6">
                    <div class="small fw-semibold text-muted mb-2">partials/no-tickets.blade.php</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;tr&gt;
    &lt;td colspan="4" class="text-center"&gt;
        &lt;i class="bi bi-inbox"&gt;&lt;/i&gt;
        Tidak ada tiket.
    &lt;/td&gt;
&lt;/tr&gt;</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('demo-blade.components') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Sebelumnya</a>
        <a href="{{ route('demo-blade.stacks') }}" class="btn btn-primary btn-sm px-4">Lanjut: Stacks & Push <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
