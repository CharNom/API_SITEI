<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Log Presensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: #ffffff;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(135deg, #005052 0%, #006B6D 100%);
            color: #ffffff;
            padding: 22px 28px;
            margin-bottom: 0;
        }

        .header-inner {
            display: flex;
            align-items: center;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 18px;
            font-size: 26px;
        }

        .header-text h1 {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .header-text p {
            font-size: 10px;
            opacity: 0.80;
            margin-top: 3px;
        }

        .header-meta {
            text-align: right;
            font-size: 9px;
            opacity: 0.80;
            margin-top: 10px;
        }

        /* ===== RINGKASAN ===== */
        .summary-bar {
            background: #f0fafa;
            border-bottom: 2px solid #006B6D;
            padding: 14px 28px;
            display: flex;
            gap: 0;
        }

        .summary-item {
            flex: 1;
            text-align: center;
            border-right: 1px solid #d0e8e8;
        }

        .summary-item:last-child {
            border-right: none;
        }

        .summary-value {
            font-size: 22px;
            font-weight: bold;
            color: #006B6D;
            line-height: 1.1;
        }

        .summary-label {
            font-size: 9px;
            color: #555;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .summary-flagged .summary-value {
            color: #B05000;
        }

        /* ===== TABEL ===== */
        .table-wrapper {
            padding: 18px 28px 24px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #005052;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            padding-bottom: 4px;
            border-bottom: 1px solid #b0d8d8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        thead tr {
            background: #005052;
            color: #ffffff;
        }

        thead th {
            padding: 8px 10px;
            text-align: left;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        tbody tr:nth-child(even) {
            background: #f5fbfb;
        }

        tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        tbody tr.flagged {
            background: #fff5ec;
        }

        tbody td {
            padding: 7px 10px;
            vertical-align: middle;
            border-bottom: 1px solid #e8f0f0;
        }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-in {
            background: #e0f5ea;
            color: #176B40;
        }

        .badge-out {
            background: #e0eef9;
            color: #1B4F8A;
        }

        .badge-flagged {
            background: #ffebe0;
            color: #B05000;
        }

        .badge-ok {
            background: #e0f5ea;
            color: #176B40;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            font-size: 8px;
            color: #888;
            padding: 12px 28px;
            border-top: 1px solid #e0e0e0;
            margin-top: 8px;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-inner">
            <div class="header-icon">&#9877;</div>
            <div class="header-text">
                <h1>Laporan Log Presensi</h1>
                <p>Sistem Presensi Dosen &amp; Admin — Fakultas Kedokteran UNRI</p>
            </div>
        </div>
        <div class="header-meta">
            Dicetak pada: {{ $generatedAt }}<br>
            Total data: {{ $totalLogs }} entri
        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="summary-bar">
        <div class="summary-item">
            <div class="summary-value">{{ $totalLogs }}</div>
            <div class="summary-label">Total Log</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $checkInCount }}</div>
            <div class="summary-label">Check In</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $checkOutCount }}</div>
            <div class="summary-label">Check Out</div>
        </div>
        <div class="summary-item summary-flagged">
            <div class="summary-value">{{ $flaggedCount }}</div>
            <div class="summary-label">Perlu Perhatian</div>
        </div>
        <div class="summary-item">
            <div class="summary-value">{{ $uniqueUsers }}</div>
            <div class="summary-label">Pengguna Unik</div>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="table-wrapper">
        <div class="section-title">Detail Log Presensi (Seluruh Data)</div>

        @if($logs->isEmpty())
            <div class="no-data">Tidak ada data presensi yang tersedia.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width:4%">#</th>
                        <th style="width:18%">Nama Pengguna</th>
                        <th style="width:10%">NIP / NIM</th>
                        <th style="width:9%">Tipe</th>
                        <th style="width:16%">Waktu Presensi</th>
                        <th style="width:12%">Lintang</th>
                        <th style="width:12%">Bujur</th>
                        <th style="width:10%">Area Lokasi</th>
                        <th style="width:9%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $index => $log)
                    <tr class="{{ $log->is_flagged ? 'flagged' : '' }}">
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $log->user->name ?? '—' }}</strong></td>
                        <td style="font-size:9px; color:#555;">{{ $log->user->identifier ?? '—' }}</td>
                        <td>
                            @if($log->type === 'check_in')
                                <span class="badge badge-in">Masuk</span>
                            @else
                                <span class="badge badge-out">Pulang</span>
                            @endif
                        </td>
                        <td style="font-size:9px;">{{ $log->attended_at ? $log->attended_at->format('d/m/Y H:i') : '—' }}</td>
                        <td style="font-size:9px; color:#555;">{{ number_format($log->latitude, 6) }}</td>
                        <td style="font-size:9px; color:#555;">{{ number_format($log->longitude, 6) }}</td>
                        <td style="font-size:9px;">{{ $log->locationArea->name ?? '—' }}</td>
                        <td>
                            @if($log->is_flagged)
                                <span class="badge badge-flagged">Flagged</span>
                            @else
                                <span class="badge badge-ok">Valid</span>
                            @endif
                        </td>
                    </tr>
                    @if($log->is_flagged && $log->flag_reason)
                    <tr class="flagged">
                        <td></td>
                        <td colspan="8" style="font-size:8px; color:#B05000; padding-top:0; border-top:none;">
                            &#9888; Alasan: {{ $log->flag_reason }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Laporan ini digenerate secara otomatis oleh Sistem PresensiFK &bull; Fakultas Kedokteran Universitas Riau &bull; {{ $generatedAt }}
    </div>

</body>
</html>
