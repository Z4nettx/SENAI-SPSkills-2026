<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login shangai</title>
</head>
<body>
    <h1>Login</h1>
    <form action="/login" method="post">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>