@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
    <style>
        .dashboard-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .welcome-card h2 {
            color: #2c3e50;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .stat-card.orange {
            background: linear-gradient(135deg, #f46b45 0%, #eea849 100%);
        }

        .stat-card.red {
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
        }

        .stat-number {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            opacity: 0.9;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .menu-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: #2c3e50;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .menu-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .menu-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .menu-desc {
            font-size: 13px;
            color: #7f8c8d;
        }

        .info-section {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-top: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .info-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        .info-list {
            list-style: none;
        }

        .info-list li {
            padding: 10px 0;
            border-bottom: 1px solid #ecf0f1;
            color: #7f8c8d;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-list strong {
            color: #2c3e50;
        }
    </style>
@endsection

@section('content')
    <div class="dashboard-container">
        <div class="welcome-card">
            <h2>🏥 Selamat Datang di Sistem Rumah Sakit</h2>
            <p>Kelola data pasien, jadwal dokter, dan layanan kesehatan dengan mudah</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">150</div>
                    <div class="stat-label">Total Pasien</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-number">42</div>
                    <div class="stat-label">Dokter Tersedia</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-number">8</div>
                    <div class="stat-label">Ruang Operasi</div>
                </div>
                <div class="stat-card red">
                    <div class="stat-number">25</div>
                    <div class="stat-label">Pasien Hari Ini</div>
                </div>
            </div>
        </div>

        <div class="welcome-card">
            <h3 style="text-align: left; color: #2c3e50; margin-bottom: 20px;">Menu Utama</h3>
            <div class="menu-grid">
                <div class="menu-item">
                    <div class="menu-icon">👥</div>
                    <div class="menu-title">Data Pasien</div>
                    <div class="menu-desc">Kelola data pasien</div>
                </div>
                <div class="menu-item">
                    <div class="menu-icon">👨‍⚕️</div>
                    <div class="menu-title">Daftar Dokter</div>
                    <div class="menu-desc">Lihat profil dokter</div>
                </div>
                <div class="menu-item">
                    <div class="menu-icon">📋</div>
                    <div class="menu-title">Jadwal Praktik</div>
                    <div class="menu-desc">Atur jadwal dokter</div>
                </div>
                <div class="menu-item">
                    <div class="menu-icon">🏨</div>
                    <div class="menu-title">Ruang Rawat</div>
                    <div class="menu-desc">Status ruang inap</div>
                </div>
                <div class="menu-item">
                    <div class="menu-icon">💊</div>
                    <div class="menu-title">Obat & Resep</div>
                    <div class="menu-desc">Kelola obat</div>
                </div>
                <div class="menu-item">
                    <div class="menu-icon">📊</div>
                    <div class="menu-title">Laporan</div>
                    <div class="menu-desc">Lihat statistik</div>
                </div>
            </div>
        </div>

        <div class="info-section">
            <h3>📢 Informasi Penting</h3>
            <ul class="info-list">
                <li><strong>Jam Operasional:</strong> Senin - Minggu, 07:00 - 22:00</li>
                <li><strong>Layanan Gawat Darurat:</strong> 24 Jam Tersedia</li>
                <li><strong>Nomor Telepon:</strong> (021) 5555-0123</li>
                <li><strong>Email:</strong> info@rumahsakit.com</li>
                <li><strong>Alamat:</strong> Jl. Kesehatan No. 123, Jakarta</li>
            </ul>
        </div>

        <div class="info-section">
            <h3>📝 Informasi Akun</h3>
            <ul class="info-list">
                <li><strong>Nama:</strong> {{ Auth::user()->name }}</li>
                <li><strong>Email:</strong> {{ Auth::user()->email }}</li>
                <li><strong>Bergabung Sejak:</strong> {{ Auth::user()->created_at->format('d F Y') }}</li>
                <li><strong>Status:</strong> Aktif ✓</li>
            </ul>
        </div>
    </div>
@endsection
