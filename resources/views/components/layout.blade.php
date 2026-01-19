<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Musica</title>
       @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body>
    <x-navbar />
    {{$slot}}
    <script src="https://kit.fontawesome.com/c434305017.js" crossorigin="anonymous"></script>
  </body>
</html>