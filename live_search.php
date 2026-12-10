<?php
// live_search.php — search as you type, no page reload (Week 11). Staff only.
require_once __DIR__ . '/includes/require_staff.php';
$pageTitle = 'Live search';
include __DIR__ . '/includes/header.php';
?>
<h1>Live search</h1>

<label for="q">Type a student number or part of a name</label>
<input type="search" id="q" autocomplete="off">

<p id="message" class="hint">Start typing to search.</p>

<table>
    <thead>
        <tr><th>Number</th><th>Full name</th></tr>
    </thead>
    <tbody id="results"></tbody>
</table>

<script src="public/js/live_search.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
