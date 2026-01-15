<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create( 'comments', function ( Blueprint $table ) {
            $table->id();
            $table->bigInteger( 'user_id' )->constrained()->onDelete( 'cascade' )->unsigned();
            $table->morphs( 'commentable' );
            $table->text( 'comment' );
            $table->timestamps();
            $table->index( [ 'commentable_type', 'commentable_id' ], 'commentable_index' );
        } );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists( 'comments' );
    }
};
