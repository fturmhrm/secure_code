{{-- Partial: Exception Handler Introduction --}}

<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-code-slash me-2"></i>
    <strong>Laravel Exception Handler.</strong> File <code>app/Exceptions/Handler.php</code> adalah pusat penanganan semua exception di Laravel.
    Di sini kita bisa mengatur bagaimana error di-log dan di-render ke user.
</div>

{{-- Visual Concept --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2 text-primary"></i>Bagaimana Exception Handler Bekerja?</h6>
        <div class="row text-center align-items-center g-3">
            <div class="col">
                <div class="p-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25">
                    <i class="bi bi-exclamation-triangle text-danger fs-2 d-block mb-1"></i>
                    <div class="small fw-semibold">Exception Terjadi</div>
                </div>
            </div>
            <div class="col-auto"><i class="bi bi-arrow-right fs-4 text-muted"></i></div>
            <div class="col">
                <div class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25">
                    <i class="bi bi-funnel text-warning fs-2 d-block mb-1"></i>
                    <div class="small fw-semibold">Handler.php</div>
                </div>
            </div>
            <div class="col-auto"><i class="bi bi-arrow-right fs-4 text-muted"></i></div>
            <div class="col">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-2 rounded-3 bg-info bg-opacity-10 border border-info border-opacity-25 small">
                            <i class="bi bi-journal-text text-info d-block"></i>Log
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25 small">
                            <i class="bi bi-display text-success d-block"></i>Response
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-auto"><i class="bi bi-arrow-right fs-4 text-muted"></i></div>
            <div class="col">
                <div class="p-3 rounded-3 bg-light">
                    <i class="bi bi-person text-primary fs-2 d-block mb-1"></i>
                    <div class="small fw-semibold">User</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Key Concepts --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-key me-2 text-info"></i>Konsep Penting</h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li><strong>$dontReport</strong> — Exception yang tidak perlu di-log</li>
                    <li><strong>$dontFlash</strong> — Input yang di-mask (password, dll)</li>
                    <li><strong>register()</strong> — Setup custom handlers</li>
                    <li><strong>render()</strong> — Tentukan response ke user</li>
                    <li><strong>reportable()</strong> — Kirim ke logging service</li>
                    <li><strong>renderable()</strong> — Custom response per exception</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-lightbulb me-2 text-warning"></i>Prinsip Utama</h6>
                <ol class="small text-muted ps-3 mb-3">
                    <li><strong>Log detail internal</strong> — Untuk debugging</li>
                    <li><strong>Return generic</strong> — Ke user</li>
                    <li><strong>Error ID</strong> — Link user ke log</li>
                    <li><strong>Different per env</strong> — Dev vs Prod</li>
                </ol>
                <div class="alert alert-danger border-0 small mb-0 py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>JANGAN</strong> tampilkan stack trace, SQL, atau file path ke user!
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Handler Structure --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-file-earmark-code me-2"></i>Struktur Dasar Handler.php</span></div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// app/Exceptions/Handler.php</span>

<span class="text-primary">namespace</span> App\Exceptions;
<span class="text-primary">use</span> Illuminate\Foundation\Exceptions\Handler <span class="text-primary">as</span> ExceptionHandler;

<span class="text-primary">class</span> <span class="text-warning">Handler</span> <span class="text-primary">extends</span> ExceptionHandler
{
    <span class="text-muted">// Exceptions yang TIDAK perlu di-report (normal flow)</span>
    <span class="text-primary">protected</span> $dontReport = [
        AuthenticationException::<span class="text-primary">class</span>,
        AuthorizationException::<span class="text-primary">class</span>,
        ModelNotFoundException::<span class="text-primary">class</span>,
        ValidationException::<span class="text-primary">class</span>,
    ];

    <span class="text-muted">// Input yang TIDAK boleh di-log (sensitive data)</span>
    <span class="text-primary">protected</span> $dontFlash = [
        <span class="text-success">'password'</span>, <span class="text-success">'password_confirmation'</span>, <span class="text-success">'current_password'</span>,
    ];

    <span class="text-primary">public function</span> <span class="text-info">register</span>(): <span class="text-primary">void</span>
    {
        <span class="text-muted">// Setup custom handlers di sini</span>
    }

    <span class="text-primary">public function</span> <span class="text-info">render</span>($request, Throwable $e)
    {
        <span class="text-muted">// Custom rendering di sini</span>
        <span class="text-primary">return</span> parent::<span class="text-info">render</span>($request, $e);
    }
}</code></pre>
    </div>
</div>

{{-- Production vs Development --}}
<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 border-warning border-opacity-25">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-laptop me-2 text-warning"></i>Development (APP_DEBUG=true)</h6>
                <p class="text-muted small mb-3">Tampilkan detail untuk membantu debugging:</p>
                <ul class="small text-muted ps-3 mb-3">
                    <li>✅ Whoops error page</li>
                    <li>✅ Stack trace lengkap</li>
                    <li>✅ Environment variables</li>
                    <li>✅ Query log & file paths</li>
                </ul>
                <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>return parent::render($request, $e);</code></pre>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-server me-2 text-success"></i>Production (APP_DEBUG=false)</h6>
                <p class="text-muted small mb-3">Sembunyikan detail dari user:</p>
                <ul class="small text-muted ps-3 mb-3">
                    <li>✅ Custom error page</li>
                    <li>✅ Generic message + Error ID</li>
                    <li>❌ NO stack trace</li>
                    <li>❌ NO file paths</li>
                </ul>
                <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>return response()->view('errors.500');</code></pre>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-success border-0 shadow-sm small mt-4 mb-0">
    <i class="bi bi-arrow-right-circle me-1"></i>
    <strong>Selanjutnya:</strong> Pelajari cara handle Validation & Database exceptions di tab
    <a href="#" onclick="showTab('validation-db-tab')" class="alert-link">"Validation & DB"</a>,
    atau lihat kode lengkap di tab <a href="#" onclick="showTab('complete-handler-tab')" class="alert-link">"Complete"</a>.
</div>
