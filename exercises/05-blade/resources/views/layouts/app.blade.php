<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Catalogue')</title>
  </head>
  <body>
    <header>Mon Shop</header>
    <main>@yield('content')</main>
    <footer>&copy; {{ date('Y') }}</footer>
  </body>
</html>
