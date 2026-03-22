{{-- Classic: document-style preview (aligned with PDF typography) --}}
<article
    class="cv-preview-doc mt-8 mx-auto max-w-[680px] overflow-hidden rounded-sm border border-zinc-300/90 bg-white text-zinc-900 shadow-sm ring-1 ring-zinc-200/90">
    <div class="border-b border-zinc-200 bg-white px-8 py-9">
        <h2 class="text-2xl font-bold tracking-tight text-zinc-900">{{ $cv->full_name }}</h2>
        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-[15px] leading-snug text-zinc-600">
            @if ($cv->email)
                <span>{{ $cv->email }}</span>
            @endif
            @if ($cv->phone)
                <span>{{ $cv->phone }}</span>
            @endif
            @if ($cv->address)
                <span class="whitespace-pre-line">{{ $cv->address }}</span>
            @endif
        </div>
        <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-[15px]">
            @if ($cv->linkedin)
                <a href="{{ $cv->linkedin }}" class="font-medium text-emerald-800 underline decoration-emerald-700/30 underline-offset-2 hover:text-emerald-900"
                    target="_blank" rel="noopener noreferrer">LinkedIn</a>
            @endif
            @if ($cv->github)
                <a href="{{ $cv->github }}" class="font-medium text-emerald-800 underline decoration-emerald-700/30 underline-offset-2 hover:text-emerald-900"
                    target="_blank" rel="noopener noreferrer">GitHub</a>
            @endif
            @if ($cv->website)
                <a href="{{ $cv->website }}" class="font-medium text-emerald-800 underline decoration-emerald-700/30 underline-offset-2 hover:text-emerald-900"
                    target="_blank" rel="noopener noreferrer">Website</a>
            @endif
        </div>
    </div>
    <div class="space-y-8 px-8 py-9">
        @if ($cv->summary)
            <section>
                @include('cv.partials.section-heading', ['title' => 'Summary'])
                <p class="mt-4 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">{{ $cv->summary }}</p>
            </section>
        @endif

        @if ($cv->experiences->isNotEmpty())
            <section>
                @include('cv.partials.section-heading', ['title' => 'Experience'])
                <ul class="mt-4 space-y-6">
                    @foreach ($cv->experiences as $job)
                        <li>
                            <div class="flex flex-col justify-between gap-1 sm:flex-row sm:items-baseline">
                                <p class="text-[15px] font-semibold text-zinc-900">{{ $job->title }}</p>
                                <p class="text-sm text-zinc-500">{{ $job->period }}</p>
                            </div>
                            <p class="text-sm font-medium text-emerald-800">{{ $job->company }}</p>
                            @if ($job->description)
                                <p class="mt-2 whitespace-pre-line text-[15px] leading-relaxed text-zinc-800">
                                    {{ $job->description }}</p>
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
                            <div class="flex flex-col gap-1 sm:flex-row sm:justify-between">
                                <div>
                                    <p class="text-[15px] font-semibold text-zinc-900">{{ $edu->degree }}</p>
                                    <p class="text-sm text-zinc-600">{{ $edu->school }}</p>
                                </div>
                                <p class="text-sm text-zinc-500">{{ $edu->year }}</p>
                            </div>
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
                <ul class="mt-4 space-y-5">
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
