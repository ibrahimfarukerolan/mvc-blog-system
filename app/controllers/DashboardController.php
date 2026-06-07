<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Middleware.php';

class DashboardController extends Controller
{
    public function index()
    {
        Middleware::requireLogin();

        echo "<h1>Dashboard</h1>";
        echo "<p>You are logged in.</p>";
    }
}