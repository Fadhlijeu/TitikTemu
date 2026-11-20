<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;

class BrowseController
{
    public function index(): void
    {
        $filters = [
            'q'           => Request::get('q', ''),
            'type'        => Request::get('type', ''),
            'category_id' => Request::get('category', ''),
            'location_id' => Request::get('location', ''),
            'color'       => Request::get('color', ''),
            'status'      => Request::get('status', ''),
            'sort'        => Request::get('sort', 'latest'),
            'date_from'   => Request::get('date_from', ''),
            'date_to'     => Request::get('date_to', ''),
        ];

        $page = max(1, (int)Request::get('page', 1));
        $perPage = 12;

        $results = Report::search($filters, $page, $perPage);
        $categories = Category::getAll();
        $locations = Location::getAll();

        echo View::render('public.browse', [
            'results'    => $results,
            'filters'    => $filters,
            'categories' => $categories,
            'locations'  => $locations,
            'pageTitle'  => 'Katalog Barang Hilang & Temuan',
        ]);
    }
}
