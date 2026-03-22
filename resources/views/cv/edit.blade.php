@extends('layouts.app')

@section('title', 'Edit: '.$cv->title)

@section('content')
    <form id="cv-form" action="{{ route('cvs.update', $cv) }}" method="post" class="space-y-6">
        @csrf
        @method('PUT')

        <div
            class="sticky top-0 z-20 -mx-4 mb-2 flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 bg-zinc-950/95 px-4 py-3 backdrop-blur supports-[backdrop-filter]:bg-zinc-950/85">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">Edit CV</h1>
                <p class="mt-0.5 text-sm text-zinc-400">{{ $cv->title }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-500">Save changes</button>
                <a href="{{ route('cvs.show', $cv) }}"
                    class="rounded-lg border border-zinc-700 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Preview</a>
                <a href="{{ route('cvs.pdf', $cv) }}"
                    class="rounded-lg border border-emerald-800 bg-emerald-950/40 px-4 py-2 text-sm font-medium text-emerald-200 hover:bg-emerald-900/50">PDF</a>
                <a href="{{ route('cvs.index') }}"
                    class="rounded-lg border border-zinc-700 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Back</a>
            </div>
        </div>

        @include('cv._form')

        <div class="flex flex-wrap gap-3">
            <button type="submit"
                class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-500">Save changes</button>
            <a href="{{ route('cvs.show', $cv) }}"
                class="rounded-lg border border-zinc-700 px-5 py-2.5 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Preview</a>
            <a href="{{ route('cvs.pdf', $cv) }}"
                class="rounded-lg border border-emerald-800 bg-emerald-950/40 px-5 py-2.5 text-sm font-medium text-emerald-200 hover:bg-emerald-900/50">Download PDF</a>
            <a href="{{ route('cvs.index') }}"
                class="rounded-lg border border-zinc-700 px-5 py-2.5 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Back</a>
        </div>
    </form>
    @include('cv._form_scripts')
@endsection
