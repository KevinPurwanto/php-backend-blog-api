<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
  public function mark(Request $r, Post $post) {
    $r->user()->bookmarkedPosts()->syncWithoutDetaching([$post->id]);
    return response()->json(['message'=>'bookmarked']);
  }

  public function unmark(Request $r, Post $post) {
    $r->user()->bookmarkedPosts()->detach($post->id);
    return response()->json(['message'=>'unmarked']);
  }

  public function mine(Request $r) {
    $paginator = $r->user()->bookmarkedPosts()
      ->with(['author','category'])
      ->latest()->paginate(10);
    return PostResource::collection($paginator);
  }
}
