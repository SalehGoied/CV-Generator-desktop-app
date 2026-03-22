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
            font-size: 20pt;
            margin: 0 0 8px 0;
            font-weight: bold;
            color: #fff;
        }
    </style>
</head>

<body>
    <div style="background:#0f766e;color:#fff;padding:16px;margin:-20px -20px 16px -20px;">
        <h1>{{ $cv->full_name }}</h1>
        <p style="font-size:10pt;margin:0;color:#d1fae5;">
            @if ($cv->email)
                <span style="margin-right:12px;">{{ $cv->email }}</span>
            @endif
            @if ($cv->phone)
                <span>{{ $cv->phone }}</span>
            @endif
        </p>
        @if ($cv->address)
            <p style="font-size:9pt;margin:8px 0 0 0;color:#ecfdf5;white-space:pre-line;">{{ $cv->address }}</p>
        @endif
        <p style="font-size:9pt;margin:8px 0 0 0;color:#ecfdf5;">
            @if ($cv->linkedin)
                <a href="{{ $cv->linkedin }}" style="color:#ecfdf5;margin-right:10px;">LinkedIn</a>
            @endif
            @if ($cv->github)
                <a href="{{ $cv->github }}" style="color:#ecfdf5;margin-right:10px;">GitHub</a>
            @endif
            @if ($cv->website)
                <a href="{{ $cv->website }}" style="color:#ecfdf5;">Website</a>
            @endif
        </p>
    </div>
    @include('cv.pdf.partials.sections')
</body>

</html>
