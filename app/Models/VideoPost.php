<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoPost extends Model {
    protected $table = 'video_posts';
    protected $guarded = false;
    protected $with = [ 'comments' ];

    public function comments() {
        return $this->morphMany( Comment::class, 'commentable' );
    }
}
