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
            'scope'       => 'public',
            'q'           => trim((string)Request::get('q', '')),
            'type'        => trim((string)Request::get('type', '')),
            'category_id' => trim((string)Request::get('category', '')),
            'location_id' => trim((string)Request::get('location', '')),
            'building'    => trim((string)Request::get('building', '')),
            'color'       => trim((string)Request::get('color', '')),
            'status'      => trim((string)Request::get('status', '')),
            'sort'        => trim((string)Request::get('sort', 'latest')),
            'date_from'   => trim((string)Request::get('date_from', '')),
            'date_to'     => trim((string)Request::get('date_to', '')),
        ];

        $page = max(1, (int)Request::get('page', 1));
        $perPage = 12;

        $results = Report::search($filters, $page, $perPage);
        $categories = Category::getAll();
        $locations = Location::getAll();
        $buildings = Location::getDistinctBuildings();

        echo View::render('public.browse', [
            'reports'    => $results['items'],
            'pagination' => $results,
            'results'    => $results,
            'filters'    => $filters,
            'categories' => $categories,
            'locations'  => $locations,
            'buildings'  => $buildings,
            'pageTitle'  => 'Katalog Barang Hilang & Temuan — TitikTemu',
        ]);
    }
}
