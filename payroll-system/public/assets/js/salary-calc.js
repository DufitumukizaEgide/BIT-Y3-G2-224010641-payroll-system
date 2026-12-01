/* Live net pay preview on the salary form (the server recalculates on save). */
(function () {
    'use strict';

    var out = document.getElementById('net-preview');
    var basic = document.getElementById('basic_salary');
    var allow = document.getElementById('allowances');
    var deduct = document.getElementById('deductions');
    if (!out || !basic || !allow || !deduct) { return; }

    function cents(el) {
        var v = parseFloat(el.value);
        return isNaN(v) ? 0 : Math.round(v * 100);
    }

    function update() {
        var net = (cents(basic) + cents(allow) - cents(deduct)) / 100;
        out.textContent = net.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        out.style.color = net < 0 ? '#b42318' : '';
    }

    [basic, allow, deduct].forEach(function (el) { el.addEventListener('input', update); });
    update();
})();
