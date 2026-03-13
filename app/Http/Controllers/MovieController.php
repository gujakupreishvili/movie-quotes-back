<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use App\Filters\MovieFilter;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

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
		if ($request->hasFile('poster')) {
			$movie->addMedia($request->file('poster'))->toMediaCollection('posters');
		}

		return response()->json([
			'success' => __('movie.create'),
			'movie'   => $movie->load('genres'),
		]);
	}
    public function index(): JsonResponse
    {
        $movies = QueryBuilder::for(Movie::class)
            ->allowedFilters([
                AllowedFilter::custom('search', new MovieFilter()),
            ])
            ->with(['genres'])
            ->withCount('quotes')
            ->where('user_id', auth()->id())
            ->get();

        return response()->json([
            'success' => __('movie.get'),
            'movies'  => MovieResource::collection($movies),
        ]);
    }

public function show(int $id): JsonResponse
{
    $movie = Movie::with([
        'genres',
        'quotes' => function (HasMany $query): void {
        $query->withCount(['likes', 'comments']);
    },
    ])->findOrFail($id);

    if ($movie->user_id !== auth()->id()) {
        return response()->json([
            'message' => __('movie.unauthorized')
        ], 403);
    }

    return response()->json([
        'success' => __('movie.get'),
        'movie'   => new MovieResource($movie),
    ]);
}
	public function destroy(int $id): JsonResponse
	{
		$movie = Movie::findOrFail($id);
		$movie->delete();
		return response()->json([
			'success' => __('movie.remove'),
		]);
	}

	public function update(MovieRequest $request, Movie $movie): JsonResponse
	{
		$data = $request->validated();

		$movie->update($data);

		if (isset($data['genres'])) {
			$movie->genres()->sync($data['genres']);
		}

		if ($request->hasFile('poster')) {
			$movie->clearMediaCollection('posters');
			$movie->addMedia($request->file('poster'))->toMediaCollection('posters');
		}
		return response()->json([
			'success' => __('movie.update'),
			'movie'   => $movie->load('genres'),
		]);
	}
}
