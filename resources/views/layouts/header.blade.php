<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/header.css')
</head>

<body>

    <div class="header">
        <div class="header-container">
            <a href="{{ route('main') }}" style="display: flex; align-items: center; text-decoration: none;">
                <img class="main-logo" src="{{ asset('imgs/logo-main.png') }}" alt="University Background"
                    style="width: 65px; height: auto; margin-right: 10px;">
                <h4 style="color:white;">University<span style="color: #007BFF;">Finds</span>
                </h4>
            </a>
        </div>
    </div>


</body>

</html>
