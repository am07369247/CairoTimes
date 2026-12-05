@php
    $isEdit = isset($article) && $article;
    $selectedTags = old('tags', $isEdit ? $article->tags->pluck('id')->all() : []);
    $formAction = $isEdit ? route('articles.update', $article) : route('articles.store');
    $backUrl = $isEdit ? route('articles.show', $article) : route('articles.index');
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 border-b border-amber-400/10 pb-5">
        <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-sm text-amber-100/50 hover:text-amber-100">
            ← {{ __('articles.back_to_articles') }}
        </a>
        <h1 class="mt-2 font-display text-2xl font-bold text-amber-100 md:text-3xl">
            {{ $isEdit ? __('articles.edit_title') : __('articles.create_title') }}
        </h1>
        <p class="mt-1 text-sm text-amber-100/45">{{ $isEdit ? $article->title : __('articles.create_subtitle') }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-400/30 bg-red-900/40 p-4 text-sm text-red-200">
            <p class="font-semibold">{{ __('articles.fix_errors') }}</p>
            <ul class="mt-2 list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="article-form" method="POST" action="{{ $formAction }}" class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_320px]">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="overflow-hidden rounded-2xl border border-amber-400/20 bg-red-950/30 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="border-b border-amber-400/10 px-6 py-6 sm:px-8">
                <label for="title" class="block text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/70">{{ __('articles.field_title') }}</label>
                <input type="text" name="title" id="title" value="{{ old('title', $isEdit ? $article->title : '') }}" maxlength="255" required placeholder="{{ __('articles.title_placeholder') }}" class="mt-2 w-full border-0 bg-transparent p-0 font-display text-2xl font-bold leading-tight text-amber-50 placeholder-amber-100/20 focus:outline-none focus:ring-0 sm:text-4xl">
                @error('title') <p class="mt-2 text-xs font-medium text-red-300">{{ $message }}</p> @enderror
            </div>

            <div class="px-6 py-6 sm:px-8">
                <label for="content" class="block text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/70">{{ __('articles.field_content') }}</label>
                <textarea name="content" id="content" rows="16" required minlength="50" placeholder="{{ __('articles.content_placeholder') }}" class="mt-2 w-full resize-none border-0 bg-transparent p-0 text-base leading-8 text-orange-100/80 placeholder-amber-100/20 focus:outline-none focus:ring-0">{{ old('content', $isEdit ? $article->content : '') }}</textarea>
                @error('content') <p class="mt-2 text-xs font-medium text-red-300">{{ $message }}</p> @enderror

                <div class="mt-4 border-t border-amber-400/10 pt-3 flex items-center justify-between text-xs text-amber-100/35">
                    <span data-word-count>0 {{ __('articles.words_label') }}</span>
                    <span class="text-amber-100/25">{{ __('articles.marker_hint') }}</span>
                </div>
            </div>
        </div>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-amber-400/15 bg-black/20 p-5">
                <h2 class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/70">{{ __('articles.editor_settings') }}</h2>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="category_id" class="mb-1.5 block text-sm text-amber-100/70">{{ __('articles.field_category') }}</label>
                        <select name="category_id" id="category_id" class="w-full rounded-lg border border-amber-400/20 bg-[#1a0705] px-3 py-2.5 text-sm text-amber-100 focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400">
                            <option value="">{{ __('articles.no_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $isEdit ? $article->category_id : null) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-sm text-amber-100/70">{{ __('articles.field_status') }}</label>
                        <select name="status" id="status" required class="w-full rounded-lg border border-amber-400/20 bg-[#1a0705] px-3 py-2.5 text-sm text-amber-100 focus:border-amber-400 focus:outline-none focus:ring-1 focus:ring-amber-400">
                            <option value="draft" @selected(old('status', $isEdit ? $article->status : 'draft') === 'draft')>{{ __('articles.status_draft') }}</option>
                            <option value="published" @selected(old('status', $isEdit ? $article->status : null) === 'published')>{{ __('articles.status_published') }}</option>
                            @if ($isEdit)
                                <option value="archived" @selected(old('status', $article->status) === 'archived')>{{ __('articles.status_archived') }}</option>
                            @endif
                        </select>
                        @error('status') <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <span class="mb-2 block text-sm text-amber-100/70">{{ __('articles.field_tags') }}</span>
                        @if ($tags->isEmpty())
                            <p class="text-xs text-amber-100/35">{{ __('articles.no_tags') }}</p>
                        @else
                            <div class="flex flex-wrap gap-2">
                                @foreach ($tags as $tag)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags)) class="peer sr-only">
                                        <span class="inline-block rounded-full border border-amber-400/15 px-3 py-1.5 text-xs font-medium text-amber-100/60 transition hover:border-amber-400/40 peer-checked:border-amber-400 peer-checked:bg-amber-400 peer-checked:text-red-950">#{{ $tag->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @error('tags') <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Media uploader --}}
            <div class="rounded-2xl border border-amber-400/15 bg-black/20 p-5">
                <h2 class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-300/70">{{ __('articles.field_media') }}</h2>

                <div class="mt-4 space-y-3">
                    <div>
                        <input type="file" id="media-file-input" accept="image/*,video/*,audio/*"
                               class="w-full rounded-lg border border-amber-400/20 bg-[#1a0705] px-3 py-2 text-xs text-amber-100 file:mr-2 file:rounded-md file:border-0 file:bg-amber-400 file:px-2 file:py-1 file:text-xs file:font-semibold file:text-red-950 hover:file:bg-amber-300">
                    </div>
                    <button type="button" id="media-upload-btn"
                            class="w-full rounded-lg border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-3 py-2 text-xs font-bold text-white shadow-lg shadow-red-950/40 transition hover:from-red-600 hover:to-red-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ __('media.upload') }}
                    </button>

                    <p class="text-[11px] leading-5 text-amber-100/35">{{ __('media.upload_hint') }}</p>

                    {{-- Uploaded media list --}}
                    <div id="media-list" class="space-y-2 pt-2"></div>
                </div>
            </div>

            <div class="rounded-2xl border border-amber-400/10 bg-amber-400/5 p-5">
                <p class="text-xs leading-6 text-amber-100/50">{{ __('articles.editor_hint') }}</p>
                @if ($isEdit)
                    <p class="mt-3 border-t border-amber-400/10 pt-3 text-xs text-amber-100/40">
                        {{ __('admin.current_slug') }}: <span class="font-mono text-amber-200">/{{ $article->slug }}</span>
                    </p>
                @endif
            </div>
        </aside>

        <div class="flex items-center justify-end gap-2 border-t border-amber-400/10 pt-5 lg:col-span-2">
            <a href="{{ $backUrl }}" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-amber-100/60 transition hover:bg-white/5 hover:text-amber-100">
                {{ __('articles.cancel') }}
            </a>
            <button type="submit" class="rounded-lg border border-amber-400/30 bg-gradient-to-r from-red-700 to-red-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-950/40 transition hover:from-red-600 hover:to-red-500">
                {{ __('articles.save') }}
            </button>
        </div>
    </form>

    @if ($isEdit)
        <div class="ms-auto mt-6 max-w-sm rounded-2xl border border-red-400/20 bg-red-900/20 p-5">
            <h2 class="text-[10px] font-bold uppercase tracking-[0.25em] text-red-300/80">{{ __('articles.danger_zone') }}</h2>
            <p class="mt-2 text-xs leading-6 text-red-200/60">{{ __('articles.confirm_delete') }}</p>
            <form method="POST" action="{{ route('articles.destroy', $article) }}" onsubmit='return confirm(@js(__("articles.confirm_delete")))' class="mt-3">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-red-300 transition hover:text-red-200">{{ __('articles.delete') }}</button>
            </form>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const content = document.getElementById('content');
            const wordCount = document.querySelector('[data-word-count]');
            const wordsLabel = @js(__('articles.words_label'));

            // Word count + auto-grow
            const updateStats = () => {
                if (!content) return;
                const words = content.value.trim().split(/\s+/u).filter(Boolean).length;
                if (wordCount) wordCount.textContent = `${words} ${wordsLabel}`;
            };

            const autoGrow = () => {
                if (!content) return;
                content.style.height = 'auto';
                content.style.height = `${content.scrollHeight}px`;
            };

            content?.addEventListener('input', () => { updateStats(); autoGrow(); });
            updateStats();
            autoGrow();

            // ═══ Media uploader ═══
            const fileInput = document.getElementById('media-file-input');
            const uploadBtn = document.getElementById('media-upload-btn');
            const mediaList = document.getElementById('media-list');

            if (!uploadBtn) return;

            const uploadedMedia = new Map();

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            }[char]));

            // Load media referenced by the article content (works even before
            // article_id is attached).
            @if ($isEdit)
                @json($articleMedia ?? collect()).forEach(media => {
                    const data = {
                        id: media.id,
                        url: '{{ url("/storage") }}/' + media.path,
                        type: media.type,
                        marker: `[[media:${media.id}]]`,
                        original_name: media.original_name,
                    };
                    uploadedMedia.set(media.id, data);
                    addMediaCard(data);
                });
            @endif

            uploadBtn.addEventListener('click', async () => {
                const file = fileInput.files[0];
                if (!file) return;

                const formData = new FormData();
                formData.append('file', file);
                formData.append('_token', @js(csrf_token()));

                uploadBtn.disabled = true;
                uploadBtn.textContent = @js(__('media.uploading'));

                try {
                    const response = await fetch(@js(route('media.upload')), {
                        method: 'POST',
                        body: formData,
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!response.ok) throw new Error('Upload failed');

                    const data = await response.json();
                    uploadedMedia.set(data.id, data);

                    addMediaCard(data);
                    insertMarkerAtCursor(content, data.marker);

                    fileInput.value = '';
                } catch (err) {
                    alert(@js(__('media.upload_failed')));
                } finally {
                    uploadBtn.disabled = false;
                    uploadBtn.textContent = @js(__('media.upload'));
                }
            });

            function addMediaCard(media) {
                const card = document.createElement('div');
                card.className = 'relative rounded-lg border border-amber-400/15 bg-white/5 p-2';
                card.dataset.mediaId = media.id;

                const name = escapeHtml(media.original_name);
                const url = escapeHtml(media.url);
                let preview = '';

                if (media.type === 'image') {
                    preview = `<img src="${url}" alt="${name}" class="h-32 w-full rounded-md bg-black/30 object-contain">`;
                } else if (media.type === 'video') {
                    preview = `<div class="flex items-center gap-2 pe-8">
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-gradient-to-br from-red-500 to-red-700 text-white">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        <p class="min-w-0 truncate text-[11px] font-semibold text-amber-100">${name}</p>
                    </div>`;
                } else {
                    preview = `<div class="flex items-center gap-2 pe-8">
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-gradient-to-br from-amber-500 to-orange-600 text-white">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                        </div>
                        <p class="min-w-0 truncate text-[11px] font-semibold text-amber-100">${name}</p>
                    </div>`;
                }

                card.innerHTML = `
                    <button type="button"
                            class="remove-media-btn absolute end-1.5 top-1.5 z-10 grid h-7 w-7 place-items-center rounded-full bg-red-600 text-sm font-bold text-white shadow-md shadow-black/50 transition hover:bg-red-500"
                            title="{{ __('media.remove') }}">✕</button>

                    ${preview}

                    <div class="mt-2 flex items-center justify-between gap-2">
                        <p class="min-w-0 truncate font-mono text-[10px] text-amber-100/40">${media.marker}</p>
                        <button type="button" class="insert-marker-btn shrink-0 text-[10px] font-semibold text-amber-400 hover:text-amber-300">
                            {{ __('media.insert') }}
                        </button>
                    </div>
                `;

                mediaList.appendChild(card);

                card.querySelector('.insert-marker-btn').addEventListener('click', () => {
                    insertMarkerAtCursor(content, media.marker);
                });

                card.querySelector('.remove-media-btn').addEventListener('click', () => {
                    removeMedia(media, card);
                });
            }

            async function removeMedia(media, card) {
                if (!confirm(@js(__('media.remove_confirm')))) return;

                try {
                    const response = await fetch(`{{ url('/media') }}/${media.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @js(csrf_token()),
                        },
                    });

                    if (!response.ok) throw new Error('Delete failed');

                    // Remove the marker from the textarea automatically.
                    removeMarker(content, media.marker);

                    card.remove();
                    uploadedMedia.delete(media.id);
                } catch (err) {
                    alert(@js(__('media.remove_failed')));
                }
            }

            function removeMarker(textarea, marker) {
                if (!textarea) return;

                textarea.value = textarea.value
                    .split(marker).join('')
                    .replace(/\n{3,}/g, '\n\n')
                    .trim();

                updateStats();
                autoGrow();
            }

            function insertMarkerAtCursor(textarea, marker) {
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const value = textarea.value;

                const before = value.slice(0, start);
                const after = value.slice(end);
                const needsLeadingNewline = before.length > 0 && !before.endsWith('\n');
                const needsTrailingNewline = after.length > 0 && !after.startsWith('\n');

                const insertion = (needsLeadingNewline ? '\n' : '') + marker + (needsTrailingNewline ? '\n' : '');

                textarea.value = before + insertion + after;
                textarea.focus();
                textarea.selectionStart = textarea.selectionEnd = start + insertion.length;

                updateStats();
                autoGrow();
            }
        });
    </script>
@endpush
