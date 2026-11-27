<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\Report;
use App\Models\StatusHistory;

class HomeController
{
    public function index(): void
    {
        $stats = Report::getStats();
        $recentReports = Report::getRecent(8);
        $categories = Category::getAll();
        $recentActivities = StatusHistory::getRecentPublic(5);

        echo View::render('public.home', [
            'stats'            => $stats,
            'recentReports'    => $recentReports,
            'categories'       => $categories,
            'recentActivities' => $recentActivities,
            'pageTitle'        => 'TitikTemu — Sistem Rekonsiliasi & Lost and Found Kampus',
        ]);
    }
}
