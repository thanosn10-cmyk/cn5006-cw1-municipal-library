<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$view = $_GET['view'] ?? '';
if ($view === '') {
    show_section('loans');
} elseif ($view === 'history') {
    show_section('history');
} else {
    show_section('');
}
