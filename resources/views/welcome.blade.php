<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }}</title>
    @vite('resources/js/app.js')
</head>
<body>
    <header class="bg-blue-500 mb-4">
        <nav class="p-4">
            <a class="text-amber-50 font-bold p-4" href="#">NUMID</a>
            <a class="text-amber-50 font-bold p-4" href="#">Nossos Trabalhos</a>
        </nav>
    </header>
    <main class="mb-4">
        <form method="POST" class="flex flex-col w-1/4">
            <h2 class="p-4 text-2xl font-semibold">Acessar Sistema</h2>
            <div class="w-full p-4">
                <label class="font-semibold" for="email">E-mail</label>
                <input type="email" class="p-2 w-full border" placeholder="Digite seu e-mail" required id="email" name="email">
            </div>
            <div class="w-full p-4">
                <label class="font-semibold" for="email">Senha</label>
                <input type="password" class="p-2 w-full border" placeholder="Digite sua senha" required id="password" name="password">
            </div>
            <div class="w-full ml-4">
                <button class="bg-blue-500 text-white font-semibold p-3"> Acessar</button>
            </div>
        </form>
    </main>
    <footer class="mx-auto bg-black p-4">
        <p class="text-center text-white font-bold">Página criada pela NUMID/BRB. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
