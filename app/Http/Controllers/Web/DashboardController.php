<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected ApiService $api)
    {
    }

    public function __invoke(): View|RedirectResponse
    {
        $stats = ['publishers' => 0, 'authors' => 0, 'books' => 0];

        $publishers = $this->api->get('publishers', ['per_page' => 1]);
        if ($redirect = $this->api->redirectIfUnauthorized($publishers)) {
            return $redirect;
        }
        if ($publishers['status'] && isset($publishers['data']['total'])) {
            $stats['publishers'] = $publishers['data']['total'];
        }

        $authors = $this->api->get('authors', ['per_page' => 1]);
        if ($redirect = $this->api->redirectIfUnauthorized($authors)) {
            return $redirect;
        }
        if ($authors['status'] && isset($authors['data']['total'])) {
            $stats['authors'] = $authors['data']['total'];
        }

        $books = $this->api->get('books', ['per_page' => 1]);
        if ($redirect = $this->api->redirectIfUnauthorized($books)) {
            return $redirect;
        }
        if ($books['status'] && isset($books['data']['total'])) {
            $stats['books'] = $books['data']['total'];
        }

        return view('dashboard', compact('stats'));
    }
}
