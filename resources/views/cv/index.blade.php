@extends('layouts.app')

@section('title', 'Your CVs')

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold tracking-tight text-white">Your CVs</h1>
        <a href="{{ route('cvs.create') }}"
            class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-500">Create CV</a>
    </div>

    @if ($cvs->isEmpty())
        <div class="mt-10 rounded-xl border border-dashed border-zinc-700 bg-zinc-900/40 p-10 text-center">
            <p class="text-zinc-400">No CVs yet. Create your first one.</p>
            <a href="{{ route('cvs.create') }}"
                class="mt-4 inline-block rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-500">New CV</a>
        </div>
    @else
        <ul class="mt-8 divide-y divide-zinc-800 rounded-xl border border-zinc-800 bg-zinc-900/30">
            @foreach ($cvs as $cv)
                <li class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-medium text-white">{{ $cv->title }}</p>
                        <p class="text-sm text-zinc-400">{{ $cv->full_name }} ·
                            {{ \App\Support\CvTemplate::labelFor($cv->template) }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('cvs.show', $cv) }}"
                            class="rounded-lg border border-zinc-700 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Preview</a>
                        <a href="{{ route('cvs.edit', $cv) }}"
                            class="rounded-lg border border-zinc-700 px-3 py-1.5 text-sm text-zinc-200 hover:bg-zinc-800">Edit</a>
                        <a href="{{ route('cvs.pdf', $cv) }}"
                            class="rounded-lg border border-emerald-800 bg-emerald-950/40 px-3 py-1.5 text-sm text-emerald-200 hover:bg-emerald-900/50">PDF</a>
                        <form action="{{ route('cvs.destroy', $cv) }}" method="post"
                            onsubmit="return confirm('Delete this CV?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="rounded-lg border border-red-900/80 px-3 py-1.5 text-sm text-red-300 hover:bg-red-950/50">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
