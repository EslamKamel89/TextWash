<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>TextWash</title>

    @vite([
    'resources/css/app.css',
    'resources/js/app.js',
    ])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="overflow-hidden bg-zinc-950 text-zinc-100">

    {{-- BACKGROUND --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-cyan-500/5 blur-3xl"></div>

        <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-indigo-500/5 blur-3xl"></div>
    </div>

    {{-- APP --}}
    <div
        x-data="textWash()"
        class="relative z-10 flex h-screen flex-col overflow-hidden">

        {{-- HEADER --}}
        <header class="shrink-0 border-b border-white/10 bg-zinc-950/90 backdrop-blur-xl">

            <div class="mx-auto flex max-w-7xl items-center justify-between px-3 py-2">

                {{-- LEFT --}}
                <div>
                    <h1 class="text-lg font-black tracking-tight">
                        TextWash
                    </h1>

                    <p class="text-[10px] text-zinc-500">
                        Unicode sanitization workspace
                    </p>
                </div>

                {{-- RIGHT --}}
                <div class="hidden items-center gap-1.5 md:flex">

                    <div class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2 py-0.5 text-[10px] font-medium text-emerald-300">
                        Secure
                    </div>

                    <div class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-2 py-0.5 text-[10px] font-medium text-cyan-300">
                        Unicode
                    </div>

                </div>

            </div>

        </header>

        {{-- TOOLBAR --}}
        <section class="shrink-0 border-b border-white/10 bg-zinc-950/80 backdrop-blur-xl">

            <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-3 py-2">

                {{-- LEFT --}}
                <div class="flex items-center gap-2">

                    <button
                        type="button"
                        @click="loadExample()"
                        class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium transition hover:bg-white/10">
                        Example
                    </button>

                    {{-- <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs">

                        <input
                            type="checkbox"
                            x-model="showInvisible"
                            class="h-3.5 w-3.5 rounded border-zinc-700 bg-zinc-900 text-cyan-500 focus:ring-cyan-500">

                        <span>
                            Invisible
                        </span>

                    </label> -}}

                </div>

                {{-- RIGHT --}}
                <div class="flex items-center gap-2">

                    @if(session('clean_result'))

                    <button
                        type="button"
                        @click="showDiagnostics = !showDiagnostics"
                        class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium transition hover:bg-white/10">
                        <span x-show="!showDiagnostics">
                            Diagnostics
                        </span>

                        <span x-show="showDiagnostics">
                            Hide
                        </span>
                    </button>

                    @endif

                    <button
                        type="submit"
                        form="clean-form"
                        class="rounded-lg bg-cyan-500 px-4 py-1.5 text-xs font-bold text-black transition hover:bg-cyan-400">
                        Clean
                    </button>

                </div>

            </div>

        </section>

        {{-- MAIN --}}
        <main class="min-h-0 flex-1 overflow-hidden">

            <form
                id="clean-form"
                action="{{ route('text.clean') }}"
                method="POST"
                class="flex h-full flex-col overflow-hidden">
                @csrf

                {{-- SCROLLABLE WORKSPACE --}}
                <div class="min-h-0 flex-1 overflow-y-auto p-3">

                    <div class="mx-auto flex min-h-full max-w-7xl flex-col overflow-hidden rounded-2xl border border-white/10 bg-white/5 backdrop-blur-xl">

                        {{-- TABS --}}
                        <div class="flex shrink-0 items-center justify-between border-b border-white/10 px-3 py-2">

                            {{-- LEFT --}}
                            <div class="flex items-center gap-1.5">

                                <button
                                    type="button"
                                    @click="activeTab = 'input'"
                                    :class="
                                        activeTab === 'input'
                                            ? 'bg-cyan-500 text-black'
                                            : 'bg-white/5 text-zinc-400 hover:bg-white/10'
                                    "
                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                                    Input
                                </button>

                                <button
                                    type="button"
                                    @click="activeTab = 'output'"
                                    :class="
                                        activeTab === 'output'
                                            ? 'bg-emerald-500 text-black'
                                            : 'bg-white/5 text-zinc-400 hover:bg-white/10'
                                    "
                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                                    Output
                                </button>

                            </div>

                            {{-- RIGHT --}}
                            <div class="hidden items-center gap-1.5 md:flex">

                                <template x-if="activeTab === 'input'">

                                    <div class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-2 py-0.5 text-[10px] font-medium text-cyan-300">
                                        Source
                                    </div>

                                </template>

                                <template x-if="activeTab === 'output'">

                                    <div class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2 py-0.5 text-[10px] font-medium text-emerald-300">
                                        Clean
                                    </div>

                                </template>

                            </div>

                        </div>

                        {{-- STATS --}}
                        <div class="grid shrink-0 grid-cols-2 gap-2 border-b border-white/10 p-2 md:grid-cols-4">

                            {{-- INPUT STATS --}}
                            <template x-if="activeTab === 'input'">

                                <div class="contents">

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Characters
                                        </div>

                                        <div
                                            class="mt-1 text-sm font-bold"
                                            x-text="stats.characters"></div>
                                    </div>

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Words
                                        </div>

                                        <div
                                            class="mt-1 text-sm font-bold"
                                            x-text="stats.words"></div>
                                    </div>

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Lines
                                        </div>

                                        <div
                                            class="mt-1 text-sm font-bold"
                                            x-text="stats.lines"></div>
                                    </div>

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Size
                                        </div>

                                        <div
                                            class="mt-1 text-sm font-bold"
                                            x-text="stats.kb"></div>
                                    </div>

                                </div>

                            </template>

                            {{-- OUTPUT STATS --}}
                            <template x-if="activeTab === 'output'">

                                <div class="contents">

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Removed
                                        </div>

                                        <div class="mt-1 text-sm font-bold text-emerald-300">
                                            {{ session('clean_result.removed_count', 0) }}
                                        </div>
                                    </div>

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Status
                                        </div>

                                        <div class="mt-1 text-xs font-semibold text-cyan-300">
                                            @if(session('clean_result'))
                                            Cleaned
                                            @else
                                            Waiting
                                            @endif
                                        </div>
                                    </div>

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Score
                                        </div>

                                        <div class="mt-1 text-xs font-semibold text-emerald-300">
                                            @if(session('clean_result'))
                                            100%
                                            @else
                                            --
                                            @endif
                                        </div>
                                    </div>

                                    <div class="rounded-lg border border-white/10 bg-black/20 p-2">
                                        <div class="text-[9px] uppercase tracking-wide text-zinc-500">
                                            Pipeline
                                        </div>

                                        <div class="mt-1 text-xs font-semibold text-indigo-300">
                                            Active
                                        </div>
                                    </div>

                                </div>

                            </template>

                        </div>

                        {{-- EDITOR --}}
                        <div class="min-h-0 flex-1 overflow-hidden p-2">

                            {{-- INPUT --}}
                            <div
                                x-show="activeTab === 'input'"
                                x-transition
                                class="h-full">

                                <textarea
                                    id="text"
                                    name="text"
                                    x-model="inputText"
                                    @input="updateStats()"
                                    spellcheck="false"
                                    class="h-full min-h-[300px] w-full resize-none overflow-y-auto rounded-xl border border-white/10 bg-zinc-950/80 p-3 font-mono text-xs leading-5 text-zinc-100 outline-none transition focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/20"
                                    placeholder="Paste your text here...">{{ old('text', session('original_text')) }}</textarea>

                            </div>

                            {{-- OUTPUT --}}
                            <div
                                x-show="activeTab === 'output'"
                                x-transition
                                class="relative h-full">

                                <textarea
                                    readonly
                                    x-ref="output"
                                    spellcheck="false"
                                    class="h-full min-h-[300px] w-full resize-none overflow-y-auto rounded-xl border border-white/10 bg-zinc-950/80 p-3 pr-16 font-mono text-xs leading-5 text-zinc-100 outline-none">{{ session('clean_result.clean_text') }}</textarea>

                                <button
                                    type="button"
                                    @click="copyOutput()"
                                    class="absolute right-3 top-3 rounded-lg border border-white/10 bg-white/10 px-2.5 py-1.5 text-[10px] font-medium transition hover:bg-white/20">
                                    Copy
                                </button>

                            </div>

                        </div>

                        {{-- VALIDATION --}}
                        @error('text')

                        <div class="shrink-0 border-t border-white/10 p-2">

                            <div class="rounded-lg border border-red-500/30 bg-red-500/10 px-3 py-2 text-xs text-red-300">
                                {{ $message }}
                            </div>

                        </div>

                        @enderror

                    </div>

                </div>

                {{-- STICKY FOOTER DIAGNOSTICS --}}
                <footer
                    x-show="showDiagnostics"
                    x-transition
                    class="shrink-0 border-t border-white/10 bg-zinc-950/95 backdrop-blur-xl">

                    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-2 px-3 py-2 text-[10px]">

                        <div class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-300">
                            Removed:
                            <span class="font-semibold text-emerald-300">
                                {{ session('clean_result.removed_count', 0) }}
                            </span>
                        </div>

                        <div class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-300">
                            Pipeline:
                            <span class="font-semibold text-cyan-300">
                                Active
                            </span>
                        </div>

                        <div class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-300">
                            Unicode:
                            <span class="font-semibold text-emerald-300">
                                Sanitized
                            </span>
                        </div>

                        <div class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-300">
                            Storage:
                            <span class="font-semibold text-indigo-300">
                                Temporary
                            </span>
                        </div>

                        <div class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-zinc-300">
                            Shortcut:
                            <span class="font-semibold text-cyan-300">
                                Ctrl + Enter
                            </span>
                        </div>

                    </div>

                </footer>

            </form>

        </main>

    </div>

    <script>
        function textWash() {
            return {
                inputText: @js(old('text', session('original_text', ''))),

                showInvisible: false,

                showDiagnostics: false,

                activeTab: @js(session('clean_result') ? 'output' : 'input'),

                stats: {
                    characters: 0,
                    words: 0,
                    lines: 0,
                    kb: '0 KB',
                },

                init() {
                    this.updateStats();

                    window.addEventListener('keydown', (event) => {
                        if (event.ctrlKey && event.key === 'Enter') {
                            event.preventDefault();

                            document.getElementById('clean-form').submit();
                        }
                    });
                },

                updateStats() {
                    const text = this.inputText || '';

                    this.stats.characters = text.length;

                    this.stats.words = text.trim() ?
                        text.trim().split(/\s+/).length :
                        0;

                    this.stats.lines = text ?
                        text.split('\n').length :
                        0;

                    this.stats.kb = (
                        new Blob([text]).size / 1024
                    ).toFixed(2) + ' KB';
                },

                copyOutput() {
                    navigator.clipboard.writeText(
                        this.$refs.output.value
                    );
                },

                loadExample() {
                    this.inputText =
                        "Hello\u200B World\u2060!\n\nThis sentence contains hidden Unicode characters.\x07";

                    this.updateStats();

                    this.activeTab = 'input';
                },
            };
        }
    </script>

</body>

</html>