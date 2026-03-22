{{-- Modern: PDF-like header + same section styling as classic body --}}
<article
    class="cv-preview-doc mt-8 mx-auto max-w-[680px] overflow-hidden rounded-sm border border-zinc-300/90 shadow-sm ring-1 ring-zinc-200/90">
    <div class="bg-gradient-to-r from-emerald-900 to-teal-900 px-8 py-9 text-white">
        <h2 class="text-2xl font-bold tracking-tight">{{ $cv->full_name }}</h2>
        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-[15px] leading-snug text-emerald-100">
            @if ($cv->email)
                <span>{{ $cv->email }}</span>
            @endif
            @if ($cv->phone)
                <span>{{ $cv->phone }}</span>
            @endif
        </div>
        @if ($cv->address)
            <p class="mt-3 whitespace-pre-line text-sm text-emerald-100/95">{{ $cv->address }}</p>
        @endif
        <div class="mt-4 flex flex-wrap gap-2 text-[15px]">
            @if ($cv->linkedin)
                <a href="{{ $cv->linkedin }}" class="rounded-full bg-white/15 px-3 py-1 font-medium text-white hover:bg-white/25"
                    target="_blank" rel="noopener noreferrer">LinkedIn</a>
            @endif
            @if ($cv->github)
                <a href="{{ $cv->github }}" class="rounded-full bg-white/15 px-3 py-1 font-medium text-white hover:bg-white/25"
                    target="_blank" rel="noopener noreferrer">GitHub</a>
            @endif
            @if ($cv->website)
                <a href="{{ $cv->website }}" class="rounded-full bg-white/15 px-3 py-1 font-medium text-white hover:bg-white/25"
                    target="_blank" rel="noopener noreferrer">Website</a>
            @endif
        </div>
    </div>
    <div class="space-y-8 bg-white px-8 py-9 text-zinc-900">
        @if ($cv->summary)
            <section>
                @include('cv.partials.section-heading', ['title' => 'Summary'])
                <p class="mt-4 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">{{ $cv->summary }}</p>
            </section>
        @endif

        @if ($cv->experiences->isNotEmpty())
            <section>
                @include('cv.partials.section-heading', ['title' => 'Experience'])
                <ul class="mt-4 space-y-6 border-l-2 border-emerald-200 pl-4">
                    @foreach ($cv->experiences as $job)
                        <li>
                            <p class="text-[15px] font-semibold text-zinc-900">{{ $job->title }} <span
                                    class="font-normal text-zinc-500">· {{ $job->period }}</span></p>
                            <p class="text-sm font-medium text-emerald-800">{{ $job->company }}</p>
                            @if ($job->description)
                                <p class="mt-2 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">{{ $job->description }}</p>
                            @endif
                            @include('cv.partials.link-list', ['links' => $job->linkList()])
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($cv->educationRows->isNotEmpty())
            <section>
                @include('cv.partials.section-heading', ['title' => 'Education'])
                <ul class="mt-4 space-y-4">
                    @foreach ($cv->educationRows as $edu)
                        <li>
                            <p class="text-[15px] font-semibold text-zinc-900">{{ $edu->degree }} <span class="text-zinc-500">·
                                    {{ $edu->year }}</span></p>
                            <p class="text-sm text-zinc-600">{{ $edu->school }}</p>
                            @if ($edu->description)
                                <p class="mt-2 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">{{ $edu->description }}</p>
                            @endif
                            @include('cv.partials.link-list', ['links' => $edu->linkList()])
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($cv->projects->isNotEmpty())
            <section>
                @include('cv.partials.section-heading', ['title' => 'Projects'])
                <ul class="mt-4 space-y-4">
                    @foreach ($cv->projects as $project)
                        <li>
                            <p class="text-[15px] font-semibold text-zinc-900">{{ $project->title }}</p>
                            @if ($project->url)
                                <p class="mt-1">
                                    <a href="{{ $project->url }}" class="text-[15px] font-medium text-emerald-800 underline decoration-emerald-700/30 underline-offset-2"
                                        target="_blank" rel="noopener noreferrer">Visit project</a>
                                </p>
                            @endif
                            @if ($project->description)
                                <p class="mt-2 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">{{ $project->description }}</p>
                            @endif
                            @include('cv.partials.link-list', ['links' => $project->linkList()])
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($cv->skillList())
            <section>
                @include('cv.partials.section-heading', ['title' => 'Skills'])
                <ul class="mt-4 list-inside list-disc space-y-1 text-[15px] leading-relaxed text-zinc-800">
                    @foreach ($cv->skillList() as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($cv->otherSections->isNotEmpty())
            <section>
                @include('cv.partials.section-heading', ['title' => 'Other'])
                <div class="mt-4 space-y-6">
                    @foreach ($cv->otherSections as $other)
                        <div>
                            @if ($other->title)
                                <p class="text-[15px] font-semibold text-zinc-900">{{ $other->title }}</p>
                            @endif
                            @if ($other->body)
                                <p class="mt-2 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">{{ $other->body }}</p>
                            @endif
                            @include('cv.partials.link-list', ['links' => $other->linkList()])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</article>
