<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class MovieFilter implements Filter
{
    public function __invoke(Builder $query, mixed $searchValue, string $property): Builder
    {
        $searchValue = mb_strtolower(trim((string) $searchValue));

        if (empty($searchValue)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($searchValue) {
            $q->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(`title`, '$.ka'))) LIKE ?", ['%'.$searchValue.'%'])
              ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(`title`, '$.en'))) LIKE ?", ['%'.$searchValue.'%']);
        });
    }
}