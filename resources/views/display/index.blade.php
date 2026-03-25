<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DISFO – Display Permintaan Tenaga Kerja</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap + Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: linear-gradient(135deg, #020617, #0f172a);
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        /* ================= HEADER ================= */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }
        .header-divider {
            margin-top: 10px;
            width: 480px;              /* panjang garis */
            height: 6px;               /* tebal garis */
            border-radius: 6px;
            background: linear-gradient(
                to right,
                #38bdf8,
                #60a5fa,
                rgba(255,255,255,0)
            );
        }

        .header-left {
            display: flex;
            flex-direction: column;
        }

        .title {
            font-size: 38px;
            font-weight: bold;
            margin: 0;
        }

        .subtitle {
            font-size: 18px;
            color: #93c5fd;
            margin-top: 6px;
        }

        .clock {
            text-align: right;
        }

        .clock-time {
            font-size: 34px;
            font-weight: bold;
        }

        .clock-date {
            font-size: 16px;
            opacity: .85;
        }

        /* ================= MINI CARD ================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: rgba(46, 229, 246, 0.567);
            border-radius: 16px;
            padding: 20px;
            position: relative;
        }

        .stat-card h2 {
            font-size: 34px;
            margin: 6px 0 0;
        }

        .stat-card i {
            position: absolute;
            right: 16px;
            top: 16px;
            font-size: 34px;
            opacity: .5;
        }

        /* ================= FILTER ================= */
        .filter-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filter-bar button {
            padding: 10px 18px;
            border-radius: 10px;
            border: none;
            background: rgba(255,255,255,.2);
            color: white;
            font-weight: 600;
        }

        .filter-bar button.active {
            background: white;
            color: #020617;
        }

        .filter-btn {
            padding: 10px 18px;
            border-radius: 10px;
            background: rgba(46, 229, 246, 0.567);
            color: white;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .filter-btn.active {
            background: white;
            color: #020617;
        }


        /* ================= CARD ================= */
        .card-permintaan {
            background: #020617;
            border: 2px solid #1e293b;
            border-radius: 24px;
            padding: 28px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,.4);
        }

        .company {
            font-size: 22px;
            font-weight: bold;
            color: #38bdf8;
        }

        .position {
            font-size: 30px;
            font-weight: bold;
            margin: 10px 0;
        }

        .meta {
            font-size: 22px;
            line-height: 1.6;
        }

        .status {
            font-size: 18px;
            padding: 8px 22px;
            border-radius: 50px;
            display: inline-block;
            font-weight: bold;
            margin-top: 16px;
        }

        .status-baru { background: #2563eb; }
        .status-proses { background: #f59e0b; color: #000; }

        .carousel-item {
            padding: 10px 0;
        }

        /* ================= SLIDE DOT ================= */
        .slide-indicator {
            text-align: center;
            margin-top: 10px;
            font-size: 18px;
            opacity: .9;
        }

        /* ================= FOOTER ================= */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: rgba(0,0,0,.8);
            padding: 12px 10px;
            font-size: 20px;
            font-weight: 500;
            overflow: hidden;
            white-space: nowrap;
            display: flex;
            align-items: center;
            z-index: 100;
        }
        .ticker-wrapper {
            display: inline-block;
            white-space: nowrap;
            padding-left: 100%; /* Mulai dari paling kanan */
            animation: tickerAnim 35s linear infinite;
        }
        @keyframes tickerAnim {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        /* ================= URGENT ================= */
        .urgent-badge {
            background: #dc2626;
            color: white;
            font-weight: bold;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 14px;
            animation: blinkUrgent 1s infinite;
            box-shadow: 0 0 12px rgba(220,38,38,.8);
        }

        @keyframes blinkUrgent {
            0%   { opacity: 1; }
            50%  { opacity: .3; }
            100% { opacity: 1; }
        }

        .deadline-warning {
            color: #fca5a5;
            font-size: 16px;
            margin-top: 6px;
        }

    </style>
    @livewireStyles
</head>

<body>

    <livewire:display-board />

    {{-- Tombol untuk mengatasi pemblokiran autoplay suara oleh browser --}}
    <button id="enableAudioBtn" style="position:fixed; top:20px; left:50%; transform:translateX(-50%); z-index:9999; padding:10px 24px; background:#dc2626; color:white; border:none; border-radius:12px; font-weight:bold; cursor:pointer; box-shadow:0 10px 20px rgba(0,0,0,0.5); display:none;" onclick="enableAudio()">
        🔊 Klik Di Sini Untuk Mengizinkan Suara Alarm Berbunyi
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').innerText =
                now.toLocaleTimeString('id-ID');
            document.getElementById('date').innerText =
                now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    
    <script>
        let urgentAudio = new Audio('/audio/nada-urgent.mp3');
        urgentAudio.loop = false;
        let urgentInterval = null;
    
        function enableAudio() {
            // Mainkan dan pause seketika untuk "membuka kunci" (unlock) audio context
            urgentAudio.play().then(() => {
                urgentAudio.pause();
                urgentAudio.currentTime = 0;
                document.getElementById('enableAudioBtn').style.display = 'none';
                // Cek ulang jika ada urgent setelah di-unlock
                checkAlarmState();
            }).catch(e => console.error("Gagal membuka audio:", e));
        }

        function hasUrgent() {
            return document.querySelectorAll('.urgent-badge').length > 0;
        }
    
        function startUrgentAlarm() {
            if (urgentInterval) return; // sudah jalan
            
            urgentAudio.currentTime = 0;
            let playPromise = urgentAudio.play();
            if (playPromise !== undefined) {
                playPromise.catch(error => {
                    console.warn("Autoplay diblokir oleh browser. Tampilkan tombol persetujuan.");
                    document.getElementById('enableAudioBtn').style.display = 'block';
                });
            }

            urgentInterval = setInterval(() => {
                urgentAudio.currentTime = 0;
                let intervalPromise = urgentAudio.play();
                if(intervalPromise !== undefined) {
                    intervalPromise.catch(()=>{});
                }
            }, 60000);
        }

    
        function stopUrgentAlarm() {
            if (urgentInterval) {
                clearInterval(urgentInterval);
                urgentInterval = null;
                urgentAudio.pause();
                urgentAudio.currentTime = 0;
            }
        }
        
        function checkAlarmState() {
            if (hasUrgent()) {
                startUrgentAlarm();
            } else {
                stopUrgentAlarm();
            }
        }

        // Livewire v3 hook to check when component updates
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('morph.updated', ({ component, el }) => {
                checkAlarmState();
            });
        });
        
        window.addEventListener('load', () => {
            checkAlarmState();
        });
    </script>
    @livewireScripts
</body>
</html>
