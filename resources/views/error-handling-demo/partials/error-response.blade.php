{{-- Partial: Error Response Demo --}}

<div class="alert alert-info border-0 shadow-sm small mb-4">
    <i class="bi bi-braces me-2"></i>
    <strong>API Error Response.</strong> Saat terjadi error di API, response yang dikembalikan harus generic dan tidak mengekspos detail internal.
    Detail error hanya di-log secara internal untuk debugging.
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-danger border-opacity-25">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-danger rounded-top"><span class="text-white fw-semibold small">❌ VULNERABLE Response</span></div>
                <div class="p-4">
                    <p class="text-muted small mb-2"><i class="bi bi-arrow-right me-1"></i><code>GET /api/tickets/999</code></p>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-3 small" style="font-size:0.72rem"><code>{
    <span class="text-danger">"error"</span>: true,
    <span class="text-danger">"message"</span>: <span class="text-warning">"SQLSTATE[42S02]: Base table
        'db.tickets' doesn't exist"</span>,
    <span class="text-danger">"file"</span>: <span class="text-warning">"/var/www/html/app/Http/
        Controllers/TicketController.php"</span>,
    <span class="text-danger">"line"</span>: <span class="text-info">45</span>,
    <span class="text-danger">"trace"</span>: <span class="text-warning">"#0 /var/www/html/vendor/..."</span>,
    <span class="text-danger">"query"</span>: [
        <span class="text-warning">"SELECT * FROM tickets WHERE id = 999"</span>
    ]
}</code></pre>
                    <h6 class="fw-semibold small text-danger mb-2">Controller Code:</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-muted">// ❌ JANGAN DITIRU!</span>
public function show($id)
{
    try {
        $ticket = Ticket::findOrFail($id);
        return response()->json($ticket);
    } catch (\Exception $e) {
        return response()->json([
            <span class="text-danger">'message'</span> => $e->getMessage(), <span class="text-muted">// ❌</span>
            <span class="text-danger">'file'</span>    => $e->getFile(),    <span class="text-muted">// ❌</span>
            <span class="text-danger">'trace'</span>   => $e->getTraceAsString() <span class="text-muted">// ❌</span>
        ], 500);
    }
}</code></pre>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 border-success border-opacity-25">
            <div class="card-body p-0">
                <div class="px-4 py-3 bg-success rounded-top"><span class="text-white fw-semibold small">✅ SECURE Response</span></div>
                <div class="p-4">
                    <p class="text-muted small mb-2"><i class="bi bi-arrow-right me-1"></i><code>GET /api/tickets/999</code></p>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-3 small" style="font-size:0.72rem"><code>{
    <span class="text-success">"success"</span>: <span class="text-info">false</span>,
    <span class="text-success">"message"</span>: <span class="text-warning">"Resource not found"</span>,
    <span class="text-success">"error_id"</span>: <span class="text-warning">"err-550e8400-e29b-41d4"</span>
}</code></pre>
                    <h6 class="fw-semibold small text-success mb-2">Controller Code:</h6>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code><span class="text-success">// ✅ SECURE - Generic message</span>
public function show($id)
{
    try {
        $ticket = Ticket::findOrFail($id);
        return response()->json(['success' => true, 'data' => $ticket]);

    } catch (ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => <span class="text-success">'Resource not found'</span>
        ], 404);

    } catch (\Exception $e) {
        $errorId = Str::uuid();
        Log::error("Error {$errorId}", [
            'exception' => $e->getMessage(),
            'trace'     => $e->getTraceAsString()
        ]);
        return response()->json([
            'success'  => false,
            'message'  => <span class="text-success">'An error occurred'</span>,
            'error_id' => $errorId
        ], 500);
    }
}</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- HTTP Status Codes --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-list-ul me-2 text-primary"></i>Generic Messages untuk Setiap HTTP Status Code</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 py-2 text-muted fw-bold">CODE</th>
                        <th class="border-0 py-2 text-muted fw-bold">MESSAGE KE USER</th>
                        <th class="border-0 py-2 text-muted fw-bold">INTERNAL LOG</th>
                    </tr>
                </thead>
                <tbody>
                    @php $codes = [
                        ['400','warning','Bad request','Detail validation error, input yang salah'],
                        ['401','secondary','Unauthenticated','Token expired, invalid credentials'],
                        ['403','danger','Forbidden','User ID, resource yang diakses, role'],
                        ['404','info','Resource not found','Actual resource ID, table name'],
                        ['422','warning','Validation failed + field errors','Input data (excluding passwords)'],
                        ['429','warning','Too many requests','IP address, rate limit details'],
                        ['500','danger','Server error + Error ID','Full stack trace, query, exception'],
                        ['503','secondary','Service unavailable','Maintenance details, ETA'],
                    ]; @endphp
                    @foreach($codes as $c)
                    <tr>
                        <td><span class="badge bg-{{ $c[1] }}-subtle text-{{ $c[1] }}">{{ $c[0] }}</span></td>
                        <td class="text-muted">{{ $c[2] }}</td>
                        <td class="text-muted">{{ $c[3] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-warning border-0 shadow-sm small mt-4 mb-0">
    <i class="bi bi-lightbulb me-1"></i>
    <strong>Catatan:</strong> Validation errors (422) BOLEH detail karena membantu user memperbaiki input.
    Tapi JANGAN sampai mengungkap informasi internal system seperti nama table atau struktur database.
</div>
