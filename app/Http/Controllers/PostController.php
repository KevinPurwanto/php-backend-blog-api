<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
  public function __construct(private PostService $service) {}

  public function index(Request $r) {
    $filters = $r->only(['category_id','search']);
    $perPage = (int)($r->get('per_page', 10));
    $data = $this->service->list($filters, $perPage);
    return PostResource::collection($data);
  }

  public function store(StorePostRequest $r) {
    $post = $this->service->create([
      'title'=>$r->title,
      'content'=>$r->content,
      'category_id'=>$r->category_id,
      'user_id'=>$r->user()->id,
    ], $r->file('cover'));

    // (opsional) dispatch event NewPostCreated sini
    return new PostResource($post);
  }

  public function show(Post $post) {
    $post->load(['author','category']);
    return new PostResource($post);
  }

  public function update(UpdatePostRequest $r, Post $post) {
    $this->authorize('update', $post); // buat Policy bila perlu
    $post = $this->service->update($post, $r->validated(), $r->file('cover'));
    return new PostResource($post);
  }

  public function destroy(Post $post) {
    $this->authorize('delete', $post);
    $this->service->delete($post);
    return response()->json(['message'=>'deleted']);
  }
}