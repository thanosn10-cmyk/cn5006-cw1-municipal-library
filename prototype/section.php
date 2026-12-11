<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

// Υποστηρίζει συνδέσμους ενοτήτων της πρώτης έκδοσης.
$slug = $_GET['page'] ?? '';
show_section(is_string($slug) ? $slug : '');
