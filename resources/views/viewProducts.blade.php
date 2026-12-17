<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    {{-- // Array ka adar ak sa zada array ho to ya wala method sa print hota ha  --}}
{{--
<h1>Product Details</h1>
@foreach ( $prod as $item )

<p>{{ $item['prodName'] }}</p>
<p>{{ $item['prodPrice'] }}</p>
<p>{{ $item['prodDesc'] }}</p>

@endforeach

<hr>
<p>{{$prod[1]['prodName']}}</p> --}}


{{-- // single array ho to aasay print hota ha --}}

<h1>Product Details</h1>
@foreach ( $prod as $item )

<p>{{ $item }}</p>
<p>{{ $item }}</p>
<p>{{ $item}}</p>

@endforeach

<hr>
<p>{{$item}}</p>



</body>
</html>

