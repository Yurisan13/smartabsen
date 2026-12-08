<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Siswa</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .school-name {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 14pt;
            font-weight: bold;
            margin-top: 10px;
        }
        .period {
            color: #666;
            margin-top: 5px;
        }
        .stats {
            margin-bottom: 20px;
        }
        .stats-grid {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        .stat-item {
            background: #f5f5f5;
            padding: 8px 15px;
            border-radius: 5px;
            text-align: center;
        }
        .stat-value {
            font-size: 14pt;
            font-weight: bold;
        }
        .stat-label {
            font-size: 8pt;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .status-hadir { background: #d1fae5; }
        .status-terlambat { background: #fef3c7; }
        .status-izin { background: #dbeafe; }
        .status-sakit { background: #dbeafe; }
        .status-alpha { background: #fee2e2; }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .signature {
            margin-top: 60px;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin-left: auto;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">{{ $settings->school_name }}</div>
        <div>{{ $settings->school_address }}</div>
        <div class="report-title">LAPORAN ABSENSI SISWA</div>
        @if($className)
        <div>Kelas: {{ $className }}</div>
        @endif
        <div class="period">Periode: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') }}</div>
    </div>

    <div class="stats">
        <strong>Ringkasan:</strong>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ $stats['total'] }}</div>
                <div class="stat-label">Total</div>
            </div>
            <div class="stat-item" style="background: #d1fae5;">
                <div class="stat-value">{{ $stats['hadir'] }}</div>
                <div class="stat-label">Hadir</div>
            </div>
            <div class="stat-item" style="background: #fef3c7;">
                <div class="stat-value">{{ $stats['terlambat'] }}</div>
                <div class="stat-label">Terlambat</div>
            </div>
            <div class="stat-item" style="background: #dbeafe;">
                <div class="stat-value">{{ $stats['izin'] }}</div>
                <div class="stat-label">Izin</div>
            </div>
            <div class="stat-item" style="background: #dbeafe;">
                <div class="stat-value">{{ $stats['sakit'] }}</div>
                <div class="stat-label">Sakit</div>
            </div>
            <div class="stat-item" style="background: #fee2e2;">
                <div class="stat-value">{{ $stats['alpha'] }}</div>
                <div class="stat-label">Alpha</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 70px;">Tanggal</th>
                <th style="width: 80px;">NISN</th>
                <th>Nama Siswa</th>
                <th style="width: 60px;">Kelas</th>
                <th class="text-center" style="width: 60px;">Jam Masuk</th>
                <th class="text-center" style="width: 60px;">Jam Pulang</th>
                <th class="text-center" style="width: 60px;">Status</th>
                <th class="text-center" style="width: 50px;">Late</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($attendances as $attendance)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $attendance->date->format('d/m/Y') }}</td>
                <td>{{ $attendance->nisn }}</td>
                <td>{{ $attendance->student->name ?? '-' }}</td>
                <td>{{ $attendance->student->class->name ?? '-' }}</td>
                <td class="text-center">{{ $attendance->check_in ? date('H:i', strtotime($attendance->check_in)) : '-' }}</td>
                <td class="text-center">{{ $attendance->check_out ? date('H:i', strtotime($attendance->check_out)) : '-' }}</td>
                <td class="text-center status-{{ $attendance->status }}">{{ $attendance->status_label }}</td>
                <td class="text-center">{{ $attendance->late_minutes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div>Dicetak pada: {{ now()->locale('id')->isoFormat('dddd, D MMMM Y H:mm') }}</div>
        <div class="signature">
            <div>Mengetahui,</div>
            <div class="signature-line">Kepala Sekolah</div>
        </div>
    </div>
</body>
</html>
