@extends('layouts.admin')

@section('title', 'Detail Posyandu')
@section('page-title', 'Detail Posyandu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.posyandu.index') }}">Data Posyandu</a></li>
    <li class="breadcrumb-item active">{{ $posyandu->nama }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clinic-medical mr-2"></i>Info Posyandu</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-5">Kode</dt><dd class="col-7"><code>{{ $posyandu->kode }}</code></dd>
                    <dt class="col-5">Nama</dt><dd class="col-7">{{ $posyandu->nama }}</dd>
                    <dt class="col-5">Alamat</dt><dd class="col-7">{{ $posyandu->alamat }}</dd>
                    <dt class="col-5">Kelurahan</dt><dd class="col-7">{{ $posyandu->kelurahan }}</dd>
                    <dt class="col-5">Kecamatan</dt><dd class="col-7">{{ $posyandu->kecamatan }}</dd>
                    <dt class="col-5">Kota</dt><dd class="col-7">{{ $posyandu->kota }}</dd>
                    <dt class="col-5">PJ</dt><dd class="col-7">{{ $posyandu->penanggung_jawab ?? '-' }}</dd>
                    <dt class="col-5">Telepon</dt><dd class="col-7">{{ $posyandu->telepon ?? '-' }}</dd>
                    <dt class="col-5">Status</dt>
                    <dd class="col-7">
                        <span class="badge badge-{{ $posyandu->status == 'active' ? 'success' : 'secondary' }}">
                            {{ $posyandu->status == 'active' ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </dd>
                </dl>
                <a href="{{ route('admin.posyandu.edit', $posyandu) }}" class="btn btn-warning btn-block">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-baby mr-2"></i>Balita Terdaftar ({{ $posyandu->balita->count() }})</h3>
                <a href="{{ route('admin.balita.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Balita
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama</th>
                                <th>Umur</th>
                                <th>JK</th>
                                <th>Status Gizi</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posyandu->balita as $b)
                            <tr>
                                <td>{{ $b->nama }}</td>
                                <td>{{ $b->umur_text }}</td>
                                <td>{{ $b->jenis_kelamin_text }}</td>
                                <td>
                                    @if($b->pengukuranTerakhir)
                                        <span class="badge badge-{{ $b->pengukuranTerakhir->status_gizi_color }}">
                                            {{ $b->pengukuranTerakhir->status_bbu }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.balita.show', $b) }}" class="btn btn-info btn-xs">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada balita terdaftar</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection