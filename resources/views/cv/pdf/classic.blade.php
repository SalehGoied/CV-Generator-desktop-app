<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 36px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11pt;
            color: #1a1a1a;
            line-height: 1.45;
        }

        h1 {
            font-size: 22pt;
            margin: 0 0 8px 0;
            font-weight: bold;
        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>
    <h1>{{ $cv->full_name }}</h1>
    @include('cv.pdf.partials.meta')
    @include('cv.pdf.partials.sections')
</body>

</html>
