<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Export Journals</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        .header-section h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }
        .header-section p {
            margin: 5px 0;
            font-size: 12pt;
        }
    </style>
</head>
<body>

    <!-- Header Judul -->
    <div class="header-section">
        <h2>Data Jurnal Kelas {{ $journals->first()?->classroom?->name ?? '-' }}</h2>
        <p>Tanggal Export: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</p>
    </div>

    <!-- Tabel Utama -->
    <table>
        <thead>
            <tr>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 50px;">No</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 150px;">Judul</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 250px;">Deskripsi</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 100px;">Tanggal</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 120px;">Mapel</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 200px;">Sakit</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 200px;">Izin</th>
                <th style="background-color: #ff0000; color: white; font-weight: bold; width: 200px;">Alpha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($journals as $journal)
            <tr>
                <td style="width: 50px;">{{ $loop->iteration }}</td>
                <td style="width: 150px;">{{ $journal->title }}</td>
                <td style="width: 250px; word-wrap: break-word;">{{ $journal->description }}</td>
                <td style="width: 100px;">{{ \Carbon\Carbon::parse($journal->date)->format('d-m-Y') }}</td>
                <td style="width: 120px;">{{ $journal->lesson->name }}</td>
                <td style="width: 200px; word-wrap: break-word;">
                    @forelse($journal->sick as $sick)
                        {{ $sick->profile->name }},
                    @empty
                        -
                    @endforelse
                </td>
                <td style="width: 200px; word-wrap: break-word;">
                    @forelse($journal->permit as $permit)
                        {{ $permit->profile->name }},
                    @empty
                        -
                    @endforelse
                </td>
                <td style="width: 200px; word-wrap: break-word;">
                    @forelse($journal->alpha as $alpha)
                        {{ $alpha->profile->name }},
                    @empty
                        -
                    @endforelse
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
