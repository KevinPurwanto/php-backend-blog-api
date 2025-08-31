<?php

namespace App\Repositories\Contracts;

use App\Models\Post;
use Illuminate\Contracts\Pagination\Paginator;

interface PostRepositoryInterface {
  public function paginate(int $perPage = 10, array $filters = []): Paginator;
  public function find(int $id): ?Post;
  public function create(array $data): Post;
  public function update(Post $post, array $data): Post;
  public function delete(Post $post): void;
}