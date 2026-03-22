@if (count($links) > 0)
    <div class="mt-2">
        <p class="text-[0.65rem] font-bold uppercase tracking-[0.12em] text-zinc-500">Links</p>
        <ul class="mt-1 flex flex-wrap gap-x-4 gap-y-1">
            @foreach ($links as $link)
                @if (! empty($link['url']))
                    <li>
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                            class="text-[15px] font-medium text-emerald-800 underline decoration-emerald-700/30 underline-offset-2 hover:text-emerald-900">{{ $link['label'] }}</a>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
@endif
