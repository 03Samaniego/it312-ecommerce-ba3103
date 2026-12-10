<?php

namespace App\Modules\Search\Http\Controllers;

use App\Contracts\SearchServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request, SearchServiceInterface $search)
    {
        $query = trim((string) $request->query('q', ''));

        // TODO (Search team): validate and pass the remaining filter inputs
        $filters = $request->validate([
            'sort' => ['nullable', 'string', 'in:price_asc,price_desc,newest'],
        ]);

        $products = $search->search($query, $filters);

        return view('search::index', compact('products', 'query', 'filters'));
    }
}
