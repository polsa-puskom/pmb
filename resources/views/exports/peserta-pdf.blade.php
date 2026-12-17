<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Mahasiswa - {{ $prodiName }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #34495e;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 11px;
            color: #7f8c8d;
        }
        
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #3498db;
        }
        
        .summary h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #2c3e50;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
        }
        
        .summary-row {
            display: table-row;
        }
        
        .summary-item {
            display: table-cell;
            background: white;
            padding: 8px;
            border-radius: 3px;
            border: 1px solid #e9ecef;
            width: 50%;
        }
        
        .summary-item strong {
            color: #2980b9;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 11px;
        }
        
        th {
            background-color: #34495e;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #2c3e50;
        }
        
        td {
            padding: 8px;
            border: 1px solid #bdc3c7;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e8f4f8;
        }
        
        .status-reguler {
            background-color: #3498db;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-beasiswa {
            background-color: #27ae60;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-kip {
            background-color: #9b59b6;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-belum {
            background-color: #95a5a6;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #bdc3c7;
            padding-top: 15px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN MAHASISWA</h1>
        <h2>{{ $prodiName }}</h2>
        <p>Digenerate pada: {{ $generatedAt }}</p>
    </div>

    <div class="summary">
        <h3>Ringkasan Data</h3>
        <div class="summary-grid">
            <div class="summary-row">
                <div class="summary-item">
                    <strong>Total Mahasiswa:</strong> {{ $totalStudents }} orang
                </div>
                <div class="summary-item">
                    <strong>Program Studi:</strong> {{ $prodiName }}
                </div>
            </div>
            @if($statusSummary && count($statusSummary) > 0)
                @php $statusArray = $statusSummary->toArray(); $chunks = array_chunk($statusArray, 2, true); @endphp
                @foreach($chunks as $chunk)
                <div class="summary-row">
                    @foreach($chunk as $status => $count)
                    <div class="summary-item">
                        <strong>{{ $status }}:</strong> {{ $count }} orang
                    </div>
                    @endforeach
                    @if(count($chunk) == 1)
                    <div class="summary-item"></div>
                    @endif
                </div>
                @endforeach
            @endif
        </div>
    </div>

    @if($students->count() > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;">Nama Lengkap</th>
                <th style="width: 15%;">NIM</th>
                <th style="width: 25%;">Program Studi</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 10%;">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $student['nama'] }}</strong></td>
                <td style="text-align: center; font-weight: bold;">
                    {{ $student['nim'] }}
                </td>
                <td>{{ $student['prodi'] }}</td>
                <td style="text-align: center;">
                    @if($student['status'] === 'Mahasiswa Reguler')
                        <span class="status-reguler">{{ $student['status'] }}</span>
                    @elseif($student['status'] === 'Beasiswa Reguler')
                        <span class="status-beasiswa">{{ $student['status'] }}</span>
                    @elseif($student['status'] === 'Beasiswa KIP')
                        <span class="status-kip">{{ $student['status'] }}</span>
                    @else
                        <span class="status-belum">{{ $student['status'] }}</span>
                    @endif
                </td>
                <td style="font-size: 10px;">{{ $student['email'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-data">
        <h3>Tidak ada data mahasiswa untuk ditampilkan</h3>
        <p>Silakan periksa filter atau data yang dipilih</p>
    </div>
    @endif

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh Sistem Informasi PMB POLSA</p>
        <p>{{ $generatedAt }} | Total: {{ $totalStudents }} mahasiswa</p>
    </div>
</body>
</html>