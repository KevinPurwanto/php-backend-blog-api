<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
  use SoftDeletes, InteractsWithMedia;

  protected $fillable = ['user_id','category_id','title','content'];

  public function author() { return $this->belongsTo(User::class, 'user_id'); }
  public function category() { return $this->belongsTo(Category::class); }

  public function bookmarkedBy() {
    return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
  }

  public function registerMediaCollections(): void
  {
    $this->addMediaCollection('cover')->singleFile();
  }

  // Helper: dapatkan URL cover jika ada
  public function getCoverUrlAttribute(): ?string
  {
    return optional($this->getFirstMedia('cover'))->getUrl();
  }
}