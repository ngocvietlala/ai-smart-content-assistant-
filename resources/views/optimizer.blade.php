@extends('layouts.app')

@section('title', 'AI Text Optimizer')

@section('content')
    <main class="max-w-5xl mx-auto" x-data="optimizer('{{ route('optimize') }}')">
        <div class="text-center mb-8">
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
                AI Text Optimizer
            </h1>
            <p class="mt-2 text-slate-500">
                Paste your text below to fix spelling &amp; grammar and get a professional rewrite.
            </p>
        </div>

        <section class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-200 p-6">
            <label for="rawText" class="block text-sm font-medium text-slate-700 mb-2">
                Your text
            </label>
            <textarea
                id="rawText"
                x-model="text"
                rows="7"
                maxlength="8000"
                placeholder="Paste or type the text you want to optimize…"
                class="w-full rounded-xl border border-slate-300 p-4 text-slate-800 placeholder-slate-400 shadow-inner focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none resize-y"
            ></textarea>

            <div class="mt-4 flex items-center justify-between gap-4">
                <span class="text-xs text-slate-400" x-text="`${text.length} / 8000`"></span>

                <x-button variant="primary" @click="process()" ::disabled="loading || !text.trim()">
                    <x-spinner size="sm" x-show="loading" style="display: none;" />
                    <span x-text="loading ? 'Processing…' : 'Process Content'"></span>
                </x-button>
            </div>
        </section>

        <div
            x-show="error"
            x-cloak
            class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
            role="alert"
        >
            <span x-text="error"></span>
        </div>

        <section x-show="loading" x-cloak class="mt-8" style="display: none;">
            <div class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-200 p-10 flex flex-col items-center justify-center gap-3 text-slate-500">
                <x-spinner size="lg" class="text-indigo-600" />
                <p class="text-sm font-medium">Optimizing your text…</p>
                <p class="text-xs text-slate-400">This usually takes a few seconds.</p>
            </div>
        </section>

        <section x-show="result" x-cloak class="mt-8 grid gap-6 md:grid-cols-2" style="display: none;">
            <x-result-card
                title="Corrected Spelling & Grammar"
                dot="bg-emerald-500"
                value="result?.corrected"
                copy="result.corrected"
            />

            <x-result-card
                title="Professional Tone"
                dot="bg-indigo-500"
                value="result?.professional"
                copy="result.professional"
            />
        </section>
    </main>
@endsection
