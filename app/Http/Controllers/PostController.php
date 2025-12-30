<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\PostResource;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        //validation des données entrantes
         $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'published' => 'boolean'
        ]);
        //preparation du user_id (à remplacer par l'id de l'utilisateur authentifié)
        $validated['user_id'] = 1;
        //enregistrement du post
        $post = Post::create($validated);

        //retour de la ressource créée avec le code 201
        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
     //mise à jour des données du post
        $validated = $request->validate([
            'title' => 'string|max:255',
            'content' => 'string',
            'published' => 'boolean'
        ]);
        //mise à jour du post
        $post->update($validated);
        //retour de la ressource mise à jour avec le code 200
        return (new PostResource($post))
            ->response()
            ->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //suppression du post
         $post->delete();
        //retour d'une réponse JSON avec un message de succès
        return response()->json([
            'message' => 'Post supprime avec succes'
        ], 200);
    }
}
