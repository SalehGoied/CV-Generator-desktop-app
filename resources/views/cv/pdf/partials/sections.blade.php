@php
    $hideSkills = $hideSkills ?? false;
@endphp

@if ($cv->summary)
    <h2 style="font-size:9pt;letter-spacing:0.08em;text-transform:uppercase;color:#0f766e;border-bottom:1px solid #d4d4d8;padding-bottom:4px;margin:18px 0 10px 0;">
        Summary</h2>
    <p style="margin:0;white-space:pre-line;font-size:10pt;line-height:1.45;">{{ $cv->summary }}</p>
@endif

@if ($cv->experiences->isNotEmpty())
    <h2 style="font-size:9pt;letter-spacing:0.08em;text-transform:uppercase;color:#0f766e;border-bottom:1px solid #d4d4d8;padding-bottom:4px;margin:18px 0 10px 0;">
        Experience</h2>
    @foreach ($cv->experiences as $job)
        <div style="margin-bottom:14px;">
            <div>
                <span style="float:right;font-size:10pt;color:#52525b;">{{ $job->period }}</span>
                <span style="font-weight:bold;font-size:11pt;">{{ $job->title }}</span>
            </div>
            <div style="clear:both;"></div>
            <p style="font-size:10pt;color:#0f766e;font-weight:bold;margin:2px 0 4px 0;">{{ $job->company }}</p>
            @if ($job->description)
                <p style="margin:0;white-space:pre-line;font-size:10pt;">{{ $job->description }}</p>
            @endif
            @foreach ($job->linkList() as $link)
                @if (! empty($link['url']))
                    <p style="font-size:9pt;margin:4px 0 0 0;"><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></p>
                @endif
            @endforeach
        </div>
    @endforeach
@endif

@if ($cv->educationRows->isNotEmpty())
    <h2 style="font-size:9pt;letter-spacing:0.08em;text-transform:uppercase;color:#0f766e;border-bottom:1px solid #d4d4d8;padding-bottom:4px;margin:18px 0 10px 0;">
        Education</h2>
    @foreach ($cv->educationRows as $edu)
        <div style="margin-bottom:10px;">
            <span style="float:right;font-size:10pt;color:#52525b;">{{ $edu->year }}</span>
            <p style="font-weight:bold;margin:0;font-size:11pt;">{{ $edu->degree }}</p>
            <p style="font-size:10pt;color:#3f3f46;margin:2px 0 0 0;">{{ $edu->school }}</p>
            <div style="clear:both;"></div>
            @if ($edu->description)
                <p style="margin:4px 0 0 0;white-space:pre-line;font-size:10pt;">{{ $edu->description }}</p>
            @endif
            @foreach ($edu->linkList() as $link)
                @if (! empty($link['url']))
                    <p style="font-size:9pt;margin:4px 0 0 0;"><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></p>
                @endif
            @endforeach
        </div>
    @endforeach
@endif

@if ($cv->projects->isNotEmpty())
    <h2 style="font-size:9pt;letter-spacing:0.08em;text-transform:uppercase;color:#0f766e;border-bottom:1px solid #d4d4d8;padding-bottom:4px;margin:18px 0 10px 0;">
        Projects</h2>
    @foreach ($cv->projects as $project)
        <div style="margin-bottom:12px;">
            <p style="font-weight:bold;margin:0;font-size:11pt;">{{ $project->title }}</p>
            @if ($project->url)
                <p style="font-size:9pt;margin:2px 0 0 0;"><a href="{{ $project->url }}">Visit project</a></p>
            @endif
            @if ($project->description)
                <p style="margin:4px 0 0 0;white-space:pre-line;font-size:10pt;">{{ $project->description }}</p>
            @endif
            @foreach ($project->linkList() as $link)
                @if (! empty($link['url']))
                    <p style="font-size:9pt;margin:4px 0 0 0;"><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></p>
                @endif
            @endforeach
        </div>
    @endforeach
@endif

@if (! $hideSkills && $cv->skillList())
    <h2 style="font-size:9pt;letter-spacing:0.08em;text-transform:uppercase;color:#0f766e;border-bottom:1px solid #d4d4d8;padding-bottom:4px;margin:18px 0 10px 0;">
        Skills</h2>
    <ul style="margin:0;padding-left:18px;font-size:10pt;">
        @foreach ($cv->skillList() as $skill)
            <li style="margin-bottom:4px;">{{ $skill }}</li>
        @endforeach
    </ul>
@endif

@if ($cv->otherSections->isNotEmpty())
    <h2 style="font-size:9pt;letter-spacing:0.08em;text-transform:uppercase;color:#0f766e;border-bottom:1px solid #d4d4d8;padding-bottom:4px;margin:18px 0 10px 0;">
        Other</h2>
    @foreach ($cv->otherSections as $other)
        <div style="margin-bottom:12px;">
            @if ($other->title)
                <p style="font-weight:bold;margin:0;font-size:11pt;">{{ $other->title }}</p>
            @endif
            @if ($other->body)
                <p style="margin:4px 0 0 0;white-space:pre-line;font-size:10pt;">{{ $other->body }}</p>
            @endif
            @foreach ($other->linkList() as $link)
                @if (! empty($link['url']))
                    <p style="font-size:9pt;margin:4px 0 0 0;"><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></p>
                @endif
            @endforeach
        </div>
    @endforeach
@endif
