<?php
namespace App\Repositories;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Contracts\Pagination\Paginator;

class PostRepository implements PostRepositoryInterface
{
  public function paginate(int $perPage = 10, array $filters = []): Paginator {
    $q = Post::query()->with(['author','category']);

    if (!empty($filters['category_id'])) {
      $q->where('category_id', $filters['category_id']);
    }
    if (!empty($filters['search'])) {
      $q->where(function($qq) use ($filters) {
        $qq->where('title','like','%'.$filters['search'].'%')
           ->orWhere('content','like','%'.$filters['search'].'%');
      });
    }

    return $q->latest()->paginate($perPage);
  }

  public function find(int $id): ?Post {
    return Post::with(['author','category'])->find($id);
  }

  public function create(array $data): Post {
    return Post::create($data);
  }

  public function update(Post $post, array $data): Post {
    $post->update($data);
    return $post->refresh();
  }

  public function delete(Post $post): void {
    $post->delete();
  }
}
