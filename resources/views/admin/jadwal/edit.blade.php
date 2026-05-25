@extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Posyandu')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Jadwal Posyandu</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Edit Jadwal</h3>
            </div>
            <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">
                @csrf @method('PUT')
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>Posyandu <span class="text-danger">*</span></label>
                        <select name="posyandu_id" class="form-control" required>
                            @foreach($posyandu as $p)
                                <option value="{{ $p->id }}"
                                    {{ old('posyandu_id', $jadwal->posyandu_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control"
                               value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_mulai" class="form-control"
                                       value="{{ old('jam_mulai', substr($jadwal->jam_mulai,0,5)) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" name="jam_selesai" class="form-control"
                                       value="{{ old('jam_selesai', substr($jadwal->jam_selesai,0,5)) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tema Kegiatan</label>
                        <input type="text" name="tema" class="form-control"
                               value="{{ old('tema', $jadwal->tema) }}">
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="scheduled" {{ old('status', $jadwal->status) === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="done"      {{ old('status', $jadwal->status) === 'done'      ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ old('status', $jadwal->status) === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection