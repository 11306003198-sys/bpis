 
<?php
$q = '';

if (isset($_POST['q'])) {
    $q = trim($_POST['q']);
}
?>
<form method="post" action="search.php">
    <label for="q">Student Number</label>
    <input id="q" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Search</button>
</form>

<?php if ($q !== '') : ?>
    <p>You searched for: <?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>