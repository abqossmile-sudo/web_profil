
@extends('layouts.app')

@section('title', 'Data Diri')

@section('content')
    

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary mt-3">Profil Data Diri</h2>
        <p class="text-muted">
            Berikut adalah informasi singkat mengenai saya.....
        </p>
    </div>

    <div class="profile-list">

        <!-- Nama -->
        <div class="profile-capsule">
            <div class="capsule-icon blue">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="capsule-info">
                <small>Nama Lengkap</small>
                <h5>Ngadul Kosim</h5>
            </div>
        </div>

        <!-- Tempat Tanggal Lahir -->
        <div class="profile-capsule">
            <div class="capsule-icon green">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div class="capsule-info">
                <small>Tempat, Tanggal Lahir</small>
                <h5>Banjarnegara, 23 Juni 1979</h5>
            </div>
        </div>

        <!-- Alamat -->
        <div class="profile-capsule">
            <div class="capsule-icon purple">
                <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div class="capsule-info">
                <small>Alamat</small>
                <h5>Jl. A. Yani, Banjarnegara</h5>
            </div>
        </div>

        <!-- Pendidikan -->
        <div class="profile-capsule">
            <div class="capsule-icon orange">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="capsule-info">
                <small>Pendidikan</small>
                <h5>Sarjana Komputer</h5>
            </div>
        </div>

        <!-- Pekerjaan -->
        <div class="profile-capsule">
            <div class="capsule-icon red">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div class="capsule-info">
                <small>Pekerjaan</small>
                <h5>ASN BPPKAD Kabupaten Banjarnegara</h5>
            </div>
        </div>

    </div>

    
</div>


@endsection

