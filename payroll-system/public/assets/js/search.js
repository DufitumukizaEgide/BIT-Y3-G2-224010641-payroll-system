/* Live employee search using Fetch against the JSON API. */
(function () {
    'use strict';

    var input = document.getElementById('live-search');
    var tbody = document.getElementById('employee-rows');
    if (!input || !tbody) { return; }

    var status = document.getElementById('search-status');
    var original = tbody.innerHTML;
    var timer = null;
    var controller = null;

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(run, 300);
    });

    function pager() { return document.getElementById('pager'); }

    function cell(tr, label, text) {
        var td = document.createElement('td');
        td.setAttribute('data-label', label);
        td.textContent = text;           // textContent: never interpreted as HTML
        tr.appendChild(td);
        return td;
    }

    function render(rows) {
        tbody.replaceChildren();
        if (!rows.length) {
            var empty = document.createElement('tr');
            var td = document.createElement('td');
            td.colSpan = 6;
            td.className = 'muted';
            td.textContent = 'No employees match your search.';
            empty.appendChild(td);
            tbody.appendChild(empty);
            return;
        }
        rows.forEach(function (r) {
            var tr = document.createElement('tr');
            cell(tr, 'Staff no.', r.staff_no);
            cell(tr, 'Name', r.full_name);
            cell(tr, 'Position', r.position);
            cell(tr, 'Department', r.department);
            cell(tr, 'Hired', r.hire_date);
            var actions = cell(tr, 'Actions', '');
            actions.className = 'actions';
            [['View', r.show_url], ['Edit', r.edit_url]].forEach(function (l) {
                var a = document.createElement('a');
                a.href = l[1];
                a.textContent = l[0];
                actions.appendChild(a);
            });
            tbody.appendChild(tr);
        });
    }

    async function run() {
        var q = input.value.trim();
        var p = pager();
        if (q === '') {
            tbody.innerHTML = original;
            if (p) { p.hidden = false; }
            status.textContent = '';
            return;
        }
        if (controller) { controller.abort(); }
        controller = new AbortController();
        status.textContent = 'Searching...';
        try {
            var res = await fetch(input.getAttribute('data-endpoint') + '&q=' + encodeURIComponent(q), {
                headers: { 'Accept': 'application/json', 'X-CSRF-Token': window.Payroll.csrfToken() },
                credentials: 'same-origin',
                signal: controller.signal
            });
            var json = await res.json();
            if (!res.ok || !json.ok) { throw new Error(json.error || ('HTTP ' + res.status)); }
            render(json.data);
            if (p) { p.hidden = true; }
            status.textContent = json.count + ' result' + (json.count === 1 ? '' : 's');
        } catch (err) {
            if (err.name === 'AbortError') { return; }
            status.textContent = 'Search failed: ' + err.message;
        }
    }
})();
