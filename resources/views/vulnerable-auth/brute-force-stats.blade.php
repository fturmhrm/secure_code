@extends('layouts.app')
@section('title', 'Brute Force Stats')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Statistik Brute Force Attack</h4>
        <p class="text-muted small mb-0">Monitor percobaan login dan dampak tanpa rate limiting.</p>
    </div>

    <div class="row g-3 mb-4">
        @php $cards = [
            ['label'=>'Total Attempts','value'=>$stats['total']??0,'color'=>'secondary'],
            ['label'=>'Failed','value'=>$stats['failed']??0,'color'=>'danger'],
            ['label'=>'Successful','value'=>$stats['success']??0,'color'=>'success'],
            ['label'=>'Last 5 Minutes','value'=>$stats['last_5_min']??0,'color'=>'warning'],
        ]; @endphp
        @foreach($cards as $c)
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="icon-box bg-{{ $c['color'] }} bg-opacity-10 text-{{ $c['color'] }} rounded-3 p-2 flex-shrink-0">
                        <i class="bi bi-graph-up fs-5"></i>
                    </div>
                    <div>
                        <div class="h5 fw-bold mb-0">{{ $c['value'] }}</div>
                        <div class="text-muted" style="font-size:0.72rem">{{ $c['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="alert alert-danger border-0 shadow-sm small mb-4">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Perhatikan!</strong> Tanpa rate limiting, attacker bisa melakukan <strong>unlimited attempts</strong>!
        Ini memungkinkan brute force attack yang efektif.
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0 small text-muted text-uppercase">Log Percobaan Login</h6>
                <form method="GET" class="d-flex gap-2">
                    <input type="email" name="email" class="form-control form-control-sm bg-light border-0"
                        placeholder="Filter by email..." value="{{ $email ?? '' }}" style="width:220px">
                    <button type="submit" class="btn btn-sm btn-outline-secondary px-3">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">WAKTU</th>
                            <th class="border-0 py-2 text-muted fw-bold">EMAIL</th>
                            <th class="border-0 py-2 text-muted fw-bold">IP ADDRESS</th>
                            <th class="border-0 py-2 text-muted fw-bold">TIPE</th>
                            <th class="border-0 py-2 text-muted fw-bold">HASIL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attempts as $attempt)
                        <tr>
                            <td class="text-muted">{{ $attempt->created_at->format('H:i:s') }}</td>
                            <td>{{ $attempt->email }}</td>
                            <td><code class="small">{{ $attempt->ip_address }}</code></td>
                            <td>
                                <span class="badge {{ $attempt->type === 'vulnerable' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                                    {{ ucfirst($attempt->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $attempt->successful ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $attempt->successful ? 'Success' : 'Failed' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                                Belum ada login attempts.
                                <a href="{{ route('vulnerable.login') }}" class="d-block mt-1 small">Coba login untuk generate data</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-success"></i> Bagaimana Secure Login Menangani Ini?
            </h6>
            <pre class="bg-dark text-light p-3 rounded-3 small mb-3" style="font-size:0.75rem"><code>public function ensureIsNotRateLimited(): void
{
    <span class="text-success">// Batasi 5 attempts per menit</span>
    if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
        return;
    }
    $seconds = RateLimiter::availableIn($this->throttleKey());
    throw ValidationException::withMessages([
        'email' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
    ]);
}</code></pre>
            <div class="alert alert-success border-0 small mb-0">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Hasil:</strong> Attacker hanya bisa mencoba 5 password per menit. Brute force menjadi <strong>tidak praktis</strong>!
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>.icon-box { flex-shrink: 0; }</style>
@endpush
@endsection
