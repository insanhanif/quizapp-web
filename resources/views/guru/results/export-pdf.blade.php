<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <style>
        body{
            font-family: DejaVu Sans;
            font-size:12px;
            color:#222;
        }

        h2{
            text-align:center;
            margin-bottom:4px;
        }

        .subtitle{
            text-align:center;
            margin-bottom:18px;
            color:#666;
        }

        .info{
            margin-bottom:15px;
        }

        .info p{
            margin:3px 0;
        }

        .warning{
            background:#fff3cd;
            border:1px solid #ffe69c;
            padding:10px;
            margin-bottom:15px;
            font-size:11px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #000;
            padding:6px;
        }

        th{
            background:#eeeeee;
            text-align:center;
        }

        td{
            vertical-align:middle;
        }

        .text-center{
            text-align:center;
        }

        .status-pass{
            color:#198754;
            font-weight:bold;
        }

        .status-fail{
            color:#dc3545;
            font-weight:bold;
        }

        .footer{
            margin-top:25px;
            font-size:11px;
            text-align:right;
            color:#666;
        }
    </style>
</head>

<body>
    <h2>LAPORAN HASIL KUIS</h2>

    <div class="subtitle">
        Quizify - Smart Online Quiz Platform
    </div>

    <div class="info">
        <p>
            <strong>Guru</strong> :
            {{ auth()->user()->name }}
        </p>
        <p>
            <strong>Tanggal Cetak</strong> :
            {{ now()->format('d F Y H:i') }}
        </p>
        <p>
            <strong>Total Data</strong> :
            {{ $results->count() }} hasil kuis
        </p>
    </div>

    <div class="warning">
        <strong>Catatan:</strong>
        Laporan ini hanya memuat hasil pengerjaan kuis milik guru yang sedang login.
        Nilai yang ditampilkan merupakan nilai akhir setelah kuis disubmit oleh siswa.
        Data pada laporan ini digunakan sebagai dokumentasi hasil evaluasi pembelajaran.
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="22%">Nama Siswa</th>
                <th width="12%">Kelas</th>
                <th width="24%">Quiz</th>
                <th width="10%">Nilai</th>
                <th width="12%">Status</th>
                <th width="15%">Submit</th>
            </tr>
        </thead>

        <tbody>
            @forelse($results as $result)
            <tr>
                <td class="text-center">
                    {{ $loop->iteration }}
                </td>
                <td>
                    {{ $result->student->user->name }}
                </td>
                <td class="text-center">
                    {{ $result->student->classroom->name }}
                </td>
                <td>
                    {{ $result->quiz->title }}
                </td>
                <td class="text-center">
                    {{ number_format($result->score,0) }}
                </td>
                <td class="text-center">
                    @if($result->score >= 75)
                        <span class="status-pass">
                            Lulus
                        </span>
                    @else
                        <span class="status-fail">
                            Tidak Lulus
                        </span>
                    @endif
                </td>
                <td class="text-center">
                    {{ optional($result->submitted_at)->format('d/m/Y H:i') }}
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="7" class="text-center">
                    Tidak ada data hasil kuis.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh sistem Quizify pada
        {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>