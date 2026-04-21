{{-- Partial: Complete Exception Handler --}}

<div class="alert alert-success border-0 shadow-sm small mb-4">
    <i class="bi bi-check2-all me-2"></i>
    <strong>Complete Exception Handler — Production Ready.</strong>
    Berikut adalah contoh lengkap Exception Handler yang aman untuk production.
    Copy dan sesuaikan dengan kebutuhan aplikasi Anda.
</div>

{{-- File Structure --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-folder2 me-2"></i>File Structure</span></div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>📁 app/Exceptions/
└── <span class="text-warning">Handler.php</span>  <span class="text-muted">← File utama exception handler</span>

📁 resources/views/errors/
├── <span class="text-info">401.blade.php</span>, <span class="text-warning">403.blade.php</span>, <span class="text-info">404.blade.php</span>
├── <span class="text-warning">419.blade.php</span>, <span class="text-warning">429.blade.php</span>
├── <span class="text-danger">500.blade.php</span>, <span class="text-secondary">503.blade.php</span>

📁 app/Http/Middleware/
└── <span class="text-warning">SecureHeaders.php</span>  <span class="text-muted">← Hide server info</span></code></pre>
    </div>
</div>

{{-- Part 1 --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
            <span class="badge bg-primary">1/4</span>
            <span class="text-muted small font-monospace">Class Structure & Properties</span>
        </div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// app/Exceptions/Handler.php</span>

<span class="text-primary">namespace</span> App\Exceptions;
<span class="text-primary">use</span> Illuminate\Foundation\Exceptions\Handler <span class="text-primary">as</span> ExceptionHandler;
<span class="text-primary">use</span> Illuminate\Auth\AuthenticationException;
<span class="text-primary">use</span> Illuminate\Auth\Access\AuthorizationException;
<span class="text-primary">use</span> Illuminate\Database\Eloquent\ModelNotFoundException;
<span class="text-primary">use</span> Illuminate\Validation\ValidationException;
<span class="text-primary">use</span> Illuminate\Database\QueryException;
<span class="text-primary">use</span> Illuminate\Http\Exceptions\ThrottleRequestsException;
<span class="text-primary">use</span> Illuminate\Support\Str;
<span class="text-primary">use</span> Illuminate\Support\Facades\Log;
<span class="text-primary">use</span> Throwable;

<span class="text-primary">class</span> <span class="text-warning">Handler</span> <span class="text-primary">extends</span> ExceptionHandler
{
    <span class="text-primary">protected</span> $dontReport = [
        AuthenticationException::<span class="text-primary">class</span>,
        AuthorizationException::<span class="text-primary">class</span>,
        ModelNotFoundException::<span class="text-primary">class</span>,
        ValidationException::<span class="text-primary">class</span>,
        ThrottleRequestsException::<span class="text-primary">class</span>,
    ];

    <span class="text-primary">protected</span> $dontFlash = [
        <span class="text-success">'password'</span>, <span class="text-success">'password_confirmation'</span>,
        <span class="text-success">'current_password'</span>, <span class="text-success">'token'</span>, <span class="text-success">'secret'</span>,
    ];
}</code></pre>
    </div>
</div>

{{-- Part 2 --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
            <span class="badge bg-primary">2/4</span>
            <span class="text-muted small font-monospace">register() Method</span>
        </div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-primary">public function</span> <span class="text-info">register</span>(): <span class="text-primary">void</span>
{
    <span class="text-muted">// 1. Report ke external service (Sentry/Bugsnag)</span>
    $this-><span class="text-info">reportable</span>(function (Throwable $e) {
        if (app()-><span class="text-info">bound</span>(<span class="text-success">'sentry'</span>)) {
            app(<span class="text-success">'sentry'</span>)-><span class="text-info">captureException</span>($e);
        }
    });

    <span class="text-muted">// 2. Handle Database Errors</span>
    $this-><span class="text-info">renderable</span>(function (QueryException $e, $request) {
        $errorId = $this-><span class="text-info">logErrorWithId</span>($e, $request);
        if ($request-><span class="text-info">expectsJson</span>()) {
            return response()-><span class="text-info">json</span>([
                'success' => false, 'message' => <span class="text-success">'A database error occurred'</span>, 'error_id' => $errorId
            ], 500);
        }
        return response()-><span class="text-info">view</span>(<span class="text-success">'errors.500'</span>, ['errorId' => $errorId], 500);
    });

    <span class="text-muted">// 3. Handle 404 Not Found</span>
    $this-><span class="text-info">renderable</span>(function (ModelNotFoundException $e, $request) {
        if ($request-><span class="text-info">expectsJson</span>()) {
            return response()-><span class="text-info">json</span>(['success' => false, 'message' => <span class="text-success">'Resource not found'</span>], 404);
        }
    });

    <span class="text-muted">// 4. Handle Rate Limiting</span>
    $this-><span class="text-info">renderable</span>(function (ThrottleRequestsException $e, $request) {
        if ($request-><span class="text-info">expectsJson</span>()) {
            return response()-><span class="text-info">json</span>([
                'success' => false, 'message' => <span class="text-success">'Too many requests. Please slow down.'</span>
            ], 429);
        }
    });
}</code></pre>
    </div>
</div>

{{-- Part 3 --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
            <span class="badge bg-primary">3/4</span>
            <span class="text-muted small font-monospace">Helper Methods</span>
        </div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-primary">private function</span> <span class="text-info">logErrorWithId</span>(Throwable $e, $request): <span class="text-warning">string</span>
{
    $errorId = <span class="text-success">'err-'</span> . Str::<span class="text-info">uuid</span>()-><span class="text-info">toString</span>();
    Log::<span class="text-info">error</span>("Exception [{$errorId}]", [
        'error_id' => $errorId, 'message' => $e-><span class="text-info">getMessage</span>(),
        'file'     => $e-><span class="text-info">getFile</span>(), 'line' => $e-><span class="text-info">getLine</span>(),
        'trace'    => $e-><span class="text-info">getTraceAsString</span>(),
        'url'      => $request-><span class="text-info">fullUrl</span>(), 'user_id' => auth()-><span class="text-info">id</span>(),
        'ip'       => $request-><span class="text-info">ip</span>(),
    ]);
    return $errorId;
}

<span class="text-primary">private function</span> <span class="text-info">getStatusCode</span>(Throwable $e): <span class="text-warning">int</span>
{
    if (method_exists($e, <span class="text-success">'getStatusCode'</span>)) return $e-><span class="text-info">getStatusCode</span>();
    return match(true) {
        $e instanceof AuthenticationException => 401,
        $e instanceof AuthorizationException  => 403,
        $e instanceof ModelNotFoundException  => 404,
        $e instanceof ValidationException     => 422,
        $e instanceof ThrottleRequestsException => 429,
        default => 500
    };
}

<span class="text-primary">private function</span> <span class="text-info">getGenericMessage</span>(<span class="text-warning">int</span> $code): <span class="text-warning">string</span>
{
    return match($code) {
        401 => <span class="text-success">'Please login to continue'</span>,
        403 => <span class="text-success">'You do not have permission'</span>,
        404 => <span class="text-success">'Resource not found'</span>,
        422 => <span class="text-success">'Validation failed'</span>,
        429 => <span class="text-success">'Too many requests'</span>,
        500 => <span class="text-success">'Server error'</span>,
        default => <span class="text-success">'An error occurred'</span>
    };
}</code></pre>
    </div>
</div>

{{-- Part 4 --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top d-flex align-items-center gap-2">
            <span class="badge bg-primary">4/4</span>
            <span class="text-muted small font-monospace">render() Method — Final</span>
        </div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-primary">public function</span> <span class="text-info">render</span>($request, Throwable $e)
{
    <span class="text-muted">// Development: tampilkan detail untuk debugging</span>
    if (config(<span class="text-success">'app.debug'</span>)) {
        return parent::<span class="text-info">render</span>($request, $e);
    }

    <span class="text-muted">// Skip untuk validation (sudah di-handle Laravel)</span>
    if ($e instanceof ValidationException) {
        return parent::<span class="text-info">render</span>($request, $e);
    }

    <span class="text-muted">// Production: log detail, return generic</span>
    $statusCode = $this-><span class="text-info">getStatusCode</span>($e);
    $errorId = null;

    <span class="text-muted">// Hanya log untuk 500 errors (server errors)</span>
    if ($statusCode >= 500) {
        $errorId = $this-><span class="text-info">logErrorWithId</span>($e, $request);
    }

    <span class="text-muted">// API Response</span>
    if ($request-><span class="text-info">expectsJson</span>()) {
        $response = ['success' => false, 'message' => $this-><span class="text-info">getGenericMessage</span>($statusCode)];
        if ($errorId) $response[<span class="text-success">'error_id'</span>] = $errorId;
        return response()-><span class="text-info">json</span>($response, $statusCode);
    }

    <span class="text-muted">// Web Response</span>
    $viewData = $errorId ? [<span class="text-success">'errorId'</span> => $errorId] : [];
    if (view()-><span class="text-info">exists</span>("errors.{$statusCode}")) {
        return response()-><span class="text-info">view</span>("errors.{$statusCode}", $viewData, $statusCode);
    }
    return response()-><span class="text-info">view</span>(<span class="text-success">'errors.500'</span>, $viewData, $statusCode);
}</code></pre>
    </div>
</div>

{{-- Quick Reference --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-lightning me-2 text-success"></i>Quick Reference</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light">
                    <div class="fw-semibold small mb-2"><i class="bi bi-1-circle text-primary me-1"></i>Properties</div>
                    <ul class="small text-muted mb-0 ps-3">
                        <li><code>$dontReport</code> — Skip logging</li>
                        <li><code>$dontFlash</code> — Mask input</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light">
                    <div class="fw-semibold small mb-2"><i class="bi bi-2-circle text-primary me-1"></i>Methods</div>
                    <ul class="small text-muted mb-0 ps-3">
                        <li><code>register()</code> — Setup handlers</li>
                        <li><code>render()</code> — Return response</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-3 bg-light">
                    <div class="fw-semibold small mb-2"><i class="bi bi-3-circle text-primary me-1"></i>Callbacks</div>
                    <ul class="small text-muted mb-0 ps-3">
                        <li><code>reportable()</code> — Log/Send</li>
                        <li><code>renderable()</code> — Custom response</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
