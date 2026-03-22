@extends('layouts.app')

@section('title', $cv->title)

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-white">{{ $cv->title }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Preview · {{ \App\Support\CvTemplate::labelFor($cv->template) }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('cvs.edit', $cv) }}"
                class="rounded-lg border border-zinc-700 px-3 py-2 text-sm text-zinc-200 hover:bg-zinc-800">Edit</a>
            <a href="{{ route('cvs.pdf', $cv) }}"
                class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-medium text-white hover:bg-emerald-500">Download PDF</a>
            <a href="{{ route('cvs.index') }}"
                class="rounded-lg border border-zinc-700 px-3 py-2 text-sm text-zinc-200 hover:bg-zinc-800">All CVs</a>
        </div>
    </div>

    @include('cv.templates.'.$templateView, ['cv' => $cv])
@endsection
