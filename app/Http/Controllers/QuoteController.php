<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteRequest;
use App\Http\Resources\QuoteResource;
use App\Models\Quote;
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
		$quotes = Quote::with(['media', 'user'])->latest()->get();

		return response()->json([
			'success' => __('quote.get'),
			'quotes'  => QuoteResource::collection($quotes),
		]);
	}

	public function show(int $id): JsonResponse
	{
		$quote = Quote::with(['media', 'user'])->findOrFail($id);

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
}
