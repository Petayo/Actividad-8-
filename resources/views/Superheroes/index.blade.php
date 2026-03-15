<!DOCTYPE html>
<html>
<head>
    <title>Superheroes</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>All Superheroes</h1>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Universe</th>
                <th>Power</th>
            </tr>
        </thead>
        <tbody>
            @foreach($superheroes as $hero)
                <tr>
                    <td>{{ $hero->name }}</td>
                    <td>{{ $hero->universe }}</td>
                    <td>{{ $hero->power }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <a href="{{ route('superheroes.create') }}">Create New Superhero</a>
</body>
</html>