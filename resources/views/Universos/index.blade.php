<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Universes</title>
    <style>
        table { width: 30%; border-collapse: collapse; }
        th, td { text-align: left; padding: 5px; }
    </style>
</head>
<body>
    <h1>All Universes</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Company</th>
                <th>Age</th>
            </tr>
        </thead>
        <tbody>
            @foreach($universes as $universe)
                <tr>
                    <td>{{ $universe->id }}</td>
                    <td>{{ $universe->name }}</td>
                    <td>{{ $universe->company }}</td>
                    <td>{{ $universe->age }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="{{ route('universes.create') }}">Create New Universe</a>
</body>
</html>