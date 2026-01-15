<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller {
    public function register( AuthRegisterRequest $request ) {
        try {
            $data = $request->validated();

            $user = User::create( [
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make( $data['password'] ),
            ] );

            $token = $user->createToken( 'auth_token' )->plainTextToken;

            return response()->json( [
                'message'    => 'User registered successfully',
                'user'       => $user,
                'token'      => $token,
                'token_type' => 'Bearer'
            ], 201 );

        } catch ( ValidationException $e ) {
            return response()->json( [
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY );
        }
    }

    public function login( AuthLoginRequest $request ) {
        try {
            $request->validated();

            $user = User::where( 'email', $request->email )->first();

            if ( ! $user || ! Hash::check( $request->password, $user->password ) ) {
                throw ValidationException::withMessages( [
                    'email' => [ 'The provided credentials are incorrect.' ],
                ] );
            }

            $token = $user->createToken( 'auth_token' )->plainTextToken;

            return response()->json( [
                'message'    => 'Login successful',
                'user'       => $user,
                'token'      => $token,
                'token_type' => 'Bearer'
            ] );

        } catch ( ValidationException $e ) {
            return response()->json( [
                'message' => 'Validation failed',
                'errors'  => $e->errors()
            ], Response::HTTP_UNAUTHORIZED );
        }
    }

    public function logout( Request $request ) {
        $request->user()->currentAccessToken()->delete();

        return response()->json( [
            'message' => 'Logged out successfully'
        ] );
    }
}
