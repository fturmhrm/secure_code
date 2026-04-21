@extends('layouts.app')
@section('title', 'Implementasi RBAC')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Implementasi Middleware & Gates</h4>
        <p class="text-muted small mb-0">Cara kerja RBAC di Laravel melalui Middleware dan Gate.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Route Middleware (web.php)</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.75rem"><code>// Hanya Admin
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/users', [...]);
    });

// Admin ATAU Staff
Route::get('/reports', [...])
    ->middleware(['auth', 'role:staff,admin']);</code></pre>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Blade Directives</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.75rem"><code>{{ '@' }}canany(['access-admin', 'view-reports'])
    &lt;li&gt;Management Menu&lt;/li&gt;

    {{ '@' }}can('access-admin')
        &lt;li&gt;Kelola User&lt;/li&gt;
        &lt;li&gt;Semua Tiket&lt;/li&gt;
    {{ '@' }}endcan

{{ '@' }}endcanany</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
