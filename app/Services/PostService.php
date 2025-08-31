<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Http\UploadedFile;

class PostService
{
  public function __construct(private PostRepositoryInterface $repo) {}

  public function list(array $filters = [], int $perPage = 10) {
    return $this->repo->paginate($perPage, $filters);
  }

  public function show(int $id): ?Post {
    return $this->repo->find($id);
  }

  public function create(array $data, ?UploadedFile $cover = null): Post {
    $post = $this->repo->create($data);
    if ($cover) {
      $post->addMedia($cover)->toMediaCollection('cover');
    }
    return $post->load(['author','category']);
  }

  public function update(Post $post, array $data, ?UploadedFile $cover = null): Post {
    $post = $this->repo->update($post, $data);
    if ($cover) {
      $post->addMedia($cover)->toMediaCollection('cover'); // singleFile() akan replace
    }
    return $post->load(['author','category']);
  }

  public function delete(Post $post): void {
    $this->repo->delete($post);
  }
}
