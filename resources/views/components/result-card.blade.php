@props([
    'title',
    'dot' => 'bg-indigo-500',
    'value',
    'copy' => null,
])

<article class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-200 p-6 flex flex-col">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
            <span class="inline-block h-2.5 w-2.5 rounded-full {{ $dot }}"></span>
            {{ $title }}
        </h2>
        @if ($copy)
            <x-button variant="link" size="none" @click="copy({{ $copy }})">Copy</x-button>
        @endif
    </div>
    <p class="whitespace-pre-wrap text-slate-700 leading-relaxed" x-text="{{ $value }}"></p>
</article>
