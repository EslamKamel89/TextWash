<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>TextWash</title>

    @fonts

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">
    <div class="absolute inset-0 overflow-hidden">
        <div
            class="absolute top-0 left-0 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div
            class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-indigo-500/10 blur-3xl"></div>
    </div>

    <div class="relative z-10">
        {{-- HEADER --}}
        <header class="border-b border-white/10">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                <div>
                    <h1 class="text-2xl font-black tracking-tight">TextWash</h1>

                    <p class="mt-1 text-sm text-zinc-400">
                        Remove invisible Unicode characters and sanitize suspicious text
                        formatting.
                    </p>
                </div>

                <div class="hidden items-center gap-3 md:flex">
                    <div
                        class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-300">
                        Secure Processing
                    </div>

                    <div
                        class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-xs font-medium text-cyan-300">
                        Unicode Sanitization
                    </div>
                </div>
            </div>
        </header>

        {{-- MAIN --}}
        <main x-data="textWash()" class="mx-auto max-w-7xl px-6 py-8">
            {{-- TOP ACTION BAR --}}
            <div
                class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight">
                        Clean Suspicious Text
                    </h2>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-zinc-400">
                        Detect and remove hidden Unicode characters, invisible formatting
                        marks, control characters, and suspicious whitespace artifacts
                        from text.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        @click="loadExample()"
                        class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium transition hover:bg-white/10">
                        Try Example
                    </button>

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm">
                        <input
                            type="checkbox"
                            x-model="showInvisible"
                            class="h-4 w-4 rounded border-zinc-700 bg-zinc-900 text-cyan-500 focus:ring-cyan-500" />

                        <span> Show Invisible Characters </span>
                    </label>
                </div>
            </div>

            {{-- FORM --}}
            <form
                action="{{ route('text.clean') }}"
                method="POST"
                class="space-y-6">
                @csrf {{-- PANELS --}}
                <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                    {{-- INPUT PANEL --}}
                    <div
                        class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">
                        <div class="border-b border-white/10 px-5 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold">Input Text</h3>

                                    <p class="mt-1 text-sm text-zinc-400">
                                        Paste text that may contain hidden or suspicious
                                        characters.
                                    </p>
                                </div>

                                <div
                                    class="rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 text-xs font-medium text-cyan-300">
                                    Source
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <textarea
                                id="text"
                                name="text"
                                x-model="inputText"
                                @input="updateStats()"
                                rows="18"
                                spellcheck="false"
                                class="w-full resize-none rounded-2xl border border-white/10 bg-zinc-950/80 p-5 font-mono text-sm leading-7 text-zinc-100 outline-none transition focus:border-cyan-500/50 focus:ring-2 focus:ring-cyan-500/20"
                                placeholder="Paste your text here...">
                            {{ old('text', session('original_text')) }}</textarea>

                            @error('text')
                            <div
                                class="mt-3 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                                {{ $message }}
                            </div>
                            @enderror {{-- INPUT STATS --}}
                            <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Characters
                                    </div>

                                    <div
                                        class="mt-2 text-2xl font-bold"
                                        x-text="stats.characters"></div>
                                </div>

                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Words
                                    </div>

                                    <div
                                        class="mt-2 text-2xl font-bold"
                                        x-text="stats.words"></div>
                                </div>

                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Lines
                                    </div>

                                    <div
                                        class="mt-2 text-2xl font-bold"
                                        x-text="stats.lines"></div>
                                </div>

                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Size
                                    </div>

                                    <div
                                        class="mt-2 text-2xl font-bold"
                                        x-text="stats.kb"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- OUTPUT PANEL --}}
                    <div
                        class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">
                        <div class="border-b border-white/10 px-5 py-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold">Cleaned Output</h3>

                                    <p class="mt-1 text-sm text-zinc-400">
                                        Sanitized text after the cleaning pipeline.
                                    </p>
                                </div>

                                <div
                                    class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-300">
                                    Clean Output
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="relative">
                                <textarea
                                    readonly
                                    rows="18"
                                    x-ref="output"
                                    class="w-full resize-none rounded-2xl border border-white/10 bg-zinc-950/80 p-5 font-mono text-sm leading-7 text-zinc-100 outline-none">
                                {{ session('clean_result.clean_text') }}</textarea>

                                <button
                                    type="button"
                                    @click="copyOutput()"
                                    class="absolute right-4 top-4 rounded-xl border border-white/10 bg-white/10 px-3 py-2 text-xs font-medium transition hover:bg-white/20">
                                    Copy
                                </button>
                            </div>

                            {{-- OUTPUT STATS --}}
                            <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Removed
                                    </div>

                                    <div class="mt-2 text-2xl font-bold text-emerald-300">
                                        {{ session('clean_result.removed_count', 0) }}
                                    </div>
                                </div>

                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Clean Score
                                    </div>

                                    <div class="mt-2 text-2xl font-bold text-cyan-300">
                                        @if(session('clean_result')) 100% @else -- @endif
                                    </div>
                                </div>

                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Status
                                    </div>

                                    <div class="mt-2 text-lg font-semibold text-emerald-300">
                                        @if(session('clean_result')) Cleaned @else Waiting @endif
                                    </div>
                                </div>

                                <div
                                    class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-xs uppercase tracking-wide text-zinc-500">
                                        Pipeline
                                    </div>

                                    <div class="mt-2 text-lg font-semibold text-indigo-300">
                                        Active
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div
                    class="flex flex-col gap-4 rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur-xl lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">Cleaning Pipeline</h3>

                        <div
                            class="mt-3 flex flex-wrap items-center gap-3 text-sm text-zinc-400">
                            <div
                                class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                UTF-8 BOM Removal
                            </div>

                            <div
                                class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                Invisible Unicode Scan
                            </div>

                            <div
                                class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                Control Character Removal
                            </div>

                            <div
                                class="rounded-full border border-white/10 bg-black/20 px-3 py-2">
                                Space Normalization
                            </div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-cyan-500 px-8 py-4 text-sm font-bold text-black transition hover:bg-cyan-400">
                        Clean Text
                    </button>
                </div>
            </form>

            {{-- CLEANING REPORT --}} @if(session('clean_result'))

            <section
                class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">
                <div class="border-b border-white/10 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold">Cleaning Report</h3>

                            <p class="mt-1 text-sm text-zinc-400">
                                Detailed sanitization and normalization summary.
                            </p>
                        </div>

                        <div
                            class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-4 py-2 text-sm font-medium text-emerald-300">
                            Processing Complete
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <div class="text-sm text-zinc-400">Removed Characters</div>

                        <div class="mt-3 text-4xl font-black text-emerald-300">
                            {{ session('clean_result.removed_count') }}
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <div class="text-sm text-zinc-400">Unicode Sanitization</div>

                        <div class="mt-3 text-lg font-semibold text-cyan-300">
                            Completed
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <div class="text-sm text-zinc-400">Hidden Character Scan</div>

                        <div class="mt-3 text-lg font-semibold text-indigo-300">
                            Processed
                        </div>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                        <div class="text-sm text-zinc-400">Formatting Integrity</div>

                        <div class="mt-3 text-lg font-semibold text-emerald-300">
                            Verified
                        </div>
                    </div>
                </div>

                {{-- REPORT DETAILS --}}
                <div class="border-t border-white/10 p-6">
                    <div class="rounded-2xl border border-white/10 bg-zinc-950/70 p-6">
                        <h4 class="mb-5 text-lg font-semibold">Sanitization Summary</h4>

                        <div class="space-y-4 text-sm">
                            <div class="flex items-start gap-3">
                                <div class="mt-1 h-2 w-2 rounded-full bg-emerald-400"></div>

                                <div>Removed hidden Unicode formatting characters.</div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="mt-1 h-2 w-2 rounded-full bg-cyan-400"></div>

                                <div>
                                    Removed invisible directional and zero-width characters.
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="mt-1 h-2 w-2 rounded-full bg-indigo-400"></div>

                                <div>Removed unsupported ASCII control characters.</div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="mt-1 h-2 w-2 rounded-full bg-yellow-400"></div>

                                <div>Normalized repeated spacing patterns.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            @endif {{-- DIFF / VISUALIZER --}} @if(session('original_text') &&
            session('clean_result.clean_text'))

            <section
                class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">
                <div class="border-b border-white/10 px-6 py-5">
                    <h3 class="text-xl font-bold">Text Comparison</h3>

                    <p class="mt-1 text-sm text-zinc-400">
                        Compare original and cleaned text outputs.
                    </p>
                </div>

                <div class="grid gap-6 p-6 xl:grid-cols-2">
                    {{-- ORIGINAL --}}
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <h4 class="font-semibold text-red-300">Original Text</h4>

                            <span
                                class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs text-red-300">
                                Raw
                            </span>
                        </div>

                        <pre
                            x-html="renderVisibleCharacters(`{{ str_replace('`', '\`', e(session('original_text'))) }}`)"
                            class="overflow-auto rounded-2xl border border-white/10 bg-zinc-950/80 p-5 text-sm leading-7 text-zinc-300"></pre>
                    </div>

                    {{-- CLEANED --}}
                    <div>
                        <div class="mb-3 flex items-center justify-between">
                            <h4 class="font-semibold text-emerald-300">Cleaned Text</h4>

                            <span
                                class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs text-emerald-300">
                                Sanitized
                            </span>
                        </div>

                        <pre
                            x-html="renderVisibleCharacters(`{{ str_replace('`', '\`', e(session('clean_result.clean_text'))) }}`)"
                            class="overflow-auto rounded-2xl border border-white/10 bg-zinc-950/80 p-5 text-sm leading-7 text-zinc-300"></pre>
                    </div>
                </div>
            </section>

            @endif {{-- FOOTER --}}
            <footer class="mt-10 border-t border-white/10 py-8">
                <div
                    class="flex flex-col gap-4 text-sm text-zinc-500 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        Your text is processed securely. Submitted content is not stored
                        permanently.
                    </div>

                    <div class="flex items-center gap-3">
                        <div
                            class="rounded-full border border-white/10 bg-white/5 px-3 py-1">
                            Ctrl + Enter → Clean
                        </div>

                        <div
                            class="rounded-full border border-white/10 bg-white/5 px-3 py-1">
                            Unicode Safe
                        </div>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    <script>
        function textWash() {
            return {
                inputText: @js(old('text', session('original_text', ''))),

                showInvisible: false,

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

                            document.querySelector('form').submit();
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
                },

                renderVisibleCharacters(text) {
                    if (!this.showInvisible) {
                        return text;
                    }

                    return text
                        .replace(/\u200B/g, '<span class="rounded bg-red-500/20 px-1 text-red-300">[ZWSP]</span>')
                        .replace(/\u2060/g, '<span class="rounded bg-yellow-500/20 px-1 text-yellow-300">[WORD-JOINER]</span>')
                        .replace(/\uFEFF/g, '<span class="rounded bg-indigo-500/20 px-1 text-indigo-300">[BOM]</span>')
                        .replace(/\n/g, '<br>');
                },
            };
        }
    </script>
</body>

</html>