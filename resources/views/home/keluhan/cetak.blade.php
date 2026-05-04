<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Keluhan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #111;
            margin: 30px;
        }

        /* HEADER */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .header p {
            margin: 4px 0;
            font-size: 12px;
            color: #666;
        }

        /* PERIODE */
        .periode {
            text-align: center;
            margin-bottom: 18px;
            font-weight: bold;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f2f2f2;
            padding: 10px;
            border: 1px solid #ccc;
            font-size: 12px;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 12px;
        }

        tr:nth-child(even) {
            background: #fafafa;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        /* STATUS */
        .status {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .diproses {
            background: #dbeafe;
            color: #1e40af;
        }

        .selesai {
            background: #d1fae5;
            color: #065f46;
        }

        /* FOOTER */
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 11px;
            color: #666;
        }

        /* PRINT FIX */
        @media print {
            body {
                margin: 20px;
            }
        }
    </style>
</head>

<body onload="window.print()">

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN DATA KELUHAN</h2>
        <p>Sistem Informasi Keluhan Peserta</p>
    </div>

    {{-- PERIODE --}}
    <div class="periode">
        @if(!empty($dari) && !empty($sampai))
            Periode:
            {{ \Carbon\Carbon::parse($dari)->format('d-m-Y') }}
            s/d
            {{ \Carbon\Carbon::parse($sampai)->format('d-m-Y') }}
        @else
            Periode: Semua Data
        @endif
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Nama Peserta</th>
                <th width="30%">Jenis Keluhan</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($keluhans as $k)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>

                <td class="text-left">
                    {{ $k->peserta->nama_peserta ?? '-' }}
                </td>

                <td class="text-left">
                    {{ $k->jenis_keluhan }}
                </td>

                <td class="text-center">
                    {{ $k->tanggal_keluhan ? \Carbon\Carbon::parse($k->tanggal_keluhan)->format('d-m-Y') : '-' }}
                </td>

                <td class="text-center">
                    @if($k->status_keluhan == 0)
                        <span class="status menunggu">Menunggu</span>
                    @elseif($k->status_keluhan == 1)
                        <span class="status diproses">Diproses</span>
                    @else
                        <span class="status selesai">Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dicetak pada:
        {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
    </div>

</body>
</html>