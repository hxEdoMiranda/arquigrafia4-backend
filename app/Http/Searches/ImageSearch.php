<?php

namespace App\Http\Searches;

use App\Models\VRACore\VRACImage;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ImageSearch
{
    static function build(Request $request)
    {
        $builder = VRACImage::with([
            'subjects',
            'dates',
            'titles',
        ]);

        if ($request->boolean('random', true)) {
            $builder->inRandomOrder();
        }

        if ($request->filled('textSearch')) {
            $text = '%' . $request->string('textSearch') . '%';
            $builder->where(function (Builder $query) use ($text) {
                $query->whereRelation('titles', 'label', 'like', $text)
                    ->orWhereRelation('subjects', 'term', 'like', $text);
            });
        }

        return $builder;
    }
}
