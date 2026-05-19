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
        <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-indigo-500/10 blur-3xl"></div>
    </div>

    {{-- APP --}}
    <div
        x-data="textWash()"
        class="relative z-10 flex h-screen flex-col overflow-hidden">

        {{-- HEADER --}}
        <header class="border-b border-white/10 bg-zinc-950/80 backdrop-blur-xl">

            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">

                <div>
                    <h1 class="text-xl font-black tracking-tight">
                        TextWash
                    </h1>

                    <p class="mt-0.5 text-xs text-zinc-500">
                        Unicode sanitization workspace
                    </p>
                </div>

                <div class="hidden items-center gap-2 md:flex">

                    <div class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-[11px] font-medium text-emerald-300">
                        Secure Processing
                    </div>

                    <div class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-1 text-[11px] font-medium text-cyan-300">
                        Unicode Sanitization
                    </div>

                </div>

            </div>

        </header>

        {{-- TOOLBAR --}}
        <section class="border-b border-white/10 bg-zinc-950/70 backdrop-blur-xl">

            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3">

                {{-- LEFT --}}
                <div class="flex flex-wrap items-center gap-2">

                    <button
                        type="button"
                        @click="loadExample()"
                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium transition hover:bg-white/10">
                        Try Example
                    </button>

                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm">

                        <input
                            type="checkbox"
                            x-model="showInvisible"
                            class="h-4 w-4 rounded border-zinc-700 bg-zinc-900 text-cyan-500 focus:ring-cyan-500">

                        <span>
                            Show Invisible
                        </span>

                    </label>

                </div>

                {{-- RIGHT --}}
                <div class="flex items-center gap-2">

                    <button
                        type="button"
                        @click="showDiagnostics = !showDiagnostics"
                        class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium transition hover:bg-white/10">
                        <span x-show="!showDiagnostics">
                            Diagnostics
                        </span>

                        <span x-show="showDiagnostics">
                            Hide
                        </span>
                    </button>

                    <button
                        type="submit"
                        form="clean-form"
                        class="rounded-xl bg-cyan-500 px-5 py-2.5 text-sm font-bold text-black transition hover:bg-cyan-400">
                        Clean Text
                    </button>

                </div>

            </div>

        </section>

        {{-- WORKSPACE --}}
        <main class="min-h-0 flex-1 overflow-hidden">

            <form
                id="clean-form"
                action="{{ route('text.clean') }}"
                method="POST"
                class="flex h-full flex-col overflow-hidden">
                @csrf

                {{-- WORKSPACE --}}
                <div class="min-h-0 flex-1 overflow-hidden p-4">

                    <div class="mx-auto flex h-full max-w-7xl flex-col overflow-hidden rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">

                        {{-- TABS --}}
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">

                            {{-- LEFT --}}
                            <div class="flex items-center gap-2">

                                <button
                                    type="button"
                                    @click="activeTab = 'input'"
                                    :class="
                                        activeTab === 'input'
                                            ? 'bg-cyan-500 text-black'
                                            : 'bg-white/5 text-zinc-400 hover:bg-white/10'
                                    "
                                    class="rounded-xl px-4 py-2 text-sm font-semibold transition">
                                    Input Text
                                </button>

                                <button
                                    type="button"
                                    @click="activeTab = 'output'"
                                    :class="
                                        activeTab === 'output'
                                            ? 'bg-emerald-500 text-black'
                                            : 'bg-white/5 text-zinc-400 hover:bg-white/10'
                                    "
                                    class="rounded-xl px-4 py-2 text-sm font-semibold transition">
                                    Cleaned Output
                                </button>

                            </div>

                            {{-- RIGHT --}}
                            <div class="hidden items-center gap-2 md:flex">

                                <template x-if="activeTab === 'input'">

                                    <div class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-[11px] font-medium text-cyan-300">
                                        Source
                                    </div>

                                </template>

                                <template x-if="activeTab === 'output'">

                                    <div class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-[11px] font-medium text-emerald-300">
                                        Clean Output
                                    </div>

                                </template>

                            </div>

                        </div>

                        {{-- STATS --}}
                        <div class="grid grid-cols-2 gap-2 border-b border-white/10 p-3 md:grid-cols-4">

                            <template x-if="activeTab === 'input'">

                                <div class="contents">

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Characters
                                        </div>

                                        <div
                                            class="mt-1 text-lg font-bold"
                                            x-text="stats.characters"></div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Words
                                        </div>

                                        <div
                                            class="mt-1 text-lg font-bold"
                                            x-text="stats.words"></div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Lines
                                        </div>

                                        <div
                                            class="mt-1 text-lg font-bold"
                                            x-text="stats.lines"></div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Size
                                        </div>

                                        <div
                                            class="mt-1 text-lg font-bold"
                                            x-text="stats.kb"></div>
                                    </div>

                                </div>

                            </template>

                            <template x-if="activeTab === 'output'">

                                <div class="contents">

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Removed
                                        </div>

                                        <div class="mt-1 text-lg font-bold text-emerald-300">
                                            {{ session('clean_result.removed_count', 0) }}
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Status
                                        </div>

                                        <div class="mt-1 text-sm font-semibold text-cyan-300">
                                            @if(session('clean_result'))
                                            Cleaned
                                            @else
                                            Waiting
                                            @endif
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Score
                                        </div>

                                        <div class="mt-1 text-sm font-semibold text-emerald-300">
                                            @if(session('clean_result'))
                                            100%
                                            @else
                                            --
                                            @endif
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-white/10 bg-black/20 p-3">
                                        <div class="text-[10px] uppercase tracking-wide text-zinc-500">
                                            Pipeline
                                        </div>

                                        <div class="mt-1 text-sm font-semibold text-indigo-300">
                                            Active
                                        </div>
                                    </div>

                                </div>

                            </template>

                        </div>

                        {{-- EDITOR --}}
                        <div class="min-h-0 flex-1 overflow-hidden p-3">

                            {{-- INPUT TAB --}}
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
                                    class="h-full w-full resize-none overflow-y-auto rounded-2xl border border-white/10 bg-zinc-950/80 p-4 font-mono text-sm leading-6 text-zinc-100 outline-none transition focus:border-cyan-500/50 focus:ring-2 focus:ring-cyan-500/20"
                                    placeholder="Paste your text here...">{{ old('text', session('original_text')) }}</textarea>

                            </div>

                            {{-- OUTPUT TAB --}}
                            <div
                                x-show="activeTab === 'output'"
                                x-transition
                                class="relative h-full">

                                <textarea
                                    readonly
                                    x-ref="output"
                                    spellcheck="false"
                                    class="h-full w-full resize-none overflow-y-auto rounded-2xl border border-white/10 bg-zinc-950/80 p-4 pr-20 font-mono text-sm leading-6 text-zinc-100 outline-none">{{ session('clean_result.clean_text') }}</textarea>

                                <button
                                    type="button"
                                    @click="copyOutput()"
                                    class="absolute right-4 top-4 rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-xs font-medium transition hover:bg-white/20">
                                    Copy
                                </button>

                            </div>

                        </div>

                        {{-- VALIDATION --}}
                        @error('text')

                        <div class="border-t border-white/10 p-3">

                            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                                {{ $message }}
                            </div>

                        </div>

                        @enderror

                    </div>

                </div>

                {{-- DIAGNOSTICS --}}
                <section
                    x-show="showDiagnostics"
                    x-transition
                    class="border-t border-white/10 bg-zinc-950/90 backdrop-blur-xl">

                    <div class="mx-auto max-w-7xl p-4">

                        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">

                            {{-- PIPELINE --}}
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <h3 class="text-sm font-semibold">
                                    Cleaning Pipeline
                                </h3>

                                <div class="mt-3 flex flex-wrap gap-2 text-xs text-zinc-400">

                                    <div class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                        UTF-8 BOM Removal
                                    </div>

                                    <div class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                        Invisible Unicode Scan
                                    </div>

                                    <div class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                        Control Character Removal
                                    </div>

                                    <div class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                        Space Normalization
                                    </div>

                                </div>

                            </div>

                            {{-- REPORT --}}
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <h3 class="text-sm font-semibold">
                                    Cleaning Report
                                </h3>

                                <div class="mt-3 space-y-2">

                                    <div class="flex items-center justify-between rounded-xl border border-white/10 bg-black/20 p-3">

                                        <div class="text-xs text-zinc-400">
                                            Removed Characters
                                        </div>

                                        <div class="text-lg font-black text-emerald-300">
                                            {{ session('clean_result.removed_count', 0) }}
                                        </div>

                                    </div>

                                    <div class="flex items-center justify-between rounded-xl border border-white/10 bg-black/20 p-3">

                                        <div class="text-xs text-zinc-400">
                                            Unicode Sanitization
                                        </div>

                                        <div class="text-xs font-semibold text-cyan-300">
                                            Completed
                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- PRIVACY --}}
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">

                                <h3 class="text-sm font-semibold">
                                    Privacy & Security
                                </h3>

                                <div class="mt-3 space-y-3 text-xs text-zinc-400">

                                    <div class="flex items-start gap-2">

                                        <div class="mt-1 h-2 w-2 rounded-full bg-emerald-400"></div>

                                        <div>
                                            Your text is processed securely.
                                        </div>

                                    </div>

                                    <div class="flex items-start gap-2">

                                        <div class="mt-1 h-2 w-2 rounded-full bg-cyan-400"></div>

                                        <div>
                                            Submitted content is not permanently stored.
                                        </div>

                                    </div>

                                    <div class="flex items-start gap-2">

                                        <div class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></div>

                                        <div>
                                            Hidden Unicode and suspicious formatting are sanitized safely.
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>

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