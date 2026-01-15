<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVideoPostRequest;
use App\Http\Resources\VideoPostResource;
use App\Models\VideoPost;
use Symfony\Component\HttpFoundation\Response;

class VideoPostController extends Controller {
    public function store( StoreVideoPostRequest $request ) {
        $data = $request->validated();
        $news = VideoPost::create( $data );
        return response()->json( $news, Response::HTTP_CREATED );
    }

    public function show( VideoPost $videoPost ) {
        return response()->json( ( new VideoPostResource( $videoPost ) )->toArray( request() ) );
    }
}
