/* =====================================================================
   File: public/assets/js/app.js
   Purpose: vanilla JavaScript for the Online Voting System.
     1. Mobile navigation toggle
     2. Dismissible alerts
     3. Confirmation dialogs for dangerous forms (data-confirm)
     4. Client-side form validation (data-validate)  -- convenience only,
        the PHP server validates everything again
     5. Auto-submit selects (data-autosubmit)
     6. Voting page: live candidate search with Fetch API + confirm modal
   Loaded by: views/layouts/footer.php on every page.
   ===================================================================== */
(function () {
    'use strict';

    /* ---------- 1. Mobile navigation ---------- */
    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var open = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- 2. Dismissible alerts ---------- */
    document.addEventListener('click', function (event) {
        var close = event.target.closest('.alert-close');
        if (close) {
            var alertBox = close.closest('.alert');
            if (alertBox) { alertBox.remove(); }
        }
    });

    /* ---------- 3. Confirm before submitting (delete, close, publish ...) ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    /* ---------- 5. Auto-submit selects ---------- */
    document.querySelectorAll('select[data-autosubmit]').forEach(function (select) {
        select.addEventListener('change', function () { select.form.submit(); });
    });

    /* ---------- 4. Client-side form validation ---------- */
    function errorBox(form, field) {
        return form.querySelector('[data-error-for="' + field.name + '"]');
    }

    function showError(form, field, message) {
        field.classList.add('invalid');
        var box = errorBox(form, field);
        if (box) { box.textContent = message; }
    }

    function clearError(form, field) {
        field.classList.remove('invalid');
        var box = errorBox(form, field);
        if (box) { box.textContent = ''; }
    }

    /** Returns an error message for one field, or '' when it is valid. */
    function fieldMessage(form, field) {
        var value = field.value.trim();
        var label = (form.querySelector('label[for="' + field.id + '"]') || {}).textContent || 'This field';
        label = label.replace(/\(optional\)/i, '').trim();

        if (field.hasAttribute('required') && value === '') {
            return label + ' is required.';
        }
        if (value === '') { return ''; }

        if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return 'Please enter a valid email address.';
        }
        var min = parseInt(field.getAttribute('minlength'), 10);
        if (!isNaN(min) && value.length < min) {
            return label + ' must be at least ' + min + ' characters.';
        }
        var max = parseInt(field.getAttribute('maxlength'), 10);
        if (!isNaN(max) && field.value.length > max) {
            return label + ' must be at most ' + max + ' characters.';
        }
        if (field.hasAttribute('data-password-rule') && !(/[A-Za-z]/.test(field.value) && /\d/.test(field.value))) {
            return 'Password must contain at least one letter and one number.';
        }
        var matchId = field.getAttribute('data-match');
        if (matchId) {
            var other = form.querySelector('#' + matchId);
            if (other && other.value !== field.value) { return 'The two passwords do not match.'; }
        }
        var afterId = field.getAttribute('data-after');
        if (afterId) {
            var start = form.querySelector('#' + afterId);
            if (start && start.value && field.value && new Date(field.value) <= new Date(start.value)) {
                return 'The end time must be after the start time.';
            }
        }
        return '';
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        var fields = form.querySelectorAll('input[name]:not([type="hidden"]):not(:disabled), select[name], textarea[name]');

        form.addEventListener('submit', function (event) {
            var firstBad = null;
            fields.forEach(function (field) {
                var message = fieldMessage(form, field);
                if (message) {
                    showError(form, field, message);
                    if (!firstBad) { firstBad = field; }
                } else {
                    clearError(form, field);
                }
            });
            if (firstBad) {
                event.preventDefault();
                firstBad.focus();
            }
        });

        // Clear the error as soon as the user fixes the field.
        fields.forEach(function (field) {
            field.addEventListener('input', function () {
                if (field.classList.contains('invalid') && !fieldMessage(form, field)) {
                    clearError(form, field);
                }
            });
        });
    });

    /* ---------- 6. Voting page ---------- */
    var searchInput = document.getElementById('candidateSearch');
    var list = document.getElementById('candidateList');
    if (!searchInput || !list) { return; }

    var apiUrl = searchInput.getAttribute('data-api');
    var electionId = searchInput.getAttribute('data-election');
    var canVote = searchInput.getAttribute('data-can-vote') === '1';
    var status = document.getElementById('searchStatus');
    var noResults = document.getElementById('noCandidates');
    var voteForm = document.getElementById('voteForm');
    var idField = document.getElementById('candidateIdField');
    var selectedInfo = document.getElementById('selectedInfo');
    var selectedId = '';
    var selectedName = '';
    var timer = null;
    var requestCounter = 0;

    /** Build one candidate card with DOM methods (textContent => no XSS from candidate data). */
    function buildCard(candidate) {
        var card = document.createElement('article');
        card.className = 'candidate-card';
        card.setAttribute('data-id', candidate.candidate_id);

        var name = document.createElement('h3');
        name.textContent = candidate.full_name;
        var position = document.createElement('p');
        position.className = 'candidate-position';
        position.textContent = candidate.position;
        var manifesto = document.createElement('p');
        manifesto.className = 'manifesto';
        manifesto.textContent = candidate.manifesto && candidate.manifesto.trim() !== ''
            ? candidate.manifesto : 'No manifesto provided.';

        card.appendChild(name);
        card.appendChild(position);
        card.appendChild(manifesto);

        if (canVote) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline select-btn';
            button.setAttribute('data-id', candidate.candidate_id);
            button.setAttribute('data-name', candidate.full_name);
            button.textContent = 'Select';
            card.appendChild(button);
        }
        if (String(candidate.candidate_id) === String(selectedId)) {
            card.classList.add('selected');
        }
        return card;
    }

    function render(candidates) {
        list.innerHTML = '';
        candidates.forEach(function (c) { list.appendChild(buildCard(c)); });
        if (noResults) { noResults.hidden = candidates.length > 0; }
        status.textContent = candidates.length + ' candidate(s) shown.';
        markSelected();
    }

    function markSelected() {
        list.querySelectorAll('.candidate-card').forEach(function (card) {
            var isSel = card.getAttribute('data-id') === String(selectedId);
            card.classList.toggle('selected', isSel);
            var btn = card.querySelector('.select-btn');
            if (btn) { btn.textContent = isSel ? 'Selected ✓' : 'Select'; }
        });
    }

    /** Fetch API call to the JSON endpoint. */
    function searchCandidates() {
        var term = searchInput.value.trim();
        var myRequest = ++requestCounter;
        status.textContent = 'Searching...';

        var query = '?election_id=' + encodeURIComponent(electionId) + '&search=' + encodeURIComponent(term);
        fetch(apiUrl + query, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (response) {
                return response.json().then(function (body) { return { ok: response.ok, body: body }; });
            })
            .then(function (result) {
                if (myRequest !== requestCounter) { return; }          // ignore outdated responses
                if (!result.ok || !result.body.success) {
                    throw new Error(result.body.error || 'Search failed.');
                }
                render(result.body.data);
            })
            .catch(function (error) {
                if (myRequest !== requestCounter) { return; }
                status.textContent = 'Error: ' + error.message;
            });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(searchCandidates, 300);                      // debounce typing
    });

    // Pressing Enter / the Search button: use the live search instead of reloading the page.
    var searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function (event) {
            event.preventDefault();
            clearTimeout(timer);
            searchCandidates();
        });
    }

    if (!voteForm) { return; }

    // Choose a candidate (event delegation so it also works for cards created by the search).
    list.addEventListener('click', function (event) {
        var button = event.target.closest('.select-btn');
        if (!button) { return; }
        selectedId = button.getAttribute('data-id');
        selectedName = button.getAttribute('data-name');
        idField.value = selectedId;
        selectedInfo.textContent = 'Selected: ' + selectedName;
        markSelected();
    });

    // Confirmation modal before the vote is sent.
    var modal = document.getElementById('confirmModal');
    var modalName = document.getElementById('modalCandidate');
    var confirmed = false;

    voteForm.addEventListener('submit', function (event) {
        if (confirmed) { return; }                                     // second submit, after "Confirm vote"
        event.preventDefault();
        if (!idField.value) {
            selectedInfo.textContent = 'Please select a candidate first.';
            selectedInfo.style.color = '#b42318';
            return;
        }
        modalName.textContent = selectedName;
        modal.hidden = false;
        document.getElementById('modalConfirm').focus();
    });

    document.getElementById('modalCancel').addEventListener('click', function () { modal.hidden = true; });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') { modal.hidden = true; }
    });
    document.getElementById('modalConfirm').addEventListener('click', function () {
        confirmed = true;
        this.disabled = true;                                          // prevent double clicks
        voteForm.submit();
    });
})();
