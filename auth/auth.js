// Small enhancements for the sign-in and sign-up pages. The forms work without it.
(function () {
    // Show / hide password.
    document.querySelectorAll('.toggle-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('aria-controls'));
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    // Sign in: demo account chips fill the form.
    document.querySelectorAll('.chip[data-email]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            document.getElementById('email').value = chip.dataset.email;
            document.getElementById('password').value = chip.dataset.pass;
            document.querySelectorAll('.chip').forEach(function (c) { c.classList.toggle('active', c === chip); });
            document.querySelector('form .btn-primary').focus();
        });
    });

    // Sign up: side panel and approval note follow the chosen role.
    var roleInputs = document.querySelectorAll('input[name="role"]');
    roleInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            document.querySelectorAll('.perk-panel').forEach(function (p) {
                p.hidden = p.dataset.for !== input.value;
            });
            var note = document.getElementById('approval-note');
            if (note) note.hidden = input.value === 'seeker';
        });
    });

    // Sign up: live password checklist. Same rules as signup-controller.php.
    var pw = document.getElementById('password');
    var confirm = document.getElementById('confirm_password');
    var bar = document.getElementById('meter-bar');
    if (!pw || !confirm || !bar) return;

    var rules = {
        len: function (v) { return v.length >= 8; },
        upper: function (v) { return /[A-Z]/.test(v); },
        lower: function (v) { return /[a-z]/.test(v); },
        num: function (v) { return /[0-9]/.test(v); },
        sym: function (v) { return /[\W_]/.test(v); }
    };
    var colors = ['#f87171', '#f87171', '#fb923c', '#facc15', '#a3e635', '#4ade80'];

    function update() {
        var v = pw.value, passed = 0;
        Object.keys(rules).forEach(function (key) {
            var ok = rules[key](v);
            if (ok) passed++;
            document.querySelector('[data-rule="' + key + '"]').classList.toggle('ok', ok);
        });
        bar.style.width = (passed / 5 * 100) + '%';
        bar.style.background = colors[passed];

        var match = document.getElementById('match');
        if (!confirm.value) {
            match.textContent = '';
            match.className = 'match';
        } else if (confirm.value === v) {
            match.textContent = 'Passwords match';
            match.className = 'match ok';
        } else {
            match.textContent = "Passwords don't match yet";
            match.className = 'match bad';
        }
    }
    pw.addEventListener('input', update);
    confirm.addEventListener('input', update);
})();
