@php
    $row = $row ?? [];
    $links = $row['links'] ?? [];
    if (! is_array($links)) {
        $links = [];
    }
@endphp
<div class="rounded-lg border border-zinc-800 bg-zinc-900/40 p-4" data-education-row>
    <div class="flex items-start justify-between gap-2">
        <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">Education</p>
        <button type="button" data-remove-edu
            class="rounded border border-red-900/60 px-2 py-0.5 text-xs text-red-300 hover:bg-red-950/40">Remove</button>
    </div>
    <div class="mt-3 grid gap-3 sm:grid-cols-3">
        <div>
            <label class="block text-xs text-zinc-400">Degree</label>
            <input type="text" data-edu-field="degree" name="education[{{ $i }}][degree]"
                value="{{ $row['degree'] ?? '' }}"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs text-zinc-400">School</label>
            <input type="text" data-edu-field="school" name="education[{{ $i }}][school]"
                value="{{ $row['school'] ?? '' }}"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white">
        </div>
        <div>
            <label class="block text-xs text-zinc-400">Year</label>
            <input type="text" data-edu-field="year" name="education[{{ $i }}][year]"
                value="{{ $row['year'] ?? '' }}"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white">
        </div>
        <div class="sm:col-span-3">
            <label class="block text-xs text-zinc-400">Description</label>
            <textarea data-edu-field="description" name="education[{{ $i }}][description]" rows="3"
                class="mt-1 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1.5 text-sm text-white"
                placeholder="Coursework, honors, link notes…">{{ $row['description'] ?? '' }}</textarea>
        </div>
    </div>
    <div class="mt-3">
        <p class="text-xs font-medium text-zinc-500">Related links</p>
        <div data-edu-links class="space-y-1">
            @forelse ($links as $li => $link)
                @include('cv._form_link_pair', ['prefix' => 'education', 'pi' => $i, 'li' => $li, 'link' => $link])
            @empty
            @endforelse
        </div>
        <button type="button" data-add-edu-link
            class="mt-2 rounded border border-zinc-600 px-2 py-1 text-xs text-zinc-300 hover:bg-zinc-800">+ Add link</button>
    </div>
</div>
