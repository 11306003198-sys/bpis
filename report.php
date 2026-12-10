<?php
// report.php — a small SIRMS report, filled in by public/js/report.js (Week 11).
require_once __DIR__ . '/includes/require_staff.php';
$pageTitle = 'Report';
include __DIR__ . '/includes/header.php';
?>
<h1>SIRMS report</h1>
<p>Total students: <strong id="total">...</strong></p>

<h2>Students by programme</h2>
<div id="by-programme" class="chart"></div>

<h2>Corrections by status</h2>
<div id="by-status" class="chart"></div>

<p>
    <button type="button" id="refresh">Refresh</button>
    <span id="message" class="hint"></span>
</p>

<script src="public/js/report.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
