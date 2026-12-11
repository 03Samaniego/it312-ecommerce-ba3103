<?php

namespace App\Modules\Search\Http\Controllers;

use App\Contracts\SearchServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request, SearchServiceInterface $search)
    {
        $rules = [
            'q' => ['nullable', 'string', 'max:255'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'decimal:0,2', 'max:99999999.99'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'decimal:0,2', 'max:99999999.99'],
        ];
        if ($request->filled('min_price')) {
            $rules['max_price'][] = 'gte:min_price';
        }

        $validated = $request->validate($rules, [
            'max_price.gte' => 'The maximum price must be at least the minimum price.',
        ]);
        $query = trim($validated['q'] ?? '');
        $filters = [
            'min_price' => $validated['min_price'] ?? null,
            'max_price' => $validated['max_price'] ?? null,
        ];

        $products = $search->search($query, $filters);

        return view('search::index', compact('products', 'query', 'filters'));
    }
}
