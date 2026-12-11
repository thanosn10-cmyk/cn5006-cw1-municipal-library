<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

$view = $_GET['view'] ?? '';
if ($view === '') {
    show_section('issue-loans');
} elseif ($view === 'returns') {
    show_section('returns');
} else {
    show_section('');
}
