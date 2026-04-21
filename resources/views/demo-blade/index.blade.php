@extends('layouts.app')
@section('title', 'Demo Blade Templating')
@section('content')
<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Demo Blade Templating</h4>
        <p class="text-muted small mb-0">Materi Hari 4 - Bagian 1: Blade Templating Lanjutan</p>
    </div>

    <div class="row g-3 mb-4">
        @php $demos = [
            ['title'=>'Blade Directives','color'=>'primary','icon'=>'bi-signpost-split','desc'=>'Control flow dan loop directives.','items'=>['@if, @elseif, @else','@unless, @isset, @empty','@switch, @case','@foreach, @forelse, @for','$loop variable'],'route'=>'demo-blade.directives'],
            ['title'=>'Blade Components','color'=>'success','icon'=>'bi-puzzle','desc'=>'Cara membuat dan menggunakan components.','items'=>['Anonymous Components','@props directive','Slots (default & named)','Component attributes','Passing data ke components'],'route'=>'demo-blade.components'],
            ['title'=>'Include & Each','color'=>'info','icon'=>'bi-box-arrow-in-right','desc'=>'Cara menyertakan partial views.','items'=>['@include dengan data','@includeIf, @includeWhen','@includeFirst','@each untuk loop include'],'route'=>'demo-blade.includes'],
            ['title'=>'Stacks & Push','color'=>'warning','icon'=>'bi-stack','desc'=>'Cara menambahkan CSS/JS per halaman.','items'=>['@stack di layout','@push untuk menambahkan ke stack','@prepend untuk menambahkan di awal','Styles dan scripts per halaman'],'route'=>'demo-blade.stacks'],
        ]; @endphp
        @foreach($demos as $d)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="icon-box bg-{{ $d['color'] }} bg-opacity-10 text-{{ $d['color'] }} rounded-3 p-2 flex-shrink-0">
                            <i class="bi {{ $d['icon'] }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-0">{{ $d['title'] }}</h6>
                    </div>
                    <p class="text-muted small mb-3">{{ $d['desc'] }}</p>
                    <ul class="small text-muted ps-3 mb-4">
                        @foreach($d['items'] as $item)<li><code>{{ $item }}</code></li>@endforeach
                    </ul>
                    <a href="{{ route($d['route']) }}" class="btn btn-{{ $d['color'] }} btn-sm px-4">
                        <i class="bi bi-play-fill me-1"></i> Lihat Demo
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center pt-2">
        <a href="{{ route('xss-lab.index') }}" class="btn btn-danger px-4">
            <i class="bi bi-shield-exclamation me-2"></i> Lanjut ke XSS Lab
        </a>
    </div>
</div>

@push('styles')
<style>.icon-box { flex-shrink: 0; }</style>
@endpush
@endsection
