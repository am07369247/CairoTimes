<?php

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\LogoutUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class LogoutController extends Controller
{
    public function __invoke(LogoutUser $action): JsonResponse
    {
        $action->executeApi();

        return response()->json(['message' => 'Logged out.']);
    }
}
