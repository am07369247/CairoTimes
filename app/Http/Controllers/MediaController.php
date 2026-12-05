<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use App\Actions\Media\UploadMedia;
use App\Http\Requests\Media\UploadMediaRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function upload(UploadMediaRequest $request, UploadMedia $action): JsonResponse
    {
        $media = $action->execute($request->user(), $request->file('file'));

        return response()->json([
            'id'            => $media->id,

            // $media->disk tells Laravel which storage disk contains the file (in Action, it's public).
            // $media->path is the file's storage path.
            // url() generates its public URL.

            'url'           => Storage::disk($media->disk)->url($media->path),
            'type'          => $media->type,
            'marker'        => "[[media:{$media->id}]]",
            'original_name' => $media->original_name,
        ]);
    }

    public function destroy(Request $request, Media $media): JsonResponse
    {
        $user = $request->user();

        // Aborts with 403 when $condition is false.
        abort_unless($user->hasVerifiedEmail(), 403);

        $ownsMedia = $user->role === 'admin'
            || ($media->article && $media->article->user_id === $user->id)
            || (! $media->article && str_starts_with($media->path, "media/uploads/{$user->id}/"));

        abort_unless($ownsMedia, 403);

        // The Media model's deleting event also deletes the file.
        $media->delete();

        return response()->json(['deleted' => true]);
    }
}
