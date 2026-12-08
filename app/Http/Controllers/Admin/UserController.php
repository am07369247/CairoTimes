<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\UpdateUserRole;
use App\Actions\Admin\UpdateUserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Models\User;
use App\Actions\Admin\BulkUser;
use App\Http\Requests\Admin\BulkUserRequest;
use App\Actions\Admin\ExportUsersToCsv;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount(['articles', 'comments'])->latest();

        $this->applyFilters($query, $request);

        return view('admin.users.index', [
            'users' => $query->paginate(25)->withQueryString(),
        ]);
    }

    public function updateRole(
        UpdateUserRoleRequest $request,
        User $user,
        UpdateUserRole $action
    ): RedirectResponse {
        $action->execute($request->user(), $user, $request->validated('role'));

        return back()->with('status', __('admin.role_updated'));
    }

    public function updateStatus(
        UpdateUserStatusRequest $request,
        User $user,
        UpdateUserStatus $action
    ): RedirectResponse {
        $action->execute($request->user(), $user, $request->validated('status'));

        return back()->with('status', __('admin.status_updated'));
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('firstname', 'LIKE', "%{$request->search}%")
                  ->orWhere('lastname', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%")
                  ->orWhere('username', 'LIKE', "%{$request->search}%");
            });
        }
    }

    public function bulk(BulkUserRequest $request, BulkUser $action): RedirectResponse
    {
        $count = $action->execute(
            $request->user(),
            $request->validated('ids'),
            $request->validated('action')
        );

        $message = match ($request->validated('action')) {
            'suspend'  => __('admin.bulk_suspended', ['count' => $count]),
            'activate' => __('admin.bulk_activated', ['count' => $count]),
        };

        return redirect()
            ->route('admin.users.index')
            ->with('status', $message);
    }



    public function export(Request $request, ExportUsersToCsv $action): StreamedResponse
    {
        return $action->execute([
            'role'   => $request->input('role'),
            'status' => $request->input('status'),
            'search' => $request->input('search'),
        ]);
    }
}
