@extends('layouts.admin')

@section('title', __('admin.users_title') . ' — CairoTimes')

@section('content')
    <div class="max-w-6xl mx-auto">

        {{-- Header --}}
        <div class="mb-6 flex items-start justify-between gap-3">
            <div>
                <h1 class="font-display text-3xl font-bold text-amber-50">{{ __('admin.users_title') }}</h1>
                <p class="mt-1 text-sm text-amber-200/60">{{ __('admin.users_subtitle') }}</p>
            </div>

            @if ($users->isNotEmpty())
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
        @if (session('error'))
            <div class="mb-4 bg-red-50 border-l-4 border-red-600 text-red-800 p-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" class="bg-white/95 rounded-xl p-4 shadow-lg mb-6 flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ __('admin.search_users') }}"
                   class="flex-1 min-w-[200px] px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">

            <select name="role" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_roles') }}</option>
                <option value="user" @selected(request('role') === 'user')>{{ __('admin.role_user') }}</option>
                <option value="admin" @selected(request('role') === 'admin')>{{ __('admin.role_admin') }}</option>
            </select>

            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-900">
                <option value="">{{ __('admin.all_status') }}</option>
                <option value="active" @selected(request('status') === 'active')>{{ __('admin.status_active') }}</option>
                <option value="suspended" @selected(request('status') === 'suspended')>{{ __('admin.status_suspended') }}</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg">
                {{ __('admin.filter') }}
            </button>

            <a href="{{ route('admin.users.export', request()->query()) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                {{ __('admin.export_csv') }}
            </a>

            @if (request()->hasAny(['search', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 font-semibold">
                    {{ __('admin.clear_filters') }}
                </a>
            @endif
        </form>

        {{-- Users list --}}
        <div class="bg-white rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">
            <div class="h-1 bg-gradient-to-r from-amber-400 via-red-600 to-amber-400"></div>

            @if ($users->isEmpty())
                <div class="p-12 text-center text-gray-500">
                    <p>{{ __('admin.no_users') }}</p>
                </div>
            @else
                {{-- Role/status forms — outside bulk form to avoid nesting --}}
                @foreach ($users as $user)
                    @can('manageRole', $user)
                        <form id="role-form-{{ $user->id }}" method="POST" action="{{ route('admin.users.role', $user) }}" class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>
                    @endcan
                    @can('manageStatus', $user)
                        <form id="status-form-{{ $user->id }}" method="POST" action="{{ route('admin.users.status', $user) }}" class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>
                    @endcan
                @endforeach

                <form id="bulk-form" method="POST" action="{{ route('admin.users.bulk') }}">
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
                            <option value="suspend">{{ __('admin.bulk_suspend') }}</option>
                            <option value="activate">{{ __('admin.bulk_activate') }}</option>
                        </select>

                        <button type="submit" id="bulk-apply" disabled
                                onclick="return confirm('{{ __('admin.bulk_confirm') }}')"
                                class="px-4 py-1.5 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-lg transition">
                            {{ __('admin.apply') }}
                        </button>
                    </div>

                    {{-- Rows --}}
                    <div class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <div class="p-4 hover:bg-gray-50 transition">
                                <div class="flex flex-wrap items-start gap-3">

                                  {{-- Checkbox  --}}
                                    @if ($user->id !== auth()->id())
                                        <input type="checkbox" name="ids[]" value="{{ $user->id }}"
                                            class="bulk-checkbox hidden rounded border-gray-300 text-red-600 focus:ring-red-500 flex-shrink-0 mt-3">
                                    @else
                                        <div class="bulk-checkbox hidden w-4 flex-shrink-0"></div>
                                    @endif

                                    {{-- Avatar --}}
                                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                        @if ($user->avatar)
                                            <img src="{{ Storage::url($user->avatar) }}" alt="" class="w-full h-full object-cover rounded-full">
                                        @else
                                            {{ mb_substr($user->firstname, 0, 1) }}{{ mb_substr($user->lastname, 0, 1) }}
                                        @endif
                                    </div>

                                    {{-- Info --}}
                                    <div class="min-w-0 flex-1 basis-[220px]">
                                        <div class="flex items-center gap-2 flex-wrap mb-1">
                                            <a href="{{ route('authors.show', $user) }}"
                                               target="_blank"
                                               title="{{ $user->firstname }} {{ $user->lastname }}"
                                               class="font-semibold text-gray-900 text-sm hover:text-red-700 transition">
                                                {{ $user->firstname }} {{ $user->lastname }}
                                            </a>

                                            @if ($user->role === 'admin')
                                                <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold bg-red-100 text-red-700">
                                                    {{ __('admin.role_admin') }}
                                                </span>
                                            @endif

                                            <span @class([
                                                'text-[10px] px-2 py-0.5 rounded-full font-semibold',
                                                'bg-green-100 text-green-700' => $user->status === 'active',
                                                'bg-red-100 text-red-700' => $user->status === 'suspended',
                                            ])>
                                                {{ __('admin.status_' . $user->status) }}
                                            </span>
                                        </div>

                                        <div class="text-xs text-gray-500 flex items-center gap-2 flex-wrap">
                                            <span title="{{ $user->email }}">{{ $user->email }}</span>
                                            <span>·</span>
                                            <span>{{ $user->articles_count }} {{ __('admin.articles_label') }}</span>
                                            <span>·</span>
                                            <span>{{ $user->comments_count }} {{ __('admin.comments_label') }}</span>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex w-full flex-wrap items-center justify-end gap-2 border-t border-gray-100 pt-3 xl:w-auto xl:flex-shrink-0 xl:border-0 xl:pt-0">

                                        <a href="{{ route('authors.show', $user) }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50 hover:text-red-600 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span class="hidden sm:inline">{{ __('admin.view_profile') }}</span>
                                        </a>

                                        <a href="{{ route('authors.articles', $user) }}"
                                           target="_blank"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 rounded-md hover:bg-gray-50 hover:text-red-600 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span class="hidden sm:inline">{{ __('admin.view_articles') }}</span>
                                        </a>

                                        @can('manageRole', $user)
                                            <select name="role" form="role-form-{{ $user->id }}" onchange="this.form.submit()"
                                                    class="text-xs px-2 py-1.5 border border-gray-200 rounded-md text-gray-700">
                                                <option value="user" @selected($user->role === 'user')>{{ __('admin.role_user') }}</option>
                                                <option value="admin" @selected($user->role === 'admin')>{{ __('admin.role_admin') }}</option>
                                            </select>
                                        @endcan

                                        @can('manageStatus', $user)
                                            <select name="status" form="status-form-{{ $user->id }}" onchange="this.form.submit()"
                                                    class="text-xs px-2 py-1.5 border border-gray-200 rounded-md text-gray-700">
                                                <option value="active" @selected($user->status === 'active')>{{ __('admin.status_active') }}</option>
                                                <option value="suspended" @selected($user->status === 'suspended')>{{ __('admin.status_suspended') }}</option>
                                            </select>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </form>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    {{ $users->links() }}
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
