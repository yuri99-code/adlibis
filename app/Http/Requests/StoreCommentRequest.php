<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            'commentable_id'   => [
                'required',
                'integer',
                Rule::exists( $this->getTableName(), 'id' )
            ],
            'commentable_type' => [
                'required',
                'string',
                Rule::in( [ 'news', 'videoPost', 'comment' ] )
            ],
            'comment'          => 'required|string|max:1000',
        ];
    }

    public function messages(): array {
        return [
            'commentable_id.required'   => 'Commentable id is required',
            'commentable_id.integer'    => 'Commentable id must be an integer',
            'commentable_id.exists'     => 'The selected :attribute does not exist',
            'commentable_type.required' => 'Commentable type is required',
            'commentable_type.string'   => 'Commentable type must be a string',
            'commentable_type.in'       => 'Commentable type must be either "news" or "videoPost" or "comment"',
            'comment.required'          => 'Comment is required',
            'comment.string'            => 'Comment must be a string',
            'comment.max'               => 'Comment must not exceed 1000 characters',
        ];
    }

    private function getTableName(): string {
        $model = $this->input( 'model' );

        return match ( $model ) {
            'news' => 'news',
            'videoPost' => 'video_posts',
            'comment' => 'comments',
            default => 'news',
        };
    }
}
