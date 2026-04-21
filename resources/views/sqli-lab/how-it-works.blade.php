@extends('layouts.app')
@section('title', 'Cara Kerja SQL Injection')
@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Cara Kerja SQL Injection</h4>
            <p class="text-muted small mb-0">Memahami anatomi serangan untuk pertahanan yang lebih baik.</p>
        </div>
        <a href="{{ route('sqli-lab.index') }}" class="btn btn-outline-secondary btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i> Menu
        </a>
    </div>

    {{-- Anatomi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2 text-primary"></i>Anatomi SQL Injection</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="small fw-semibold text-danger mb-1">1. Vulnerable Code</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>$name = $request->name;

$query = "SELECT * FROM products
          WHERE name LIKE '%<span class="text-danger">{$name}</span>%'";

$results = DB::select($query);</code></pre>
                </div>
                <div class="col-md-4">
                    <div class="small fw-semibold text-warning mb-1">2. Attacker Input</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>// Normal:
laptop

// Malicious:
<span class="text-danger">%' UNION SELECT id, username,
password FROM users --</span></code></pre>
                </div>
                <div class="col-md-4">
                    <div class="small fw-semibold text-info mb-1">3. Resulting Query</div>
                    <pre class="bg-dark text-light p-3 rounded-3 mb-0 small" style="font-size:0.72rem"><code>SELECT * FROM products
WHERE name LIKE '%<span class="text-danger">%'
UNION SELECT id, username,
password FROM users --</span>%'

<span class="text-success">// Credentials bocor!</span></code></pre>
                </div>
            </div>
        </div>
    </div>

    {{-- Karakter Berbahaya --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Karakter Berbahaya dalam SQL</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 text-muted fw-bold">KARAKTER</th>
                            <th class="border-0 py-2 text-muted fw-bold">FUNGSI</th>
                            <th class="border-0 py-2 text-muted fw-bold">CONTOH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $chars = [
                            ["'",'Single quote — menutup string, memulai payload',"' OR '1'='1"],
                            ['"','Double quote — menutup string (beberapa DB)','" OR "1"="1'],
                            ['--','Double dash — comment (MySQL, PostgreSQL)',"admin'-- "],
                            ['#','Hash — comment (MySQL only)',"admin'#"],
                            [';','Semicolon — multiple statements',"'; DROP TABLE users;-- "],
                            ['UNION','Gabungkan hasil query',"' UNION SELECT * FROM users-- "],
                        ]; @endphp
                        @foreach($chars as $c)
                        <tr>
                            <td><code>{{ $c[0] }}</code></td>
                            <td class="text-muted">{{ $c[1] }}</td>
                            <td><code style="font-size:0.7rem">{{ $c[2] }}</code></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Jenis SQLi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-diagram-2 me-2 text-danger"></i>Jenis-Jenis SQL Injection</h6>
            <div class="row g-3">
                @php $types = [
                    ['title'=>'1. Error-Based SQLi','badge'=>'In-Band','color'=>'danger','desc'=>'Memanfaatkan pesan error database untuk ekstrak informasi.','code'=>"' AND EXTRACTVALUE(1, CONCAT(0x7e, (SELECT version())))--\n// Error: XPATH syntax error: '~5.7.34'"],
                    ['title'=>'2. Union-Based SQLi','badge'=>'In-Band','color'=>'warning','desc'=>'Menggunakan UNION untuk menggabungkan hasil dengan data sensitif.','code'=>"' UNION SELECT username, password, null FROM users--\n// Results show user credentials!"],
                    ['title'=>'3. Boolean-Based Blind','badge'=>'Blind','color'=>'info','desc'=>'Menyimpulkan data dari perbedaan response TRUE/FALSE.','code'=>"admin' AND 1=1-- → Response normal (TRUE)\nadmin' AND 1=2-- → Response berbeda (FALSE)"],
                    ['title'=>'4. Time-Based Blind','badge'=>'Blind','color'=>'secondary','desc'=>'Menyimpulkan data dari delay response (SLEEP).','code'=>"admin' AND IF(SUBSTRING(database(),1,1)='a', SLEEP(5), 0)--\n// Response delay 5 detik = TRUE"],
                ]; @endphp
                @foreach($types as $t)
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="fw-semibold small">{{ $t['title'] }}</span>
                            <span class="badge bg-{{ $t['color'] }}-subtle text-{{ $t['color'] }}" style="font-size:0.65rem">{{ $t['badge'] }}</span>
                        </div>
                        <p class="text-muted small mb-2">{{ $t['desc'] }}</p>
                        <pre class="bg-dark text-light p-2 rounded-3 mb-0 small" style="font-size:0.7rem"><code>{{ $t['code'] }}</code></pre>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Flow Serangan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-arrow-right-circle me-2 text-primary"></i>Flow Serangan SQLi</h6>
            <div class="row g-3 text-center">
                @php $steps = [
                    ['icon'=>'bi-search','color'=>'primary','title'=>'1. Reconnaissance','desc'=>'Temukan input point (search, login, url)'],
                    ['icon'=>'bi-bug','color'=>'warning','title'=>'2. Test Vulnerability','desc'=>"Inject ' atau \" — lihat error"],
                    ['icon'=>'bi-database','color'=>'danger','title'=>'3. Enumerate DB','desc'=>'Database name, tables, columns'],
                    ['icon'=>'bi-key','color'=>'success','title'=>'4. Extract Data','desc'=>'Credentials, sensitive data'],
                ]; @endphp
                @foreach($steps as $s)
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 bg-light">
                        <i class="bi {{ $s['icon'] }} text-{{ $s['color'] }} fs-2 d-block mb-2"></i>
                        <div class="fw-semibold small">{{ $s['title'] }}</div>
                        <div class="text-muted" style="font-size:0.72rem">{{ $s['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Dampak --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-octagon me-2 text-danger"></i>Dampak SQL Injection</h6>
            <div class="row g-2">
                @php $impacts = [
                    ['level'=>'Critical','color'=>'danger','text'=>'Authentication Bypass — Login tanpa password'],
                    ['level'=>'Critical','color'=>'danger','text'=>'Data Theft — Curi semua data database'],
                    ['level'=>'Critical','color'=>'danger','text'=>'Data Modification — Ubah/hapus data'],
                    ['level'=>'High','color'=>'warning','text'=>'Privilege Escalation — Dapat akses admin'],
                    ['level'=>'High','color'=>'warning','text'=>'Remote Code Execution — Jalankan perintah'],
                    ['level'=>'Medium','color'=>'info','text'=>'Information Disclosure — DB structure'],
                ]; @endphp
                @foreach($impacts as $i)
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light small">
                        <span class="badge bg-{{ $i['color'] }}-subtle text-{{ $i['color'] }} flex-shrink-0">{{ $i['level'] }}</span>
                        <span class="text-muted">{{ $i['text'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kasus Nyata --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-newspaper me-2 text-secondary"></i>Kasus Nyata</h6>
            <div class="row g-3">
                @php $cases = [
                    ['title'=>'Sony Pictures (2011)','desc'=>'1 juta user credentials bocor via simple SQLi'],
                    ['title'=>'Yahoo (2012)','desc'=>'450,000 plaintext passwords bocor'],
                    ['title'=>'TalkTalk (2015)','desc'=>'£60M kerugian, 157,000 customers affected'],
                ]; @endphp
                @foreach($cases as $c)
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-danger bg-opacity-5 border border-danger border-opacity-25">
                        <div class="fw-semibold small mb-1">{{ $c['title'] }}</div>
                        <div class="text-muted small">{{ $c['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('sqli-lab.index') }}" class="btn btn-outline-secondary btn-sm px-4"><i class="bi bi-arrow-left me-1"></i> Menu</a>
        <a href="{{ route('sqli-lab.vulnerable-search') }}" class="btn btn-danger btn-sm px-4">Coba Demo Vulnerable <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
@endsection
