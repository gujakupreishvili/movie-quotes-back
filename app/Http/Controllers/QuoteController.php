<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Http\Requests\QuoteRequest;
use App\Http\Resources\QuoteResource;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\JsonResponse;

class QuoteController extends Controller
{
	public function store(QuoteRequest $request): JsonResponse
	{
		$data = $request->validated();
		$data['user_id'] = $request->user()->id;
		$quote = Quote::create($data);

		if ($request->hasFile('quote_image')) {
			$quote->addMedia($request->file('quote_image'))->toMediaCollection('quote_images');
		}
		return response()->json([
			'success' => __('quote.create'),
			'quote'   => $quote,
		]);
	}

	public function index(): JsonResponse
	{
		$quotes = Quote::with(['media', 'user', 'likes', 'comments.user'])
			->withCount(['likes as likes_count' => function (Builder $query) {
				$query->whereNull('deleted_at');
			},
				'comments as comments_count',
			])
			->latest()
			->get();

		return response()->json([
			'success' => __('quote.get'),
			'quotes'  => QuoteResource::collection($quotes),
		]);
	}

	public function show(int $id): JsonResponse
	{
		$quote = Quote::with(['media', 'user', 'likes'])
		->withCount(['likes as likes_count' => function (Builder $query) {
			$query->whereNull('deleted_at');
		}])
		->findOrFail($id);

		if ($quote->user_id !== auth()->id()) {
			return response()->json([
				'error' => 'Unauthorized',
			], 403);
		}

		return response()->json([
			'success' => __('quote.get'),
			'quote'   => new QuoteResource($quote),
		]);
	}

	public function update(QuoteRequest $request, Quote $quote): JsonResponse
	{
		$data = $request->validated();

		if ($quote->user_id !== auth()->id()) {
			return response()->json([
				'error' => 'Unauthorized',
			], 403);
		}
		$quote->update($data);
		if ($request->hasFile('quote_image')) {
			$quote->clearMediaCollection('quote_images');
			$quote->addMedia($request->file('quote_image'))->toMediaCollection('quote_images');
		}
		return response()->json([
			'success' => __('quote.update'),
			'quote'   => $quote,
		]);
	}

	public function destroy(int $id): JsonResponse
	{
		$quote = Quote::findOrFail($id);

		if ($quote->user_id !== auth()->id()) {
			return response()->json([
				'error' => 'Unauthorized',
			], 403);
		}

		$quote->delete();

		return response()->json([
			'success' => __('quote.remove'),
		]);
	}

	public function like(int $id): JsonResponse
	{
		$quote = Quote::findOrFail($id);
		$userId = auth()->id();

		$like = $quote->likes()
		->withTrashed()
		->where('user_id', $userId)
		->first();

		if (!$like) {
			$quote->likes()->create(['user_id' => $userId]);
		} elseif ($like->trashed()) {
			$like->restore();
		} else {
			$like->delete();
		}
		return response()->json([
			'likes_count' => $quote->likes()->whereNull('deleted_at')->count(),
		]);
	}
	public function storeComment(CommentRequest $request, int $id): JsonResponse
	{
		$quote = Quote::findOrFail($id);

		$comment = $quote->comments()->create([
			'user_id' => auth()->id(),
			'content' => $request->validated()['content'],
		]);

		$comment->load('user');

		return response()->json([
          'success' => __('quote.comment_create'),
		]);
	}
}
