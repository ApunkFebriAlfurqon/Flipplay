<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query()->with('users')->orderBy('title');
        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $query->where('title', 'like', '%' . addcslashes($search, '%_\\') . '%');
        }

        return MediaResource::collection($query->paginate(15)->withQueryString());
    }

    public function store(StoreMediaRequest $request): MediaResource
    {
        $media = Media::create($request->validated());

        return new MediaResource($media->load('users'));
    }

    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        $media->update($request->validated());

        return new MediaResource($media->refresh()->load('users'));
    }

    public function destroy(Media $media): Response
    {
        $media->delete();

        return response()->noContent();
    }
}
