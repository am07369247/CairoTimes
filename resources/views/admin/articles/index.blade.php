@extends('layouts.admin')

@section('title', __('admin.articles_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="mb-6 flex items-start justify-between gap-3">
            <div>
                <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.articles_title') }}</h1>
                <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.articles_subtitle') }}</p>
            </div>

            @if ($articles->isNotEmpty())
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
                   placeholder="{{ __('admin.search_articles') }}"
                   class="flex-1 min-w-[200px] px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">

            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_status') }}</option>
                <option value="published" @selected(request('status') === 'published')>{{ __('articles.status_published') }}</option>
                <option value="draft" @selected(request('status') === 'draft')>{{ __('articles.status_draft') }}</option>
                <option value="archived" @selected(request('status') === 'archived')>{{ __('articles.status_archived') }}</option>
            </select>

            <select name="category" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_categories') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="tag" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_tags') }}</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(request('tag') == $tag->id)>
                        #{{ $tag->name }}
                    </option>
                @endforeach
            </select>

            <select name="author" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_authors') }}</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" @selected(request('author') == $author->id)>
                        {{ $author->firstname }} {{ $author->lastname }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            <a href="{{ route('admin.articles.export', request()->query()) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                {{ __('admin.export_csv') }}
            </a>

            @if (request()->hasAny(['search', 'status', 'category', 'tag', 'author']))
                <a href="{{ route('admin.articles.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        {{-- Article list --}}
        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($articles->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <p>{{ __('admin.no_articles') }}</p>
                </div>
            @else
                <form id="bulk-form" method="POST" action="{{ route('admin.articles.bulk') }}">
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
                            <option value="publish">{{ __('admin.bulk_publish') }}</option>
                            <option value="draft">{{ __('admin.bulk_draft') }}</option>
                            <option value="archive">{{ __('admin.bulk_archive') }}</option>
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
                    @foreach ($articles as $article)
                        <div class="p-4 hover:bg-gray-50 transition flex items-center gap-4">
                            <input type="checkbox" name="ids[]" value="{{ $article->id }}"
                                   form="bulk-form"
                                   class="bulk-checkbox hidden rounded border-gray-300 text-red-600 focus:ring-red-500 flex-shrink-0">

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1 flex-wrap">
                                    <a href="{{ route('articles.show', $article) }}"
                                       target="_blank"
                                       title="{{ $article->title }}"
                                       class="text-sm font-semibold text-gray-900 hover:text-red-700 truncate">
                                        {{ $article->title }}
                                    </a>
                                    <span @class([
                                        'text-[10px] px-2 py-0.5 rounded-full font-semibold flex-shrink-0',
                                        'bg-green-100 text-green-700' => $article->status === 'published',
                                        'bg-yellow-100 text-yellow-700' => $article->status === 'draft',
                                        'bg-gray-100 text-gray-600' => $article->status === 'archived',
                                    ])>
                                        {{ __('articles.status_' . $article->status) }}
                                    </span>
                                </div>

                                <div class="text-xs text-gray-500 flex items-center gap-2 flex-wrap">
                                    <span>{{ $article->author->firstname }} {{ $article->author->lastname }}</span>
                                    @if ($article->category)
                                        <span>·</span>
                                        <span>{{ $article->category->name }}</span>
                                    @endif
                                    <span>·</span>
                                    <span>{{ $article->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0 leading-none">
                                <a href="{{ route('articles.edit', $article) }}"
                                   class="text-xs text-gray-500 hover:text-red-600 font-semibold leading-none">
                                    {{ __('admin.edit') }}
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.articles.destroy', $article) }}"
                                      data-confirm="{{ __('admin.confirm_delete_article') }}"
                                      class="inline-flex items-center leading-none">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs leading-none text-red-500 hover:text-red-700 font-semibold">
                                        {{ __('admin.delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $articles->links() }}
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
