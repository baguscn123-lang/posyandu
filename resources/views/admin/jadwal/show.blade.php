@extends('layouts.admin')

@section('title', 'Detail Jadwal')
@section('page-title', 'Detail Jadwal Posyandu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Jadwal Posyandu</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-check mr-2"></i>Detail Jadwal</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th style="width:35%" class="text-muted">Posyandu</th>
                        <td class="font-weight-bold">{{ $jadwal->posyandu->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal</th>
                        <td>{{ $jadwal->tanggal->translatedFormat('l, d F Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Jam</th>
                        <td>{{ substr($jadwal->jam_mulai,0,5) }} – {{ substr($jadwal->jam_selesai,0,5) }} WIB</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tema</th>
                        <td>{{ $jadwal->tema ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Keterangan</th>
                        <td>{{ $jadwal->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td>{!! $jadwal->status_badge !!}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection