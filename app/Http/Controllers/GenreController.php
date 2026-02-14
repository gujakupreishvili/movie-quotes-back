<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenreRequest;
use App\Http\Resources\GenreResource;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
	public function store(GenreRequest $request): JsonResponse
	{
		$data = $request->validated();
		$genre = Genre::create($data);
		return response()->json([
			'success' => __('genre.create'),
			'genre'   => $genre,
		]);
	}

	public function index(): JsonResponse
	{
		$genres = Genre::all();

		return response()->json([
			'success' => __('genre.get'),
			'genres'  => GenreResource::collection($genres),
		]);
	}
}
