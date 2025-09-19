<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Black_Jack</h1>
    <form action="{{ route('game.black_jack') }}" method="POST">
        @csrf
        <button type="submit">Start</button>
    </form>
</body>
</html>