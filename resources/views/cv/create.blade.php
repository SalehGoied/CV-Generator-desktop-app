@extends('layouts.app')

@section('title', 'New CV')

@section('content')
    <form id="cv-form" action="{{ route('cvs.store') }}" method="post" class="space-y-6">
        @csrf

        <div
            class="sticky top-0 z-20 -mx-4 mb-2 flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 bg-zinc-950/95 px-4 py-3 backdrop-blur supports-[backdrop-filter]:bg-zinc-950/85">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-white sm:text-2xl">New CV</h1>
                <p class="mt-0.5 text-sm text-zinc-400">Fill in your details. You can export to PDF anytime.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-500">Save CV</button>
                <a href="{{ route('cvs.index') }}"
                    class="rounded-lg border border-zinc-700 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Cancel</a>
            </div>
        </div>

        @include('cv._form')

        <div class="flex flex-wrap gap-3">
            <button type="submit"
                class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-emerald-500">Save CV</button>
            <a href="{{ route('cvs.index') }}"
                class="rounded-lg border border-zinc-700 px-5 py-2.5 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Cancel</a>
        </div>
    </form>
    @include('cv._form_scripts')
@endsection
