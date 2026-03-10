<?php

namespace App\Http\Controllers;

use App\Events\QuoteCommented;
use App\Events\QuoteLiked;
use App\Filters\SearchFilter;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\QuoteRequest;
use App\Http\Resources\MovieSearchResource;
use App\Http\Resources\QuoteResource;
use App\Http\Resources\QuoteSearchResource;
use App\Models\Movie;
use App\Models\Quote;
use App\Notifications\QuoteCommentedNotification;
use App\Notifications\QuoteLikedNotification;
use Illuminate\Database\Eloquent\Builder;
use Pest\Support\Str;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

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

    public function index(Request $request): JsonResponse
    {
        $quotes = QueryBuilder::for(Quote::class)
            ->allowedFilters([
                AllowedFilter::custom('search', new SearchFilter()),
            ])
            ->with(['media', 'user', 'likes', 'comments.user', 'movie'])
            ->withCount(['likes as likes_count' => fn (Builder $q) => $q->whereNull('deleted_at'), 'comments as comments_count'])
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
		$user = auth()->user();

		$like = $quote->likes()
		->withTrashed()
		->where('user_id', $userId)
		->first();

		$isNewLike = false;

		if (!$like) {
			$quote->likes()->create(['user_id' => $userId]);
			$isNewLike = true;
		} elseif ($like->trashed()) {
			$like->restore();
			$isNewLike = true;
		} else {
			$like->delete();
		}

		if ($isNewLike && $quote->user_id !== $userId) {
			{
				$quote->user->notify(new QuoteLikedNotification($quote, $user));
				event(new QuoteLiked($quote->user_id, [
					'message'  => $user->name . ' liked your quote',
					'user'     => [
						'name'   => $user->name,
						'avatar' => $user->avatar,
					],
					'quote_id' => $quote->id,
				]));
			}
		}
		return response()->json([
			'likes_count' => $quote->likes()->whereNull('deleted_at')->count(),
		]);
	}

	public function storeComment(CommentRequest $request, int $id): JsonResponse
	{
		$quote = Quote::findOrFail($id);
		$user = auth()->user();

		$comment = $quote->comments()->create([
			'user_id' => auth()->id(),
			'content' => $request->validated()['content'],
		]);

		if ($quote->user_id !== auth()->id()) {
			$quote->user->notify(new QuoteCommentedNotification($quote, $user));
			event(new QuoteCommented($quote->user_id, [
				'message'  => $user->name . ' commented on your quote',
				'user'     => [
					'name'   => $user->name,
					'avatar' => $user->avatar,
				],
				'quote_id' => $quote->id,
				'comment'  => $comment->content,
			]));
		}

		return response()->json([
			'success' => __('quote.comment_create'),
		]);
	}
}
