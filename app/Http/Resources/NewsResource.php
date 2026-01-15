<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray( Request $request ): array {
        return [
            'id'         => $this->id,
            'title'      => $this->title,
            'content'    => $this->content,
            'created_at' => $this->created_at,
            'comments'   => $this->whenLoaded( 'comments', function () use ( $request ) {
                return $this->getPaginatedComments( $request );
            } ),
            'meta'       => $this->whenLoaded( 'comments', function () use ( $request ) {
                return $this->getCommentsMeta( $request );
            } ),
        ];
    }

    private function getPaginatedComments( Request $request ): array {
        $perPage = $request->get( 'per_page', 1 );
        $cursor  = $request->get( 'cursor' );
        $sort    = $request->get( 'sort', 'desc' );
        $sortBy  = $request->get( 'sort_by', 'created_at' );

        $query = $this->comments()->with( [ 'user:id,name' ] );

        $query->orderBy( $sortBy, $sort );

        $paginator = $query->cursorPaginate( $perPage, [ '*' ], 'cursor', $cursor );

        return $paginator->items();
    }

    private function getCommentsMeta( Request $request ): array {
        $perPage = $request->get( 'per_page', 1 );
        $cursor  = $request->get( 'cursor' );
        $sort    = $request->get( 'sort', 'desc' );
        $sortBy  = $request->get( 'sort_by', 'created_at' );

        $query = $this->comments();
        $query->orderBy( $sortBy, $sort );

        $paginator = $query->cursorPaginate( $perPage, [ '*' ], 'cursor', $cursor );

        return [
            'cursor'   => [
                'next' => $paginator->nextCursor()?->encode(),
                'prev' => $paginator->previousCursor()?->encode(),
            ],
            'has_next' => $paginator->hasMorePages(),
            'has_prev' => ! is_null( $paginator->previousCursor() ),
            'per_page' => $perPage,
            'total'    => $this->comments()->count(),
            'sort'     => $sort,
            'sort_by'  => $sortBy,
        ];
    }
}
