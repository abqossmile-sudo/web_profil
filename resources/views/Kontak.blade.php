
@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <h2>Hubungi Saya</h2>
    <p>Silakan hubungi saya melalui informasi berikut.</p>

    <section class="cards">

        <!-- PROJEK 1 -->
        <div class="card">
            <div class="icon-circle blue">
                <i class="bi bi-phone"></i>
            </div>
            <h3>Handphone/WA</h3>
            <p>085327009287</p>
            
        </div>

        <!-- PROJEK 2 -->
        <div class="card">
            <div class="icon-circle green">
                <i class="bi bi-envelope"></i>
            </div>
            <h3>Email</h3>
            <p>Abqos.smile@gmail.com</p>
            
        </div>

        <!-- PROJEK 3 -->
        <div class="card">
            <div class="icon-circle purple">
                <i class="bi bi-geo-alt"></i>
            </div>
            <h3>Alamat</h3>
            <p>Jl A Yani No 3 Banjarnegara</p>
            
        </div>
    </section>
@endsection

