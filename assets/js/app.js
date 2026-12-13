/**
 * Small progressive enhancements. The site works without JavaScript;
 * this file only adds convenience (menu button, confirm boxes, table labels).
 */
(function () {
    'use strict';

    // 1. Ask before dangerous actions: <form data-confirm="Are you sure?">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    // 2. New request form: show the fee and requirements of the chosen document.
    var select = document.getElementById('document-type');
    var hint = document.getElementById('type-hint');
    if (select && hint) {
        var show = function () {
            var option = select.options[select.selectedIndex];
            if (!option || !option.value) {
                hint.hidden = true;
                return;
            }
            document.getElementById('hint-fee').textContent = option.getAttribute('data-fee');
            document.getElementById('hint-req').textContent = option.getAttribute('data-requirements');
            hint.hidden = false;
        };
        select.addEventListener('change', show);
        show();
    }

    // 3. Phones/tablets: open and close the top menu.
    var toggle = document.getElementById('nav-toggle');
    var topbar = document.getElementById('topbar');
    if (toggle && topbar) {
        toggle.addEventListener('click', function () {
            var open = topbar.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        });
    }

    // 4. Small screens show each table row as a card. Copy every column heading into a
    //    data-label attribute on its cells so the CSS can print it above the value.
    document.querySelectorAll('.table-wrap table').forEach(function (table) {
        var heads = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) {
            return th.textContent.trim();
        });
        table.querySelectorAll('tbody tr').forEach(function (row) {
            Array.prototype.forEach.call(row.children, function (cell, i) {
                cell.setAttribute('data-label', heads[i] || '');
            });
        });
    });
})();
