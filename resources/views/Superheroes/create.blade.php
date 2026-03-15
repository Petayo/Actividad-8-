<!DOCTYPE html>
<html>
<head>
    <title>Create Superhero</title>
</head>
<body>
    <h1>Create Superhero</h1>
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Universe:</label><br>
        <input type="text" name="universe" required><br><br>

        <label>Power:</label><br>
        <input type="text" name="power" required><br><br>

        <button type="submit">Save Superhero</button>
    </form>
    <br>
    <a href="{{ route('superheroes.index') }}">Back to list</a>
</body>
</html>
