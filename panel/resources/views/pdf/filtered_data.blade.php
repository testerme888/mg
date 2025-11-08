<!DOCTYPE html>
<html>
<head>
    <title>Filtered Data</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, td, th {
            border: 1px solid black;
            padding: 8px;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2>Gift Records</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>User ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->userid }}</td>
                    <td>{{ $d->first_name }} {{ $d->last_name }}</td>
                    <td>{{ $d->address }}</td>
                    <td>{{ ucfirst($d->status) }}</td>
                    <td>{{ $d->date }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No data found for the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
