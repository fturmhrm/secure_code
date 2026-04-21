{{-- Partial: Custom Error Pages Demo --}}

<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-file-earmark-x me-2"></i>
    <strong>Custom Error Pages.</strong> Laravel otomatis mencari view di <code>resources/views/errors/{status}.blade.php</code>.
    Custom error pages memberikan user experience yang lebih baik dan tidak mengekspos informasi teknis.
</div>

{{-- File Structure --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-folder2 me-2"></i>Struktur File Error Pages</span></div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>📁 resources/views/errors/
├── <span class="text-info">401.blade.php</span>    <span class="text-muted">← Unauthenticated</span>
├── <span class="text-warning">403.blade.php</span>    <span class="text-muted">← Forbidden</span>
├── <span class="text-info">404.blade.php</span>    <span class="text-muted">← Not Found</span>
├── <span class="text-warning">419.blade.php</span>    <span class="text-muted">← Page Expired (CSRF)</span>
├── <span class="text-warning">429.blade.php</span>    <span class="text-muted">← Too Many Requests</span>
├── <span class="text-danger">500.blade.php</span>    <span class="text-muted">← Server Error</span>
└── <span class="text-secondary">503.blade.php</span>    <span class="text-muted">← Service Unavailable</span></code></pre>
    </div>
</div>

{{-- Error Page Previews --}}
<div class="row g-3 mb-4">
    @php $pages = [
        ['code'=>'404','color'=>'info','title'=>'Page Not Found','msg'=>'The page you are looking for might have been removed.'],
        ['code'=>'403','color'=>'warning','title'=>'Access Denied','msg'=>"You don't have permission to access this resource."],
        ['code'=>'500','color'=>'danger','title'=>'Server Error','msg'=>'Oops! Something went wrong. Ref: err-550e8400'],
        ['code'=>'419','color'=>'secondary','title'=>'Session Expired','msg'=>'Your session has expired. Please refresh and try again.'],
        ['code'=>'429','color'=>'warning','title'=>'Slow Down!','msg'=>'Too many requests. Please wait before trying again.'],
        ['code'=>'503','color'=>'dark','title'=>'Under Maintenance','msg'=>"We're performing scheduled maintenance. Be back soon!"],
    ]; @endphp
    @foreach($pages as $p)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-0">
                <div class="px-3 py-2 bg-{{ $p['color'] }} rounded-top">
                    <span class="badge bg-light text-dark me-1">{{ $p['code'] }}</span>
                    <span class="text-white small">{{ $p['title'] }}</span>
                </div>
                <div class="text-center p-4 bg-light rounded-bottom">
                    <div class="h1 fw-bold text-{{ $p['color'] }} mb-2">{{ $p['code'] }}</div>
                    <h6 class="text-secondary mb-2">{{ $p['title'] }}</h6>
                    <p class="text-muted small mb-3">{{ $p['msg'] }}</p>
                    <a href="#" class="btn btn-{{ $p['color'] }} btn-sm disabled">Go Back</a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Example Code --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Contoh: 500.blade.php</span></div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">&lt;!-- resources/views/errors/500.blade.php --&gt;</span>
@@extends('layouts.error')
@@section('content')
&lt;div class="error-container text-center"&gt;
    &lt;h1 class="display-1 text-danger"&gt;500&lt;/h1&gt;
    &lt;h2&gt;Server Error&lt;/h2&gt;
    &lt;p class="text-muted"&gt;
        Oops! Something went wrong on our end.&lt;br&gt;
        Please try again later.
    &lt;/p&gt;

    <span class="text-muted">&lt;!-- Error ID untuk tracking (TANPA detail teknis) --&gt;</span>
    @@if(isset($errorId))
        &lt;p class="small text-muted"&gt;
            Reference: &lt;code&gt;@{{ $errorId }}&lt;/code&gt;
        &lt;/p&gt;
    @@endif

    &lt;a href="@{{ url('/') }}" class="btn btn-primary mt-3"&gt;
        Go to Homepage
    &lt;/a&gt;
&lt;/div&gt;
@@endsection</code></pre>
    </div>
</div>

<div class="alert alert-success border-0 shadow-sm small mb-0">
    <h6 class="fw-bold mb-2"><i class="bi bi-lightbulb me-1"></i>Tips untuk Custom Error Pages:</h6>
    <ul class="mb-0 ps-3">
        <li><strong>User-friendly:</strong> Gunakan bahasa yang mudah dipahami, bukan error teknis</li>
        <li><strong>Error ID:</strong> Sertakan reference ID untuk tracking tanpa expose detail</li>
        <li><strong>Navigation:</strong> Berikan link untuk kembali ke homepage</li>
        <li><strong>No technical details:</strong> JANGAN tampilkan stack trace, query, atau file path</li>
    </ul>
</div>
