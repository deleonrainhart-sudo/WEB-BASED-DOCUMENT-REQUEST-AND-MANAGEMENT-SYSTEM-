/**
 * Small progressive enhancements. The site works without JavaScript;
 * this file only adds convenience.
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
})();
