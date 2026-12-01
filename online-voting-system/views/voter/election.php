<?php
/**
 * File: views/voter/election.php
 * Purpose: election details, candidate list with manifestos, live search and the voting form.
 * Data: $election, $state, $hasVoted, $canVote, $candidates, $search.
 * JavaScript (assets/js/app.js) uses the data-* attributes on #candidateSearch and the form.
 */
$id = (int) $election['election_id'];
?>
<div class="page-head">
    <h1><?= e($election['title']) ?></h1>
    <a class="btn btn-outline" href="<?= e(url('voter/elections.php')) ?>">&larr; All elections</a>
</div>

<section class="card">
    <div class="detail-grid">
        <div><span class="muted">State</span><br><?= state_badge($state) ?></div>
        <div><span class="muted">Starts</span><br><?= e(format_dt($election['start_time'])) ?></div>
        <div><span class="muted">Ends</span><br><?= e(format_dt($election['end_time'])) ?></div>
        <div><span class="muted">Your vote</span><br><?= $hasVoted ? '<span class="badge badge-voted">Recorded</span>' : 'Not yet cast' ?></div>
    </div>
    <?php if (trim((string) $election['description']) !== ''): ?>
        <p class="prose-text"><?= e($election['description']) ?></p>
    <?php endif; ?>

    <?php if ($hasVoted): ?>
        <div class="alert alert-success"><span>You have already voted in this election. Thank you!</span></div>
    <?php elseif ($state === 'upcoming'): ?>
        <div class="alert alert-info"><span>Voting opens on <?= e(format_dt($election['start_time'])) ?>.</span></div>
    <?php elseif ($state === 'ended' || $state === 'closed'): ?>
        <div class="alert alert-info"><span>Voting for this election is over.</span></div>
    <?php endif; ?>
    <?php if ($election['results_published']): ?>
        <p><a class="btn btn-primary" href="<?= e(url('voter/results.php?id=' . $id)) ?>">View published results</a></p>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Candidates</h2>

    <!-- Live search: JavaScript calls /api/candidates.php; without JavaScript this is a normal GET form. -->
    <form method="get" action="<?= e(url('voter/election.php')) ?>" id="searchForm" class="filter-form">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <label for="candidateSearch" class="sr-only">Search candidates</label>
        <input type="search" id="candidateSearch" name="search" value="<?= e($search) ?>" maxlength="100"
               placeholder="Search by name, position or manifesto..."
               data-api="<?= e(url('api/candidates.php')) ?>"
               data-election="<?= e($id) ?>"
               data-can-vote="<?= $canVote ? '1' : '0' ?>">
        <button type="submit" class="btn btn-outline btn-sm">Search</button>
    </form>
    <p id="searchStatus" class="muted small" aria-live="polite"><?= e(count($candidates)) ?> candidate(s) shown.</p>

    <?php if ($canVote): ?>
    <form method="post" action="<?= e(url('voter/vote.php')) ?>" id="voteForm">
        <?= csrf_field() ?>
        <input type="hidden" name="election_id" value="<?= e($id) ?>">
        <input type="hidden" name="candidate_id" id="candidateIdField" value="">
        <div id="candidateList" class="grid grid-2">
            <?php foreach ($candidates as $c) { require VIEW_PATH . '/partials/candidate_card.php'; } ?>
        </div>
        <p id="noCandidates" class="muted"<?= $candidates ? ' hidden' : '' ?>>No candidates match your search.</p>
        <div class="vote-bar">
            <p id="selectedInfo" class="muted">Select a candidate above, then press "Cast my vote".</p>
            <button type="submit" class="btn btn-primary btn-lg" id="voteSubmit" data-election-title="<?= e($election['title']) ?>">Cast my vote</button>
        </div>
    </form>

    <div class="modal" id="confirmModal" hidden role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-box">
            <h2 id="modalTitle">Confirm your vote</h2>
            <p>You are about to vote for <strong id="modalCandidate"></strong> in <em><?= e($election['title']) ?></em>.</p>
            <p class="muted">Your vote is final and cannot be changed.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" id="modalCancel">Go back</button>
                <button type="button" class="btn btn-primary" id="modalConfirm">Confirm vote</button>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div id="candidateList" class="grid grid-2">
            <?php $canVote = false; foreach ($candidates as $c) { require VIEW_PATH . '/partials/candidate_card.php'; } ?>
        </div>
        <p id="noCandidates" class="muted"<?= $candidates ? ' hidden' : '' ?>>No candidates match your search.</p>
    <?php endif; ?>
</section>
