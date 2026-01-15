<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model {
    protected $table = 'comments';
    protected $guarded = false;

    protected $with = [ 'comments' ];

    public function comments() {
        return $this->morphMany( Comment::class, 'commentable' );
    }

    protected function commentableType(): Attribute {
        return Attribute::make(
            set: fn( $value ) => $this->convertToFullClassName( $value )
        );
    }

    public function commentable() {
        return $this->morphTo();
    }

    public function user() {
        return $this->belongsTo( User::class );
    }

    public function replies() {
        return $this->hasMany( Comment::class, 'parent_id' );
    }

    private function convertToFullClassName( string $shortName ): string {
        return match ( $shortName ) {
            'news' => 'App\Models\News',
            'videoPost' => 'App\Models\VideoPost',
            'comment' => 'App\Models\Comment',
            default => class_exists( $shortName ) ? $shortName : 'App\Models\News',
        };
    }
}
