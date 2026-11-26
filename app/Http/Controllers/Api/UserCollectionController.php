<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class UserCollectionController extends Controller
{
    public function show(User $user): UserResource
    {
        return new UserResource($user->load('media.users'));
    }

    public function store(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'media_id' => ['required', 'integer', 'exists:media,id'],
        ]);
        $media = Media::query()->findOrFail($validated['media_id']);

        if ($user->media()->whereKey($media->getKey())->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna.',
                'errors' => ['media_id' => ['Media tidak boleh ditambahkan dua kali ke koleksi yang sama.']],
            ], HttpResponse::HTTP_CONFLICT);
        }

        $user->media()->attach($media->getKey());

        return response()->json([
            'data' => new UserResource($user->load('media.users')),
            'message' => 'Media berhasil ditambahkan ke koleksi.',
        ], HttpResponse::HTTP_CREATED);
    }

    public function destroy(User $user, Media $media): HttpResponse
    {
        if (!$user->media()->whereKey($media->getKey())->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di koleksi pengguna.',
            ], HttpResponse::HTTP_NOT_FOUND);
        }

        $user->media()->detach($media->getKey());

        return response()->noContent();
    }
}
