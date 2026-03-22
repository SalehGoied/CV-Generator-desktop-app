@php
    $link = $link ?? ['label' => '', 'url' => ''];
@endphp
<div class="mt-2 rounded border border-zinc-800/80 bg-zinc-950/50 p-2" data-link-row>
    <div class="flex flex-wrap items-end gap-2">
        <div class="min-w-[120px] flex-1">
            <label class="block text-xs text-zinc-500">Link label</label>
            <input type="text" data-link-field="label"
                name="{{ $prefix }}[{{ $pi }}][links][{{ $li }}][label]" value="{{ $link['label'] ?? '' }}"
                class="mt-0.5 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1 text-sm text-white"
                placeholder="e.g. Company site">
        </div>
        <div class="min-w-[180px] flex-[2]">
            <label class="block text-xs text-zinc-500">URL</label>
            <input type="text" data-link-field="url"
                name="{{ $prefix }}[{{ $pi }}][links][{{ $li }}][url]" value="{{ $link['url'] ?? '' }}"
                class="mt-0.5 w-full rounded border border-zinc-700 bg-zinc-950 px-2 py-1 text-sm text-white"
                placeholder="https://...">
        </div>
        <button type="button" data-remove-link
            class="mb-0.5 rounded border border-zinc-600 px-2 py-1 text-xs text-zinc-400 hover:bg-zinc-800">Remove</button>
    </div>
</div>
