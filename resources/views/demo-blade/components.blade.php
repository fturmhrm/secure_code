@extends('layouts.app')
@section('title', 'Demo: Blade Components')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Blade Components</h4>
            <p class="text-muted small mb-0">Anonymous components, props, dan slots di Blade.</p>
        </div>
        <a href="{{ route('demo-blade.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1"><i class="bi bi-1-circle me-2 text-primary"></i>Alert Component</h6>
                    <p class="text-muted small mb-3"><code>resources/views/components/alert.blade.php</code></p>
                    <x-alert type="success" message="Ini adalah alert sukses!" />
                    <x-alert type="danger" message="Ini adalah alert error!" />
                    <x-alert type="warning" message="Ini adalah alert warning!" />
                    <x-alert type="info" message="Ini adalah alert info!" :dismissible="false" />
                </div>
                <div class="card-footer bg-light border-0">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;x-alert type="success" message="Pesan sukses!" /&gt;
&lt;x-alert type="danger" :message="$errorVar" /&gt;
&lt;x-alert type="info" message="Info" :dismissible="false" /&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1"><i class="bi bi-2-circle me-2 text-secondary"></i>Badge Component</h6>
                    <p class="text-muted small mb-3"><code>resources/views/components/badge.blade.php</code></p>
                    <div class="d-flex gap-2 flex-wrap mb-3">
                        <x-badge type="primary">Primary</x-badge>
                        <x-badge type="secondary">Secondary</x-badge>
                        <x-badge type="success">Success</x-badge>
                        <x-badge type="danger">Danger</x-badge>
                        <x-badge type="warning">Warning</x-badge>
                        <x-badge type="info">Info</x-badge>
                    </div>
                    <div class="small fw-semibold text-muted mb-2">Dengan pill style:</div>
                    <div class="d-flex gap-2 flex-wrap">
                        <x-badge type="primary" :pill="true">Pill Badge</x-badge>
                        <x-badge type="success" :pill="true">Another Pill</x-badge>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;x-badge type="success"&gt;Label&lt;/x-badge&gt;
&lt;x-badge type="danger" :pill="true"&gt;Pill&lt;/x-badge&gt;</code></pre>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1"><i class="bi bi-3-circle me-2 text-success"></i>Card Component (dengan Slot)</h6>
                    <p class="text-muted small mb-3"><code>resources/views/components/card.blade.php</code></p>
                    <x-card title="Judul Card">
                        <p>Ini adalah konten di dalam <strong>slot</strong> default.</p>
                        <p class="mb-0">Slot memungkinkan kita memasukkan HTML apapun ke dalam component.</p>
                    </x-card>
                    <div class="mt-3">
                        <x-card title="Card dengan Attributes" class="border-primary">
                            <p class="mb-0">Card ini memiliki class tambahan <code>border-primary</code></p>
                        </x-card>
                    </div>
                </div>
                <div class="card-footer bg-light border-0">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;x-card title="Judul"&gt;
    &lt;p&gt;Konten dalam slot&lt;/p&gt;
&lt;/x-card&gt;

&lt;x-card title="Custom" class="border-primary"&gt;
    Dengan attributes tambahan
&lt;/x-card&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-1"><i class="bi bi-4-circle me-2 text-info"></i>Ticket Card Component</h6>
                    <p class="text-muted small mb-3"><code>resources/views/components/ticket-card.blade.php</code></p>
                    <x-ticket-card :ticket="$ticket">
                        <p class="mb-2">{{ Str::limit($ticket->description ?? 'Deskripsi tiket...', 100) }}</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                    </x-ticket-card>
                </div>
                <div class="card-footer bg-light border-0">
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>&lt;x-ticket-card :ticket="$ticket"&gt;
    &lt;p&gt;@{{ $ticket->description }}&lt;/p&gt;
    &lt;a href="#"&gt;Lihat Detail&lt;/a&gt;
&lt;/x-ticket-card&gt;</code></pre>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Anatomi Component</span></div>
                    <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>@@props(['type' => 'info', 'message', 'dismissible' => true])

&lt;div @{{ $attributes->merge(['class' => 'alert alert-' . $type]) }}&gt;
    @{{ $message }}
    @@if($dismissible)
        &lt;button type="button" class="btn-close"&gt;&lt;/button&gt;
    @@endif
&lt;/div&gt;

&lt;x-alert type="success" message="Berhasil!" /&gt;
&lt;x-alert type="danger" :message="$error" class="mt-3" /&gt;</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('demo-blade.directives') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Sebelumnya</a>
        <a href="{{ route('demo-blade.includes') }}" class="btn btn-primary btn-sm px-4">Lanjut: Include & Each <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
