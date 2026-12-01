<?php
/**
 * File: views/admin/voters.php
 * Purpose: list registered voters. Data: $voters, $search.
 */
?>
<div class="page-head">
    <h1>Registered voters</h1>
    <span class="muted"><?= e(count($voters)) ?> voter(s)</span>
</div>

<section class="card">
    <form method="get" action="<?= e(url('admin/voters.php')) ?>" class="filter-form">
        <label for="search">Search</label>
        <input type="search" id="search" name="search" value="<?= e($search) ?>" maxlength="100" placeholder="Name or email">
        <button type="submit" class="btn btn-outline btn-sm">Search</button>
    </form>

<?php if (!$voters): ?>
    <p class="muted">No voters found.</p>
<?php else: ?>
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Registered</th><th class="num">Elections voted in</th></tr></thead>
        <tbody>
        <?php foreach ($voters as $v): ?>
            <tr>
                <td data-label="#"><?= e((int) $v['user_id']) ?></td>
                <td data-label="Name"><?= e($v['username']) ?></td>
                <td data-label="Email"><?= e($v['email']) ?></td>
                <td data-label="Registered"><?= e(format_dt($v['created_at'])) ?></td>
                <td data-label="Elections voted in" class="num"><?= e((int) $v['elections_voted']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
</section>
