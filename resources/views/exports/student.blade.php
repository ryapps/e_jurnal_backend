<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-spacing: 0;
            border-collapse: separate;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 7px;
            line-height: 1.4;
            vertical-align: middle;
            text-align: center;
        }

        th {
            background-color: #B91C1C;
            color: #FFFFFF;
            text-align: center;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background-color: #FEE2E2;
        }

        .footer {
            margin-top: 20px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>{{ $title }}</h2>
        <p>Export tanggal: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <hr>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama</th>
                <th style="width: 20%;">Tanggal Bergabung</th>
                <th style="width: 15%;">Role</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td class="center">{{ $item['profile']['created_at'] }}</td>
                    <td class="center">{{ $item['role'] }}</td>
                    <td class="center">
                        {{ !empty($item['profile']['is_premium']) ? 'Premium' : 'Basic' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p> </p>
    </div>

</body>

</html>
