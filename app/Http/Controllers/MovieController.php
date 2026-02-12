<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Http\JsonResponse;

class MovieController extends Controller
{
	public function store(MovieRequest $request): JsonResponse
	{
		$data = $request->validated();
		$data['user_id'] = $request->user()->id;
		$movie = Movie::create($data);
		if (isset($data['genres'])) {
			$movie->genres()->sync($data['genres']);
		}

		return response()->json([
			'success' => true,
			'movie'   => $movie->load('genres'),
		]);
	}

	public function index(): JsonResponse
	{
		$user = auth()->user();
		$movies = Movie::where('user_id', $user->id)
					   ->with(['genres'])
					   ->get();

		return response()->json([
			'success' => true,
			'movies'  => MovieResource::collection($movies),
		]);
	}
}
