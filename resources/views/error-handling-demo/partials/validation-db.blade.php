{{-- Partial: Validation & Database Exception Handling --}}

<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-database-exclamation me-2"></i>
    <strong>Handle Validation & Database Errors.</strong>
    Validation errors <strong>boleh</strong> detail karena membantu user memperbaiki input.
    Database errors <strong>harus</strong> disembunyikan karena mengandung informasi sensitif.
</div>

{{-- Validation Exception --}}
<div class="card border-0 shadow-sm mb-4 border-success border-opacity-25">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-success rounded-top d-flex align-items-center gap-2">
            <i class="bi bi-check-circle text-white"></i>
            <span class="text-white fw-semibold small">Handle ValidationException — Boleh Detail</span>
        </div>
        <div class="p-4">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <h6 class="fw-semibold small mb-2"><i class="bi bi-lightbulb me-1 text-warning"></i>Kenapa Boleh Detail?</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Membantu user memperbaiki input</li>
                        <li>Tidak mengandung info internal sistem</li>
                        <li>Meningkatkan UX</li>
                        <li>Laravel sudah handle secara aman</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-semibold small mb-2"><i class="bi bi-chat-square-text me-1 text-info"></i>Contoh Response:</h6>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.72rem"><code>{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["Email harus valid."],
    "password": ["Minimal 8 karakter."]
  }
}</code></pre>
                </div>
            </div>
            <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// Di Handler.php - register() method</span>
$this-><span class="text-info">renderable</span>(function (ValidationException $e, $request) {
    if ($request-><span class="text-info">expectsJson</span>()) {
        return response()-><span class="text-info">json</span>([
            'success' => false,
            'message' => 'Validation failed',
            'errors'  => $e-><span class="text-info">errors</span>()  <span class="text-success">// ✅ Boleh tampilkan</span>
        ], 422);
    }
});</code></pre>
        </div>
    </div>
</div>

{{-- Database Exception --}}
<div class="card border-0 shadow-sm mb-4 border-danger border-opacity-25">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-danger rounded-top d-flex align-items-center gap-2">
            <i class="bi bi-x-circle text-white"></i>
            <span class="text-white fw-semibold small">Handle QueryException (Database) — HARUS Disembunyikan</span>
        </div>
        <div class="p-4">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <h6 class="fw-semibold small text-danger mb-2">❌ JANGAN Seperti Ini:</h6>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-2 small" style="font-size:0.72rem"><code>{
  "error": "SQLSTATE[23000]: Duplicate entry
  'admin@company.com' for key 'users_email_unique'",
  "query": "INSERT INTO users (email, password)..."
}</code></pre>
                    <ul class="small text-danger ps-3 mb-0">
                        <li>Expose nama tabel: <code>users</code></li>
                        <li>Expose kolom: <code>email</code></li>
                        <li>Expose SQL query lengkap</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-semibold small text-success mb-2">✅ Seperti Ini:</h6>
                    <pre class="bg-dark text-light p-2 rounded-3 mb-2 small" style="font-size:0.72rem"><code>{
  "success": false,
  "message": "A database error occurred",
  "error_id": "err-550e8400-e29b"
}</code></pre>
                    <ul class="small text-success ps-3 mb-0">
                        <li>Message generic</li>
                        <li>Error ID untuk tracking</li>
                        <li>Detail HANYA di internal log</li>
                    </ul>
                </div>
            </div>
            <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// Di Handler.php - register() method</span>
$this-><span class="text-info">renderable</span>(function (QueryException $e, $request) {
    $errorId = <span class="text-success">'err-'</span> . Str::<span class="text-info">uuid</span>();

    <span class="text-success">// Log detail INTERNAL saja</span>
    Log::<span class="text-info">error</span>("Database Error {$errorId}", [
        'message'  => $e-><span class="text-info">getMessage</span>(),
        'sql'      => $e-><span class="text-info">getSql</span>(),
        'bindings' => $e-><span class="text-info">getBindings</span>(),
    ]);

    <span class="text-success">// Return GENERIC ke user</span>
    if ($request-><span class="text-info">expectsJson</span>()) {
        return response()-><span class="text-info">json</span>([
            'success'  => false,
            'message'  => <span class="text-success">'A database error occurred'</span>,
            'error_id' => $errorId
        ], 500);
    }
    return response()-><span class="text-info">view</span>(<span class="text-success">'errors.500'</span>, ['errorId' => $errorId], 500);
});</code></pre>
        </div>
    </div>
</div>

{{-- Other Exceptions --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Exception Lain yang Perlu Di-Handle</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 py-2 text-muted fw-bold">EXCEPTION</th>
                        <th class="border-0 py-2 text-muted fw-bold">STATUS</th>
                        <th class="border-0 py-2 text-muted fw-bold">MESSAGE KE USER</th>
                        <th class="border-0 py-2 text-muted fw-bold">LOG?</th>
                    </tr>
                </thead>
                <tbody>
                    @php $exceptions = [
                        ['ModelNotFoundException','404','Resource not found','Optional'],
                        ['AuthenticationException','401','Unauthenticated','No'],
                        ['AuthorizationException','403','Forbidden','Yes'],
                        ['QueryException','500','A database error occurred','YES!'],
                        ['ThrottleRequestsException','429','Too many requests','Yes'],
                        ['Exception (Generic)','500','An error occurred','YES!'],
                    ]; @endphp
                    @foreach($exceptions as $e)
                    <tr>
                        <td><code style="font-size:0.7rem">{{ $e[0] }}</code></td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $e[1] }}</span></td>
                        <td class="text-muted">{{ $e[2] }}</td>
                        <td><span class="badge {{ $e[3] === 'YES!' ? 'bg-success-subtle text-success' : ($e[3] === 'No' ? 'bg-secondary-subtle text-secondary' : 'bg-warning-subtle text-warning') }}">{{ $e[3] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
