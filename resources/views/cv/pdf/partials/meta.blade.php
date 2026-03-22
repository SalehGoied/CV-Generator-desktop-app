<p style="font-size:10pt;color:#444;margin:0 0 12px 0;">
    @if ($cv->email)
        <span style="margin-right:16px;">{{ $cv->email }}</span>
    @endif
    @if ($cv->phone)
        <span style="margin-right:16px;">{{ $cv->phone }}</span>
    @endif
</p>
@if ($cv->address)
    <p style="font-size:10pt;color:#444;margin:0 0 8px 0;white-space:pre-line;">{{ $cv->address }}</p>
@endif
<p style="font-size:10pt;margin:0 0 16px 0;">
    @if ($cv->linkedin)
        <a href="{{ $cv->linkedin }}" style="color:#0f766e;margin-right:12px;">LinkedIn</a>
    @endif
    @if ($cv->github)
        <a href="{{ $cv->github }}" style="color:#0f766e;margin-right:12px;">GitHub</a>
    @endif
    @if ($cv->website)
        <a href="{{ $cv->website }}" style="color:#0f766e;">Website</a>
    @endif
</p>
