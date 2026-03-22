@php
    $row = $row ?? [];
    $links = $row['links'] ?? [];
    if (! is_array($links)) {
        $links = [];
    }
@endphp
<div class="rounded-lg border border-zinc-800 bg-zinc-900/40 p-4" data-experience-row>
    <div class="flex items-start justify-between gap-2">
        <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Experience</p>
        <button type="button" data-remove-exp
            class="rounded border border-red-900/60 px-2 py-0.5 text-xs text-red-300 hover:bg-red-950/40">Remove</button>
    </div>
    <div class="mt-3 grid gap-3 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="block text-xs text-zinc-400">Job title</label>
            <input type="text" data-exp-field="title" name="experience[{{ $i }}][title]"
                value="{{ $row['title'] ?? '' }}"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs text-zinc-400">Company</label>
            <input type="text" data-exp-field="company" name="experience[{{ $i }}][company]"
                value="{{ $row['company'] ?? '' }}"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs text-zinc-400">Period</label>
            <input type="text" data-exp-field="period" name="experience[{{ $i }}][period]"
                value="{{ $row['period'] ?? '' }}"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white"
                placeholder="2022 – Present">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs text-zinc-400">Description</label>
            <textarea data-exp-field="description" name="experience[{{ $i }}][description]" rows="3"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white"
                placeholder="Achievements, context…">{{ $row['description'] ?? '' }}</textarea>
        </div>
    </div>
    <div class="mt-3">
        <p class="text-xs font-medium text-zinc-500">Related links</p>
        <div data-exp-links class="space-y-1">
            @forelse ($links as $li => $link)
                @include('cv._form_link_pair', ['prefix' => 'experience', 'pi' => $i, 'li' => $li, 'link' => $link])
            @empty
            @endforelse
        </div>
        <button type="button" data-add-exp-link
            class="mt-2 rounded border border-zinc-600 px-2 py-1 text-xs text-zinc-300 hover:bg-zinc-800">+ Add link</button>
    </div>
</div>
