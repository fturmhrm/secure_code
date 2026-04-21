{{-- Partial: Error ID Pattern --}}

<div class="alert alert-primary border-0 shadow-sm small mb-4">
    <i class="bi bi-bookmark-star me-2"></i>
    <strong>Error ID Pattern — Best Practice.</strong>
    Teknik memberikan ID unik untuk setiap error, sehingga user bisa report error tanpa kita expose detail teknis.
    Support team bisa cari error di log menggunakan ID tersebut.
</div>

{{-- Visual Concept --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-diagram-2 me-2 text-primary"></i>Konsep Error ID</h6>
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="px-3 py-2 bg-info rounded-top"><span class="text-white small"><i class="bi bi-person me-1"></i>Yang User Lihat</span></div>
                        <div class="text-center p-4 bg-light rounded-bottom">
                            <div class="display-1 text-danger mb-2">500</div>
                            <h6>Server Error</h6>
                            <p class="text-muted small">Oops! Something went wrong.</p>
                            <div class="alert alert-secondary py-2 small mb-2">
                                Reference: <code>err-550e8400-e29b-41d4</code>
                            </div>
                            <div class="text-muted" style="font-size:0.72rem">User bisa report ID ini ke support</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 text-center">
                <i class="bi bi-arrow-left-right fs-2 text-primary"></i>
                <div class="text-muted small mt-1">Linked by ID</div>
            </div>
            <div class="col-md-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="px-3 py-2 bg-success rounded-top"><span class="text-white small"><i class="bi bi-terminal me-1"></i>Yang Developer Lihat (Log)</span></div>
                        <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.7rem"><code>[2024-01-15 10:30:45] ERROR: <span class="text-warning">err-550e8400-e29b-41d4</span>
Message: SQLSTATE[23000] Duplicate entry...
SQL: INSERT INTO users (email)...
File: TicketController.php:45
User ID: 123
IP: 192.168.1.100
URL: /api/tickets</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Why Use Error ID --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-check-circle me-2 text-success"></i>Keuntungan Error ID</h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li><strong>Tracking:</strong> Mudah cari error di log file</li>
                    <li><strong>Correlation:</strong> Link user report dengan detail teknis</li>
                    <li><strong>Security:</strong> Tidak expose info sensitif ke user</li>
                    <li><strong>Support:</strong> User bisa report dengan ID saja</li>
                    <li><strong>Analytics:</strong> Track error patterns</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 border-info border-opacity-25">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-code-slash me-2 text-info"></i>Format Error ID</h6>
                <ul class="small text-muted ps-3 mb-3">
                    <li><code>err-550e8400-e29b-41d4</code> (UUID)</li>
                    <li><code>ERR-20240115-103045-ABC123</code> (Timestamp)</li>
                    <li><code>REF-XXXXXX</code> (Random string)</li>
                </ul>
                <div class="alert alert-warning border-0 small mb-0 py-2">
                    <i class="bi bi-lightbulb me-1"></i>UUID recommended karena unique & standard
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Implementation --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>Implementasi Error ID Pattern</span></div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// app/Exceptions/Handler.php</span>

<span class="text-primary">private function</span> <span class="text-info">logErrorWithId</span>(Throwable $e, $request): <span class="text-warning">string</span>
{
    <span class="text-success">// Generate unique ID</span>
    $errorId = <span class="text-success">'err-'</span> . Str::<span class="text-info">uuid</span>()-><span class="text-info">toString</span>();

    <span class="text-success">// Log SEMUA detail ke internal log</span>
    Log::<span class="text-info">error</span>("Exception [{$errorId}]", [
        'error_id'   => $errorId,
        'message'    => $e-><span class="text-info">getMessage</span>(),
        'exception'  => <span class="text-info">get_class</span>($e),
        'file'       => $e-><span class="text-info">getFile</span>(),
        'line'       => $e-><span class="text-info">getLine</span>(),
        'trace'      => $e-><span class="text-info">getTraceAsString</span>(),
        'url'        => $request-><span class="text-info">fullUrl</span>(),
        'user_id'    => auth()-><span class="text-info">id</span>(),
        'ip'         => $request-><span class="text-info">ip</span>(),
    ]);

    return $errorId;
}

<span class="text-primary">public function</span> <span class="text-info">render</span>($request, Throwable $e)
{
    if (config(<span class="text-success">'app.debug'</span>)) {
        return parent::<span class="text-info">render</span>($request, $e);
    }

    $errorId = $this-><span class="text-info">logErrorWithId</span>($e, $request);

    if ($request-><span class="text-info">expectsJson</span>()) {
        return response()-><span class="text-info">json</span>([
            'success'  => false,
            'message'  => <span class="text-success">'An error occurred'</span>,
            'error_id' => $errorId  <span class="text-success">// ✅ Kirim ID ke user</span>
        ], 500);
    }

    return response()-><span class="text-info">view</span>(<span class="text-success">'errors.500'</span>, [
        'errorId' => $errorId  <span class="text-success">// ✅ Pass ke view</span>
    ], 500);
}</code></pre>
    </div>
</div>

{{-- Search Log --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-search me-2 text-warning"></i>Cara Cari Error di Log</h6>
        <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-muted"># Di server, cari error ID di log file</span>
grep <span class="text-warning">"err-550e8400-e29b-41d4"</span> /var/log/laravel.log

<span class="text-muted"># Output: semua detail error termasuk stack trace</span></code></pre>
    </div>
</div>
