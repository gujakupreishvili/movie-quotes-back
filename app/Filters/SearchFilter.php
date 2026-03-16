<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\QueryBuilder\Filters\Filter;

class SearchFilter implements Filter
{
    private string $driver;
    public function __invoke(Builder $query, $searchValue, string $property): Builder
    {
        $this->driver = $query->getConnection()->getDriverName();
        $searchValue = trim((string) $searchValue);

        if (Str::startsWith($searchValue, '@')) {
            $movieTitleTerm = trim(Str::substr($searchValue, 1));

            if (empty($movieTitleTerm)) {
                return $query;
            }

            return $query->whereHas('movie', fn (Builder $movieQuery) => $this->filterByMovieTitle($movieQuery, $movieTitleTerm));
        }

        if (Str::startsWith($searchValue, '#')) {
            $quoteTextTerm = trim(Str::substr($searchValue, 1));

            if (empty($quoteTextTerm)) {
                return $query;
            }

            return $query->where(fn (Builder $quoteQuery) => $this->filterByQuoteText($quoteQuery, $quoteTextTerm));
        }

        return $query->where(function (Builder $mainQuery) use ($searchValue) {
            $mainQuery->whereHas('movie', fn (Builder $movieQuery) => $this->filterByMovieTitle($movieQuery, $searchValue))
                ->orWhere(fn (Builder $quoteQuery) => $this->filterByQuoteText($quoteQuery, $searchValue));
        });
    }

    private function filterByMovieTitle(Builder $query, string $term): Builder
    {
        $value = mb_strtolower($term);

        return $this->driver === 'sqlite'
            ? $query->whereRaw("LOWER(JSON_EXTRACT(title, '$.en')) LIKE ?", ['%'.$value.'%'])
                    ->orWhereRaw("LOWER(JSON_EXTRACT(title, '$.ka')) LIKE ?", ['%'.$value.'%'])
            : $query->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(`title`, '$.en'))) LIKE ?", ['%'.$value.'%'])
                    ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(`title`, '$.ka'))) LIKE ?", ['%'.$value.'%']);
    }

    private function filterByQuoteText(Builder $query, string $term): Builder
    {
        $value = mb_strtolower($term);

        return $this->driver === 'sqlite'
            ? $query->whereRaw("LOWER(JSON_EXTRACT(quote, '$.en')) LIKE ?", ['%'.$value.'%'])
                    ->orWhereRaw("LOWER(JSON_EXTRACT(quote, '$.ka')) LIKE ?", ['%'.$value.'%'])
            : $query->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(`quote`, '$.en'))) LIKE ?", ['%'.$value.'%'])
                    ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(`quote`, '$.ka'))) LIKE ?", ['%'.$value.'%']);
    }
}