@extends('layouts.admin')

@section('title', 'Edit Permintaan Tenaga Kerja')

@section('content')
<div class="container py-4">

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Periksa kembali inputan Anda.
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-9 col-md-12">

            <div class="card shadow-lg border-0 rounded-4">

                {{-- HEADER --}}
                <div class="card-header bg-dark text-black rounded-top-4">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Edit Permintaan Tenaga Kerja
                    </h4>
                </div>

                <div class="card-body px-4 py-4">

                    <form id="editForm"
                          action="{{ route('admin.permintaan.update', $permintaan->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        {{-- ================= INFORMASI UTAMA ================= --}}
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-info-circle me-1"></i> Informasi Utama
                        </h6>

                        <div class="row">
                            {{-- Perusahaan --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Perusahaan</label>
                                <select name="company_name"
                                        class="form-select form-select-lg"
                                        required>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->name }}"
                                            {{ $permintaan->company_id == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <select id="statusSelect"
                                        name="status"
                                        class="form-select form-select-lg
                                        @if($permintaan->status=='baru') bg-primary text-black
                                        @elseif($permintaan->status=='proses') bg-warning
                                        @elseif($permintaan->status=='terpenuhi') bg-success text-dark
                                        @endif"
                                        required>
                                    <option value="baru" {{ $permintaan->status == 'baru' ? 'selected' : '' }}>
                                        Baru
                                    </option>
                                    <option value="proses" {{ $permintaan->status == 'proses' ? 'selected' : '' }}>
                                        Proses
                                    </option>
                                    <option value="terpenuhi" {{ $permintaan->status == 'terpenuhi' ? 'selected' : '' }}>
                                        Terpenuhi
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Posisi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Posisi</label>
                            <input type="text"
                                   name="position"
                                   class="form-control form-control-lg"
                                   value="{{ $permintaan->position }}"
                                   required>
                        </div>

                        {{-- ================= DETAIL KEBUTUHAN ================= --}}
                        <h6 class="text-muted mt-4 mb-3">
                            <i class="fas fa-briefcase me-1"></i> Detail Kebutuhan
                        </h6>

                        <div class="row">
                            {{-- Jumlah --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Jumlah</label>
                                <input type="number"
                                       name="quantity"
                                       class="form-control form-control-lg"
                                       value="{{ $permintaan->quantity }}"
                                       min="1"
                                       required>
                            </div>

                            {{-- Lokasi --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Lokasi</label>
                                <input type="text"
                                       name="location"
                                       class="form-control form-control-lg"
                                       value="{{ $permintaan->location }}"
                                       required>
                            </div>

                            {{-- Deadline --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Deadline</label>
                                <input type="date"
                                       id="deadlineInput"
                                       name="deadline"
                                       class="form-control form-control-lg"
                                       value="{{ $permintaan->deadline }}"
                                       required>

                                {{-- WARNING DEADLINE --}}
                                @php
                                    $daysLeft = \Carbon\Carbon::now()->diffInDays($permintaan->deadline, false);
                                @endphp

                                @if($daysLeft <= 5 && $daysLeft >= 0)
                                    <small class="text-danger fw-bold">
                                        <i class="fas fa-clock"></i>
                                        Deadline H-{{ $daysLeft }} hari (URGENT)
                                    </small>
                                @elseif($daysLeft < 0)
                                    <small class="text-danger fw-bold">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Deadline telah terlewat!
                                    </small>
                                @endif
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- ================= TOMBOL ================= --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.permintaan.index') }}"
                               class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-1"></i> Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
document.getElementById('editForm').addEventListener('submit', function(e) {
    const status = document.getElementById('statusSelect').value;

    if (status === 'terpenuhi') {
        const confirmDone = confirm(
            '⚠️ Status akan diubah menjadi TERPENUHI.\n\n' +
            'Pastikan seluruh kebutuhan tenaga kerja sudah benar-benar terpenuhi.\n\n' +
            'Lanjutkan?'
        );

        if (!confirmDone) {
            e.preventDefault();
        }
    }
});
</script>
@endsection
