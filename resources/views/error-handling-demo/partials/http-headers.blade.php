{{-- Partial: HTTP Headers Demo --}}

<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-hdd-network me-2"></i>
    <strong>HTTP Headers & Server Information.</strong>
    HTTP response headers dapat mengekspos informasi tentang server, framework, dan versi software.
    Attacker dapat menggunakan informasi ini untuk mencari vulnerability yang sudah diketahui (CVE).
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-danger rounded-top"><span class="text-white fw-semibold small">❌ VULNERABLE Headers</span></div>
                <div class="p-4">
                    <p class="text-muted small mb-2"><code>curl -I https://vulnerable-app.com</code></p>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-3 small" style="font-size:0.72rem"><code>HTTP/1.1 200 OK
<span class="text-danger">Server: Apache/2.4.54 (Ubuntu)</span>
<span class="text-danger">X-Powered-By: PHP/8.2.0</span>
<span class="text-danger">X-Laravel-Debug: true</span>
Content-Type: text/html; charset=UTF-8</code></pre>
                    <ul class="small text-danger ps-3 mb-0">
                        <li><code>Server: Apache/2.4.54</code> → Versi Apache & OS</li>
                        <li><code>X-Powered-By: PHP/8.2.0</code> → Versi PHP</li>
                        <li><code>X-Laravel-Debug: true</code> → Framework & debug mode</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-success rounded-top"><span class="text-white fw-semibold small">✅ SECURE Headers</span></div>
                <div class="p-4">
                    <p class="text-muted small mb-2"><code>curl -I https://secure-app.com</code></p>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-3 small" style="font-size:0.72rem"><code>HTTP/1.1 200 OK
<span class="text-success">Server: nginx</span>
Content-Type: text/html; charset=UTF-8
<span class="text-info">X-Content-Type-Options: nosniff</span>
<span class="text-info">X-Frame-Options: SAMEORIGIN</span>
<span class="text-info">X-XSS-Protection: 1; mode=block</span>
<span class="text-info">Strict-Transport-Security: max-age=31536000</span></code></pre>
                    <ul class="small text-success ps-3 mb-0">
                        <li>Tidak ada X-Powered-By</li>
                        <li>Server version disembunyikan</li>
                        <li>Security headers ditambahkan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Middleware Code --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace"><i class="bi bi-code-slash me-2"></i>SecureHeaders Middleware</span></div>
        <pre class="bg-dark text-light p-4 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// app/Http/Middleware/SecureHeaders.php</span>

public function handle($request, Closure $next)
{
    $response = $next($request);

    <span class="text-success">// Remove server info headers</span>
    $response->headers->remove(<span class="text-success">'X-Powered-By'</span>);
    $response->headers->remove(<span class="text-success">'Server'</span>);

    <span class="text-success">// Add security headers</span>
    $response->headers->set(<span class="text-success">'X-Content-Type-Options'</span>, <span class="text-success">'nosniff'</span>);
    $response->headers->set(<span class="text-success">'X-Frame-Options'</span>, <span class="text-success">'SAMEORIGIN'</span>);
    $response->headers->set(<span class="text-success">'X-XSS-Protection'</span>, <span class="text-success">'1; mode=block'</span>);
    $response->headers->set(<span class="text-success">'Referrer-Policy'</span>, <span class="text-success">'strict-origin-when-cross-origin'</span>);

    return $response;
}</code></pre>
    </div>
</div>

{{-- PHP & Server Config --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace">php.ini (Production)</span></div>
                <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">; Disable error display</span>
display_errors = <span class="text-success">Off</span>
display_startup_errors = <span class="text-success">Off</span>

<span class="text-muted">; Log errors to file</span>
log_errors = <span class="text-success">On</span>
error_log = /var/log/php/error.log

<span class="text-muted">; Hide PHP version</span>
expose_php = <span class="text-success">Off</span></code></pre>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-dark rounded-top"><span class="text-muted small font-monospace">Apache/Nginx Config</span></div>
                <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code><span class="text-muted"># Apache</span>
ServerTokens <span class="text-success">Prod</span>
ServerSignature <span class="text-success">Off</span>

<span class="text-muted"># Nginx</span>
server_tokens <span class="text-success">off</span>;

<span class="text-muted"># Block sensitive files</span>
location ~* \.(env|git|log)$ {
    deny all;
}</code></pre>
            </div>
        </div>
    </div>
</div>

{{-- Block Sensitive Files --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-lock me-2 text-warning"></i>Block Access ke File Sensitif</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="small fw-semibold text-danger mb-2">File yang HARUS diblock:</div>
                <ul class="small text-muted ps-3 mb-0">
                    <li><code>.env</code> — Environment variables & credentials</li>
                    <li><code>.git/</code> — Git repository (source code)</li>
                    <li><code>composer.json</code> — Dependencies & versions</li>
                    <li><code>phpinfo.php</code> — PHP configuration</li>
                    <li><code>storage/logs/</code> — Application logs</li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="small fw-semibold text-success mb-2">Test dengan curl:</div>
                <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code><span class="text-muted"># Semua harus return 403 atau 404</span>
curl https://yourapp.com/.env
curl https://yourapp.com/.git/config
curl https://yourapp.com/phpinfo.php</code></pre>
            </div>
        </div>
    </div>
</div>
