@extends('layouts.app')
@section('title', 'Demo: Blade Directives')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Blade Directives</h4>
            <p class="text-muted small mb-0">Control flow, loop, dan conditional directives di Blade.</p>
        </div>
        <a href="{{ route('demo-blade.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-1-circle me-2 text-primary"></i>Conditional Directives</h6>

                    <div class="small fw-semibold text-muted mb-2">@@if / @@elseif / @@else</div>
                    <div class="p-3 bg-light rounded mb-3 small">
                        @if($user->role === 'admin')
                            <span class="text-success"><i class="bi bi-shield-check me-1"></i>Welcome, Admin! (role = admin)</span>
                        @elseif($user->role === 'moderator')
                            <span class="text-info"><i class="bi bi-person-badge me-1"></i>Welcome, Moderator!</span>
                        @else
                            <span class="text-muted"><i class="bi bi-person me-1"></i>Welcome, Guest!</span>
                        @endif
                    </div>

                    <div class="small fw-semibold text-muted mb-2">@@unless (kebalikan dari @@if)</div>
                    <div class="p-3 bg-light rounded mb-3 small">
                        @unless($user->role === 'guest')
                            <span><i class="bi bi-box-arrow-right me-1"></i>User bukan guest, tampilkan tombol logout</span>
                        @endunless
                    </div>

                    <div class="small fw-semibold text-muted mb-2">@@isset dan @@empty</div>
                    <div class="p-3 bg-light rounded small">
                        @isset($tickets)
                            <div class="text-success small"><i class="bi bi-check me-1"></i>Variable $tickets tersedia</div>
                        @endisset
                        @empty($tickets)
                            <div class="text-warning small"><i class="bi bi-exclamation me-1"></i>$tickets kosong</div>
                        @else
                            <div class="text-success small"><i class="bi bi-check me-1"></i>$tickets ada {{ count($tickets) }} item</div>
                        @endempty
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-2-circle me-2 text-secondary"></i>Switch Case</h6>
                    <div class="d-flex flex-column gap-2">
                        @foreach($tickets->take(3) as $ticket)
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="text-muted">{{ Str::limit($ticket->title, 25) }}:</span>
                            @switch($ticket->status)
                                @case('open') <span class="badge bg-warning-subtle text-warning">🟡 Open</span> @break
                                @case('in_progress') <span class="badge bg-info-subtle text-info">🔵 In Progress</span> @break
                                @case('closed') <span class="badge bg-success-subtle text-success">🟢 Closed</span> @break
                                @default <span class="badge bg-secondary-subtle text-secondary">Unknown</span>
                            @endswitch
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-3-circle me-2 text-success"></i>Loop Directives — @@foreach dengan $loop</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 text-muted fw-bold">iteration</th>
                                    <th class="border-0 py-2 text-muted fw-bold">Title</th>
                                    <th class="border-0 py-2 text-center text-muted fw-bold">first</th>
                                    <th class="border-0 py-2 text-center text-muted fw-bold">last</th>
                                    <th class="border-0 py-2 text-center text-muted fw-bold">even</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                <tr class="{{ $loop->even ? 'bg-light' : '' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ Str::limit($ticket->title, 20) }}</td>
                                    <td class="text-center">{{ $loop->first ? '✅' : '❌' }}</td>
                                    <td class="text-center">{{ $loop->last ? '✅' : '❌' }}</td>
                                    <td class="text-center">{{ $loop->even ? '✅' : '❌' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-muted mt-2" style="font-size:0.72rem">Total: {{ $tickets->count() }} items</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-4-circle me-2 text-info"></i>@@forelse (dengan empty state)</h6>
                    <div class="small fw-semibold text-muted mb-2">Data tersedia:</div>
                    <div class="d-flex flex-column gap-1 mb-3">
                        @forelse($tickets->take(3) as $ticket)
                        <div class="p-2 rounded-3 bg-light small">{{ $loop->iteration }}. {{ Str::limit($ticket->title, 30) }}</div>
                        @empty
                        <div class="p-2 rounded-3 bg-light small text-muted text-center">Tidak ada data</div>
                        @endforelse
                    </div>
                    <div class="small fw-semibold text-muted mb-2">Data kosong (simulasi):</div>
                    @forelse([] as $item)
                    <div class="p-2 rounded-3 bg-light small">{{ $item }}</div>
                    @empty
                    <div class="p-2 rounded-3 bg-light small text-muted text-center"><i class="bi bi-inbox me-1"></i>Tidak ada data</div>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Contoh Kode</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>@@foreach($tickets as $ticket)
    &lt;tr class="@{{ $loop->even ? 'bg-gray' : '' }}"&gt;
        &lt;td&gt;@{{ $loop->iteration }}&lt;/td&gt;
        &lt;td&gt;@{{ $ticket->title }}&lt;/td&gt;
        @@if($loop->first)
            &lt;td&gt;Ini item pertama!&lt;/td&gt;
        @@endif
        @@if($loop->last)
            &lt;td&gt;Total: @{{ $loop->count }} items&lt;/td&gt;
        @@endif
    &lt;/tr&gt;
@@endforeach</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('demo-blade.index') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Menu</a>
        <a href="{{ route('demo-blade.components') }}" class="btn btn-primary btn-sm px-4">Lanjut: Components <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
