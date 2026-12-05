@php
    $firstName = "OWAIS";
    $secondName = "IRTIZA";
    $thirdtName = "MUDASSIR";
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body{
         color: aliceblue 
        }
    </style>
    
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>
<body>
 
    <div class="container">
            <h1 class="text-center m-5 theme-warning theme-contrast" style="color:red">laravel Project</h1>
<h2 class="p-2 theme-secondary theme-contrast">{{$firstName}}</h2>
<h2 class="p-2 theme-secondary theme-contrast">{{$secondName}}</h2>
<h2 class="p-2 theme-secondary theme-contrast">{{$thirdtName}}</h2>

    </div>







<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>

