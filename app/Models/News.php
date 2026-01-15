<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model {
    protected $table = 'news';
    protected $guarded = false;

    protected $with = [ 'comments' ];

    public function comments() {
        return $this->morphMany( Comment::class, 'commentable' );
    }
}
