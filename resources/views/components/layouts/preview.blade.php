<!DOCTYPE html>
<html lang="en">
<head>
    <meta content="noindex, nofollow" name="robots">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Preview Cetak</title>
    <link href="{{ asset('css/cetak.css') }}?v=1739270873" rel="stylesheet">
    <style type="text/css" media="screen">
        .garis_bawah {
            text-decoration: none;
            padding-bottom: 1px;
            border-bottom: 1px solid #000;
            display: inline; /*Add this*/
            left: 50%; /*Add this*/
            transform: translate(-50%, 0); /*Add this*/
        }
    </style>
</head>

<body>
{{--    <span class="tombol"--}}
{{--          style="text-align: center; width: 100%; display: block; margin-top: 30px; margin-bottom: -20px;"--}}
{{--          class="btn-print">--}}
{{--	  <button style="cursor: pointer;" onclick="window.print()" class="btn-print tombol">Cetak BAST</button>&nbsp--}}
{{--        <!-- onclick="javascript:window.print()" -->--}}
{{--	  <button class="btn-print tombol" style="cursor: pointer;" onClick="javascript:window.close()">Keluar</button>--}}
{{--	</span>--}}
<div class="book">
    @yield('content')
</div>
</body>
</html>
