@php
    $selectedTemplate = old('template', $cv ? \App\Support\CvTemplate::normalizeKey($cv->template) : \App\Support\CvTemplate::defaultKey());

    $mapExp = function ($e) {
        return [
            'title' => $e->title,
            'company' => $e->company,
            'period' => $e->period,
            'description' => $e->description ?? '',
            'links' => is_array($e->links) ? $e->links : [],
        ];
    };
    $mapEdu = function ($e) {
        return [
            'degree' => $e->degree,
            'school' => $e->school,
            'year' => $e->year,
            'description' => $e->description ?? '',
            'links' => is_array($e->links) ? $e->links : [],
        ];
    };
    $mapProj = function ($p) {
        return [
            'title' => $p->title,
            'description' => $p->description ?? '',
            'url' => $p->url ?? '',
            'links' => is_array($p->links) ? $p->links : [],
        ];
    };
    $mapOth = function ($o) {
        return [
            'title' => $o->title,
            'body' => $o->body ?? '',
            'links' => is_array($o->links) ? $o->links : [],
        ];
    };

    $defaultExp = [['title' => '', 'company' => '', 'period' => '', 'description' => '', 'links' => []]];
    $defaultEdu = [['degree' => '', 'school' => '', 'year' => '', 'description' => '', 'links' => []]];
    $defaultProj = [['title' => '', 'description' => '', 'url' => '', 'links' => []]];
    $defaultOth = [['title' => '', 'body' => '', 'links' => []]];

    if ($cv) {
        $cv->load(['experiences', 'educationRows', 'projects', 'otherSections']);
        $experience = old('experience', $cv->experiences->isEmpty() ? $defaultExp : $cv->experiences->map($mapExp)->toArray());
        $education = old('education', $cv->educationRows->isEmpty() ? $defaultEdu : $cv->educationRows->map($mapEdu)->toArray());
        $projects = old('projects', $cv->projects->isEmpty() ? $defaultProj : $cv->projects->map($mapProj)->toArray());
        $others = old('others', $cv->otherSections->isEmpty() ? $defaultOth : $cv->otherSections->map($mapOth)->toArray());
        $skillsList = old('skills', $cv->skillList() ?: ['']);
    } else {
        $experience = old('experience', $defaultExp);
        $education = old('education', $defaultEdu);
        $projects = old('projects', $defaultProj);
        $others = old('others', $defaultOth);
        $skillsList = old('skills', ['']);
    }
@endphp

<div class="space-y-10">
    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="block text-sm font-medium text-zinc-300">CV title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $cv?->title) }}" required
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white placeholder-zinc-500 focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                placeholder="e.g. Software Engineer 2025">
        </div>
        <div class="sm:col-span-2">
            <label for="template" class="block text-sm font-medium text-zinc-300">Template</label>
            <select name="template" id="template" required
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">
                @foreach (config('cv.templates', []) as $id => $meta)
                    <option value="{{ $id }}" @selected($selectedTemplate === $id)>{{ $meta['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="full_name" class="block text-sm font-medium text-zinc-300">Full name</label>
            <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $cv?->full_name) }}" required
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-zinc-300">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $cv?->email) }}"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium text-zinc-300">Phone</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $cv?->phone) }}"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">
        </div>
        <div class="sm:col-span-2">
            <label for="address" class="block text-sm font-medium text-zinc-300">Address</label>
            <textarea name="address" id="address" rows="2"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                placeholder="City, Country">{{ old('address', $cv?->address) }}</textarea>
        </div>
        <div>
            <label for="linkedin" class="block text-sm font-medium text-zinc-300">LinkedIn</label>
            <input type="text" name="linkedin" id="linkedin" value="{{ old('linkedin', $cv?->linkedin) }}"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                placeholder="https://linkedin.com/in/...">
        </div>
        <div>
            <label for="github" class="block text-sm font-medium text-zinc-300">GitHub</label>
            <input type="text" name="github" id="github" value="{{ old('github', $cv?->github) }}"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                placeholder="https://github.com/...">
        </div>
        <div class="sm:col-span-2">
            <label for="website" class="block text-sm font-medium text-zinc-300">Website</label>
            <input type="text" name="website" id="website" value="{{ old('website', $cv?->website) }}"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                placeholder="https://...">
        </div>
        <div class="sm:col-span-2">
            <label for="summary" class="block text-sm font-medium text-zinc-300">Summary</label>
            <textarea name="summary" id="summary" rows="4"
                class="mt-1 w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600"
                placeholder="Short professional summary">{{ old('summary', $cv?->summary) }}</textarea>
        </div>
    </div>

    {{-- Experience --}}
    <div>
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-medium text-white">Experience</h2>
            <button type="button" id="add-experience"
                class="rounded-lg border border-zinc-600 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Add role</button>
        </div>
        <p class="mt-1 text-sm text-zinc-500">Add links (portfolio, repo, etc.) under each role.</p>
        <div id="experience-rows" class="mt-4 space-y-6">
            @foreach ($experience as $ei => $row)
                @include('cv._form_experience_row', ['row' => $row, 'i' => $ei])
            @endforeach
        </div>
    </div>

    {{-- Education --}}
    <div>
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-medium text-white">Education</h2>
            <button type="button" id="add-education"
                class="rounded-lg border border-zinc-600 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Add
                entry</button>
        </div>
        <div id="education-rows" class="mt-4 space-y-6">
            @foreach ($education as $ei => $row)
                @include('cv._form_education_row', ['row' => $row, 'i' => $ei])
            @endforeach
        </div>
    </div>

    {{-- Projects --}}
    <div>
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-medium text-white">Projects</h2>
            <button type="button" id="add-project"
                class="rounded-lg border border-zinc-600 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Add
                project</button>
        </div>
        <div id="project-rows" class="mt-4 space-y-6">
            @foreach ($projects as $pi => $row)
                @include('cv._form_project_row', ['row' => $row, 'i' => $pi])
            @endforeach
        </div>
    </div>

    {{-- Other sections --}}
    <div>
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-lg font-medium text-white">Other</h2>
            <button type="button" id="add-other"
                class="rounded-lg border border-zinc-600 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Add
                section</button>
        </div>
        <div id="other-rows" class="mt-4 space-y-6">
            @foreach ($others as $oi => $row)
                @include('cv._form_other_row', ['row' => $row, 'i' => $oi])
            @endforeach
        </div>
    </div>

    {{-- Skills list --}}
    <div>
        <div class="flex items-center justify-between gap-2">
            <label class="text-sm font-medium text-zinc-300">Skills</label>
            <button type="button" id="add-skill"
                class="rounded-lg border border-zinc-600 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Add skill</button>
        </div>
        <p class="mt-1 text-sm text-zinc-500">One skill per row.</p>
        <div id="skill-rows" class="mt-3 space-y-2">
            @foreach ($skillsList as $sk)
                <div class="flex gap-2" data-skill-row>
                    <input type="text" name="skills[]" value="{{ $sk }}"
                        class="flex-1 rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-white focus:border-emerald-600 focus:outline-none focus:ring-1 focus:ring-emerald-600">
                    <button type="button" data-remove-skill
                        class="rounded-lg border border-zinc-600 px-2 text-zinc-400 hover:bg-zinc-800">✕</button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<template id="tpl-experience">
    @include('cv._form_experience_row', ['row' => ['title' => '', 'company' => '', 'period' => '', 'description' => '', 'links' => []], 'i' => '__I__'])
</template>
<template id="tpl-education">
    @include('cv._form_education_row', ['row' => ['degree' => '', 'school' => '', 'year' => '', 'description' => '', 'links' => []], 'i' => '__I__'])
</template>
<template id="tpl-project">
    @include('cv._form_project_row', ['row' => ['title' => '', 'description' => '', 'url' => '', 'links' => []], 'i' => '__I__'])
</template>
<template id="tpl-other">
    @include('cv._form_other_row', ['row' => ['title' => '', 'body' => '', 'links' => []], 'i' => '__I__'])
</template>
<template id="tpl-experience-link">
    @include('cv._form_link_pair', ['prefix' => 'experience', 'pi' => '__PI__', 'li' => '__LI__', 'link' => ['label' => '', 'url' => '']])
</template>
<template id="tpl-education-link">
    @include('cv._form_link_pair', ['prefix' => 'education', 'pi' => '__PI__', 'li' => '__LI__', 'link' => ['label' => '', 'url' => '']])
</template>
<template id="tpl-project-link">
    @include('cv._form_link_pair', ['prefix' => 'projects', 'pi' => '__PI__', 'li' => '__LI__', 'link' => ['label' => '', 'url' => '']])
</template>
<template id="tpl-other-link">
    @include('cv._form_link_pair', ['prefix' => 'others', 'pi' => '__PI__', 'li' => '__LI__', 'link' => ['label' => '', 'url' => '']])
</template>
