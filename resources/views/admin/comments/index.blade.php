@extends('layouts.admin')

@section('title', __('admin.comments_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="mb-6 flex items-start justify-between gap-3">
            <div>
                <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.comments_title') }}</h1>
                <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.comments_subtitle') }}</p>
            </div>

            @if ($comments->isNotEmpty())
                <button type="button" id="bulk-toggle"
                        class="px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    {{ __('admin.bulk_select') }}
                </button>
            @endif
        </div>

        {{-- Flash --}}
        @if (session('status'))
            <div class="mb-4 bg-green-50 border-l-4 border-green-600 text-green-800 p-3 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" class="bg-white/95 rounded-xl p-4 shadow-lg mb-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ __('admin.search_comments') }}"
                   class="flex-1 min-w-[200px] px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">

            <select name="article" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_articles') }}</option>
                @foreach ($articles as $article)
                    <option value="{{ $article->id }}" @selected(request('article') == $article->id)>
                        {{ Str::limit($article->title, 50) }}
                    </option>
                @endforeach
            </select>

            <label class="inline-flex items-center gap-2 px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 cursor-pointer">
                <input type="checkbox" name="top_level" value="1" @checked(request('top_level'))
                       class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                {{ __('admin.top_level_only') }}
            </label>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            <a href="{{ route('admin.comments.export', request()->query()) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                {{ __('admin.export_csv') }}
            </a>

            @if (request()->hasAny(['search', 'article', 'top_level']))
                <a href="{{ route('admin.comments.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        {{-- Comments list --}}
        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($comments->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <p>{{ __('admin.no_comments') }}</p>
                </div>
            @else
                <form id="bulk-form" method="POST" action="{{ route('admin.comments.bulk') }}">
                    @csrf

                    {{-- Bulk bar (hidden by default) --}}
                    <div id="bulk-bar" class="hidden p-4 bg-gray-50 border-b border-gray-100 flex flex-wrap items-center gap-3">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" id="select-all"
                                   class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                            <span>{{ __('admin.select_all') }}</span>
                        </label>

                        <span id="selected-count" class="text-xs text-gray-500">
                            0 {{ __('admin.selected') }}
                        </span>

                        <div class="flex-1"></div>

                        <select name="action" id="bulk-action" required
                                class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-900">
                            <option value="">{{ __('admin.bulk_action') }}</option>
                            <option value="delete">{{ __('admin.bulk_delete') }}</option>
                        </select>

                        <button type="submit" id="bulk-apply" disabled
                                onclick="return confirm('{{ __('admin.bulk_confirm') }}')"
                                class="px-4 py-1.5 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-lg transition">
                            {{ __('admin.apply') }}
                        </button>
                    </div>
                </form>

                {{-- Rows --}}
                <div class="divide-y divide-gray-100">
                    @foreach ($comments as $comment)
                        <div class="p-4 hover:bg-gray-50 transition">
                            <div class="flex items-start gap-3">

                                {{-- Checkbox --}}
                                <input type="checkbox" name="ids[]" value="{{ $comment->id }}"
                                       form="bulk-form"
                                       class="bulk-checkbox hidden rounded border-gray-300 text-red-600 focus:ring-red-500 flex-shrink-0 mt-1">

                                {{-- Avatar --}}
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                                    @if ($comment->user->avatar)
                                        <img src="{{ Storage::url($comment->user->avatar) }}" alt="" class="w-full h-full object-cover rounded-full">
                                    @else
                                        {{ mb_substr($comment->user->firstname, 0, 1) }}{{ mb_substr($comment->user->lastname, 0, 1) }}
                                    @endif
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    <div class="text-xs text-gray-500 mb-1 flex items-center gap-2 flex-wrap">
                                        <a href="{{ route('authors.show', $comment->user) }}"
                                           target="_blank"
                                           class="font-semibold text-gray-900 hover:text-red-700 transition">
                                            {{ $comment->user->firstname }} {{ $comment->user->lastname }}
                                        </a>

                                        <span>·</span>

                                        <span>{{ __('admin.on') }}</span>

                                        <a href="{{ route('articles.show', $comment->article) }}"
                                           target="_blank"
                                           title="{{ $comment->article->title }}"
                                           class="text-red-600 hover:underline truncate max-w-[200px]">
                                            {{ Str::limit($comment->article->title, 40) }}
                                        </a>

                                        <span>·</span>

                                        <span>{{ $comment->created_at->diffForHumans() }}</span>

                                        @if ($comment->parent_id)
                                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 font-semibold">
                                                {{ __('admin.reply_badge') }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-sm text-gray-800 leading-relaxed line-clamp-3" title="{{ $comment->content }}">
                                        {{ $comment->content }}
                                    </p>
                                </div>

                                {{-- Actions --}}
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <a href="{{ route('articles.show', $comment->article) }}#comments"
                                       target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50 hover:text-red-600 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span class="hidden sm:inline">{{ __('admin.view') }}</span>
                                    </a>

                                    @can('delete', $comment)
                                        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}"
                                              data-confirm="{{ __('admin.confirm_delete_comment') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-red-600 border border-red-200 rounded-md hover:bg-red-50 transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                <span class="hidden sm:inline">{{ __('admin.delete') }}</span>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $comments->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('bulk-toggle');
        const bulkBar = document.getElementById('bulk-bar');
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.bulk-checkbox');
        const selectedCount = document.getElementById('selected-count');
        const bulkApply = document.getElementById('bulk-apply');
        const bulkAction = document.getElementById('bulk-action');

        if (!toggleBtn) return;

        let bulkMode = false;

        function updateState() {
            const checked = document.querySelectorAll('.bulk-checkbox:checked').length;

            selectedCount.textContent = `${checked} {{ __('admin.selected') }}`;
            bulkApply.disabled = checked === 0 || !bulkAction.value;

            if (selectAll) {
                selectAll.checked = checked > 0 && checked === checkboxes.length;
                selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
            }
        }

        function enterBulkMode() {
            bulkMode = true;
            bulkBar.classList.remove('hidden');
            checkboxes.forEach(cb => cb.classList.remove('hidden'));
            toggleBtn.textContent = '{{ __('admin.cancel') }}';
            toggleBtn.classList.remove('bg-white', 'text-gray-700', 'border-gray-200', 'hover:bg-gray-50');
            toggleBtn.classList.add('bg-gray-200', 'text-gray-800');
        }

        function exitBulkMode() {
            bulkMode = false;
            bulkBar.classList.add('hidden');
            checkboxes.forEach(cb => {
                cb.classList.add('hidden');
                cb.checked = false;
            });
            if (selectAll) {
                selectAll.checked = false;
                selectAll.indeterminate = false;
            }
            bulkAction.value = '';
            bulkApply.disabled = true;
            toggleBtn.textContent = '{{ __('admin.bulk_select') }}';
            toggleBtn.classList.add('bg-white', 'text-gray-700', 'border-gray-200', 'hover:bg-gray-50');
            toggleBtn.classList.remove('bg-gray-200', 'text-gray-800');
            updateState();
        }

        toggleBtn.addEventListener('click', () => {
            bulkMode ? exitBulkMode() : enterBulkMode();
        });

        selectAll?.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateState();
        });

        checkboxes.forEach(cb => cb.addEventListener('change', updateState));
        bulkAction?.addEventListener('change', updateState);
    });
    </script>
@endsection
