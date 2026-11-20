<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\Report;

class HomeController
{
    public function index(): void
    {
        $stats = Report::getStats();
        $recentReports = Report::getRecent(6);
        $categories = Category::getAll();

        echo View::render('public.home', [
            'stats'         => $stats,
            'recentReports' => $recentReports,
            'categories'    => $categories,
            'pageTitle'     => 'Temukan Barang Hilang, Kembalikan Barang Temuan Kampus',
        ]);
    }
}
