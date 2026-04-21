{{-- Partial: Information Disclosure Demo --}}

<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Apa Itu Information Disclosure?</strong> Kebocoran informasi sensitif yang tidak seharusnya terekspos ke pengguna atau attacker.
    Informasi ini bisa berupa: stack trace, database queries, file paths, versi framework, credentials, dll.
</div>

{{-- Debug Mode Comparison --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-danger d-flex align-items-center gap-2 rounded-top">
                    <i class="bi bi-exclamation-triangle text-white"></i>
                    <span class="text-white fw-semibold small">❌ VULNERABLE: APP_DEBUG=true</span>
                </div>
                <div class="bg-dark text-light p-3" style="font-family: monospace; font-size: 0.8rem;">
                    <div class="text-danger fw-bold mb-2">⚠️ Whoops! There was an error.</div>
                    <div class="border-bottom border-secondary pb-2 mb-2">
                        <span class="text-warning">SQLSTATE[42S02]:</span> Base table or view not found:<br>
                        1146 Table '<span class="text-info">ticketing_db.tickets</span>' doesn't exist
                    </div>
                    <div class="text-secondary small mb-2">
                        in <span class="text-warning">/var/www/html/secure-ticketing/vendor/laravel/framework/src/Illuminate/Database/Connection.php</span>:760
                    </div>
                    <div class="border-top border-secondary pt-2 mt-2">
                        <div class="text-muted mb-1">Stack Trace:</div>
                        <div class="ps-2 text-secondary" style="font-size: 0.72rem;">
                            #0 /var/www/html/secure-ticketing/vendor/laravel/...<br>
                            #1 <span class="text-danger">/var/www/html/secure-ticketing/app/Http/Controllers/TicketController.php:45</span><br>
                            #2 ...
                        </div>
                    </div>
                    <div class="border-top border-secondary pt-2 mt-2">
                        <div class="text-muted mb-1">Environment Variables:</div>
                        <div class="ps-2" style="font-size: 0.72rem;">
                            <span class="text-info">DB_HOST:</span> <span class="text-danger">192.168.1.100</span><br>
                            <span class="text-info">DB_DATABASE:</span> <span class="text-danger">ticketing_db</span><br>
                            <span class="text-info">APP_KEY:</span> <span class="text-danger">base64:xK9mN2pQr5sT8u...</span><br>
                            <span class="text-info">MAIL_PASSWORD:</span> <span class="text-danger">smtp_p@ssw0rd</span>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-2 bg-danger bg-opacity-10 rounded-bottom">
                    <span class="text-danger small"><i class="bi bi-exclamation-triangle me-1"></i><strong>Bahaya:</strong> Stack trace, DB info, credentials terekspos!</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-success d-flex align-items-center gap-2 rounded-top">
                    <i class="bi bi-shield-check text-white"></i>
                    <span class="text-white fw-semibold small">✅ SECURE: APP_DEBUG=false</span>
                </div>
                <div class="text-center p-5 bg-light">
                    <div class="display-1 text-muted mb-3">500</div>
                    <h3 class="text-secondary">Server Error</h3>
                    <p class="text-muted small">Oops! Something went wrong on our end.<br>Please try again later.</p>
                    <hr class="my-3">
                    <p class="small text-muted mb-0"><i class="bi bi-bookmark me-1"></i>Reference: <code>err-550e8400-e29b-41d4</code></p>
                    <a href="#" class="btn btn-primary btn-sm mt-3"><i class="bi bi-house me-1"></i>Go to Homepage</a>
                </div>
                <div class="px-4 py-2 bg-success bg-opacity-10 rounded-bottom">
                    <span class="text-success small"><i class="bi bi-shield-check me-1"></i><strong>Aman:</strong> Generic message + Error ID untuk tracking internal</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- What Gets Exposed --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-eye me-2 text-danger"></i>Informasi yang Terekspos dari Debug Mode</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 py-2 text-muted fw-bold">JENIS</th>
                        <th class="border-0 py-2 text-muted fw-bold">CONTOH</th>
                        <th class="border-0 py-2 text-muted fw-bold">RISIKO</th>
                    </tr>
                </thead>
                <tbody>
                    @php $rows = [
                        ['File Path','/var/www/html/secure-ticketing/app/...','Tahu struktur folder, bisa target file sensitive'],
                        ['Database Info','ticketing_db, IP: 192.168.1.100','Target untuk SQL injection, network pivot'],
                        ['Framework Version','Laravel Framework 10.48.x','Cari CVE untuk versi tersebut'],
                        ['Environment Variables','APP_KEY, MAIL_PASSWORD','Credentials untuk akses sistem lain'],
                        ['Stack Trace','Line numbers, method names','Peta logika aplikasi, cari weakness'],
                        ['Query Details','Table names, column names','Struktur database untuk SQL injection'],
                    ]; @endphp
                    @foreach($rows as $r)
                    <tr>
                        <td class="fw-semibold text-danger">{{ $r[0] }}</td>
                        <td><code style="font-size:0.7rem">{{ $r[1] }}</code></td>
                        <td class="text-muted">{{ $r[2] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- .env Configuration --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-danger rounded-top"><span class="text-white small font-monospace">❌ .env — DEVELOPMENT (Local Only)</span></div>
                <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>APP_ENV=<span class="text-warning">local</span>
APP_DEBUG=<span class="text-danger">true</span>     <span class="text-muted"># ← Debug ON</span>
APP_URL=http://localhost</code></pre>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-success rounded-top"><span class="text-white small font-monospace">✅ .env — PRODUCTION (Server)</span></div>
                <pre class="bg-dark text-light p-3 rounded-bottom mb-0 small" style="font-size:0.72rem"><code>APP_ENV=<span class="text-success">production</span>
APP_DEBUG=<span class="text-success">false</span>    <span class="text-muted"># ← Debug OFF (WAJIB!)</span>
APP_URL=https://ticketing.company.com</code></pre>
            </div>
        </div>
    </div>
</div>
