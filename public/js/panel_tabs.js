(function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var tabSelector = '.nf-tabs a, .m-tabs a, .cl-tabs a';
    var contentSelector = '.nf-panel-grid > section, .m-panel-body, .cl-wrap > .cl-card, .cl-wrap > .cl-alert';
    document.querySelectorAll(tabSelector).forEach(function (link) {
        link.addEventListener('click', function (ev) {
            if (reduce || ev.defaultPrevented || ev.button !== 0 || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.altKey) {
                return;
            }
            var href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#' || link.getAttribute('target') === '_blank') {
                return;
            }
            if (link.classList.contains('active')) {
                ev.preventDefault();
                return;
            }
            ev.preventDefault();
            document.querySelectorAll(contentSelector).forEach(function (el) {
                el.classList.add('nw-tab-leave');
            });
            setTimeout(function () { window.location.href = href; }, 160);
        });
    });
})();
