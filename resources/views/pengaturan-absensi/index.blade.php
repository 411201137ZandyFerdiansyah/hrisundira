@extends('layouts.app')

@section('title', 'Pengaturan Absensi')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-cog me-2"></i>Pengaturan Absensi
                    </h5>
                    <button type="submit" form="settingsForm" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Pengaturan
                    </button>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form id="settingsForm" action="{{ route('pengaturan-absensi.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        @foreach($settingsByGroup as $group => $settings)
                            <div class="mb-4">
                                <h6 class="text-uppercase text-muted mb-3 fw-bold">
                                    @if($group == 'general')
                                        <i class="fas fa-sliders-h me-2"></i>Pengaturan Umum
                                    @elseif($group == 'deduction')
                                        <i class="fas fa-percentage me-2"></i>Pengaturan Potongan
                                    @elseif($group == 'dosen')
                                        <i class="fas fa-chalkboard-teacher me-2"></i>Pengaturan Dosen
                                    @elseif($group == 'shift')
                                        <i class="fas fa-clock me-2"></i>Pengaturan Shift
                                    @else
                                        <i class="fas fa-cog me-2"></i>{{ ucfirst($group) }}
                                    @endif
                                </h6>
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        @foreach($settings as $setting)
                                            <div class="mb-3">
                                                <label for="{{ $setting->key }}" class="form-label fw-semibold">
                                                    {{ $setting->label }}
                                                </label>
                                                @if($setting->type == 'boolean')
                                                    <div class="form-check form-switch">
                                                        <input type="hidden" name="settings[{{ $setting->key }}]" value="false">
                                                        <input type="checkbox" 
                                                               class="form-check-input" 
                                                               id="{{ $setting->key }}" 
                                                               name="settings[{{ $setting->key }}]" 
                                                               value="true"
                                                               {{ $setting->value == 'true' ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="{{ $setting->key }}">
                                                            {{ $setting->value == 'true' ? 'Aktif' : 'Nonaktif' }}
                                                        </label>
                                                    </div>
                                                @elseif($setting->type == 'time')
                                                    <input type="time" 
                                                           class="form-control" 
                                                           id="{{ $setting->key }}" 
                                                           name="settings[{{ $setting->key }}]" 
                                                           value="{{ $setting->value }}">
                                                @elseif($setting->type == 'integer')
                                                    <div class="input-group">
                                                        <input type="number" 
                                                               class="form-control" 
                                                               id="{{ $setting->key }}" 
                                                               name="settings[{{ $setting->key }}]" 
                                                               value="{{ $setting->value }}"
                                                               min="0">
                                                        @if(str_contains($setting->key, 'persen'))
                                                            <span class="input-group-text">%</span>
                                                        @elseif(str_contains($setting->key, 'jam'))
                                                            <span class="input-group-text">Jam</span>
                                                        @else
                                                            <span class="input-group-text">Menit</span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <input type="text" 
                                                           class="form-control" 
                                                           id="{{ $setting->key }}" 
                                                           name="settings[{{ $setting->key }}]" 
                                                           value="{{ $setting->value }}">
                                                @endif
                                                @if($setting->description)
                                                    <div class="form-text text-muted">
                                                        <i class="fas fa-info-circle me-1"></i>{{ $setting->description }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
