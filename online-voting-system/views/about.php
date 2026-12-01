<?php
/**
 * File: views/about.php
 * Purpose: public "About the system" page.
 */
?>
<section class="card prose">
    <h1>About the Online Voting System</h1>
    <p>This system lets an organisation run elections online. Administrators create elections, register candidates and monitor voting. Registered voters log in, read candidate manifestos and cast exactly one vote per election.</p>

    <h2>How it works</h2>
    <ol>
        <li>The administrator creates an election and adds candidates.</li>
        <li>The administrator activates the election. Voting is only possible between its start and end times.</li>
        <li>Registered voters choose a candidate and confirm their vote.</li>
        <li>When voting ends the system counts the votes automatically.</li>
        <li>The administrator publishes the results for voters to see.</li>
    </ol>

    <h2>Security and privacy</h2>
    <ul>
        <li>Passwords are stored as one-way hashes, never as plain text.</li>
        <li>Every form is protected against cross-site request forgery.</li>
        <li>Each voter can vote once per election, enforced by the database.</li>
        <li>Ballot secrecy: no page shows which candidate a particular voter chose.</li>
    </ul>

    <h2>Built with</h2>
    <p>Core PHP, MySQL (PDO), HTML5, CSS3 and vanilla JavaScript. No frameworks or external libraries.</p>
</section>
