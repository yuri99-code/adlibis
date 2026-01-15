<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsRequest;
use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NewsController extends Controller {
    public function store( StoreNewsRequest $request ) {
        $data = $request->validated();
        $news = News::create( $data );
        return response()->json( $news, Response::HTTP_CREATED );
    }

    public function show( News $news ) {
        return response()->json( ( new NewsResource( $news ) )->toArray( request() ) );
    }
}
