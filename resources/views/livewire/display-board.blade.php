<div wire:poll.15s>
    <div class="container-fluid px-5 py-4">

        {{-- HEADER --}}
        <div class="header">
            <div class="header-left">
                <h1 class="title">PT. BINA UTAMA SAKTI</h1>
                <div class="subtitle">DISFO – Informasi Permintaan Tenaga Kerja</div>
                <div class="header-divider"></div>
            </div>
            <div class="clock">
                <div id="clock" class="clock-time" wire:ignore></div>
                <div id="date" class="clock-date" wire:ignore></div>
            </div>
        </div>

        {{-- MINI STAT --}}
        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Permintaan</p>
                <h2>{{ $totalPermintaan }}</h2>
                <i class="bi bi-collection"></i>
            </div>
            <div class="stat-card">
                <p>Permintaan Baru</p>
                <h2>{{ $permintaanBaru }}</h2>
                <i class="bi bi-exclamation-circle"></i>
            </div>
            <div class="stat-card">
                <p>Dalam Proses</p>
                <h2>{{ $dalamProses }}</h2>
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-card">
                <p>Total Kebutuhan</p>
                <h2>{{ $totalKebutuhan }}</h2>
                <i class="bi bi-people"></i>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="filter-bar">
            <button wire:click="setFilter('aktif')" class="filter-btn {{ $filter === 'aktif' ? 'active' : '' }}">
                Aktif (Baru & Proses)
            </button>

            <button wire:click="setFilter('semua')" class="filter-btn {{ $filter === 'semua' ? 'active' : '' }}">
                Semua Permintaan
            </button>

            <button wire:click="setFilter('terpenuhi')" class="filter-btn {{ $filter === 'terpenuhi' ? 'active' : '' }}">
                Terpenuhi
            </button>
        </div>


        {{-- CAROUSEL --}}
        <div id="permintaanCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="8000" wire:ignore.self>
            <div class="carousel-inner">

                @php $chunks = $permintaan->chunk(4); @endphp

                @forelse($chunks as $i => $group)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" wire:key="slide-{{ $i }}">
                        <div class="row g-4">
                            @foreach($group as $item)

                                @php
                                    $deadline   = \Carbon\Carbon::parse($item->deadline)->startOfDay();
                                    $today      = now()->startOfDay();
                                    $daysLeft   = $today->diffInDays($deadline, false);
                                    $isUrgent   = $daysLeft <= 5 && $daysLeft >= 0 && $item->status !== 'terpenuhi';
                                @endphp

                                <div class="col-6">
                                    <div class="card-permintaan" data-status="{{ $item->status }}">

                                        <div class="company">{{ $item->company->name ?? '-' }}</div>
                                        <div class="position">{{ $item->position }}</div>

                                        <div class="meta">
                                            📍 {{ $item->location }} <br>
                                            👥 {{ $item->quantity }} Orang <br>
                                            📅 {{ $deadline->format('d M Y') }} <br>

                                            @if($daysLeft >= 0)
                                                ⏰ Deadline {{ $daysLeft }} hari lagi
                                            @else
                                                ⛔ <span style="color:#ef4444;font-weight:bold">EXPIRED</span>
                                            @endif
                                        </div>

                                        <div class="d-flex align-items-center gap-2 mt-2">
                                            <span class="status {{ $item->status === 'baru' ? 'status-baru' : 'status-proses' }}">
                                                {{ strtoupper($item->status) }}
                                            </span>

                                            @if($isUrgent)
                                                <span class="urgent-badge">🚨 URGENT</span>
                                            @endif
                                        </div>

                                    </div>
                                </div>

                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <h4>Tidak ada data permintaan di filter ini.</h4>
                    </div>
                @endforelse

            </div>
        </div>

        <div class="slide-indicator">
            <span id="slideText"></span>
        </div>
    </div>

    <div class="footer">
        <div class="ticker-wrapper" wire:key="ticker-{{ md5($runningText) }}">
            {!! $runningText !!}
        </div>
    </div>
</div>
