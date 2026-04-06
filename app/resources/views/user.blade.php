<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    hello world
    <br><br>
    user: {{ $user }}

    <br>
    {{ date('d/m/y')}}
    <br>

    @php

        $total = 100;
        $arr = [];

    @endphp

    @if(1)
        {{ $user->name }}
    @endif
    <br><br>
    @if($total > 80)
        Muito caro
    @endif
    <br><br>
    @empty($arr)
        O array esta vazio 
    @endempty


</body>
</html>
