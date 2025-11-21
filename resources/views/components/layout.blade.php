<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Natale</title>
    {{-- Google Fonts, Bootstrap, Bootstrap Icons, style.css --}}
    @vite('resources/css/app.css')
</head>

<body>

    {{-- navbar --}}
    <x-navbar></x-navbar>

    {{-- header + main --}}
    {{ $slot }}



    @vite('resources/js/app.js')
</body>

</html>
