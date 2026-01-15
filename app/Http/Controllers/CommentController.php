<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use Illuminate\Http\Response;

class CommentController extends Controller {
    public function store( StoreCommentRequest $request ) {
        $data = $request->validated();

        $comment = Comment::create( [
            'user_id' => $request->user()->id,
            ...$data
        ] );

        return response()->json( [
            'message' => 'Comment added successfully',
            'comment' => $comment
        ], Response::HTTP_CREATED );
    }

    public function show( Comment $comment ) {
        return response()->json( ( new CommentResource( $comment ) )->toArray( request() ) );
    }

    public function update( UpdateCommentRequest $request, string $id ) {
        $comment = Comment::findOrFail( $id );

        if ( $comment->user_id !== $request->user()->id ) {
            return response()->json( [
                'message' => 'Unauthorized to update this comment'
            ], Response::HTTP_FORBIDDEN );
        }

        $comment->update( $request->validated() );

        return response()->json( [
            'message' => 'Comment updated successfully',
            'comment' => $comment
        ] );
    }

    public function destroy( string $id ) {
        $comment = Comment::findOrFail( $id );

        if ( $comment->user_id !== auth()->id() ) {
            return response()->json( [
                'message' => 'Unauthorized. You can only delete your own comments.'
            ], Response::HTTP_FORBIDDEN );
        }

        $comment->delete();

        return response()->json( [
            'message' => 'Comment deleted successfully'
        ], Response::HTTP_OK );
    }
}
