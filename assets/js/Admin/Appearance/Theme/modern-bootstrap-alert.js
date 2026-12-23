/**
 * Dismiss handler for the Bootstrap Basic modern Bootstrap 3 admin alert.
 */
(function () {
    'use strict';

    if (typeof bootstrapBasicModernBootstrapAlert === 'undefined') {
        return;
    }

    document.addEventListener('click', function (event) {
        if (!event.target || typeof event.target.closest !== 'function') {
            return;
        }

        var selector = '#' + bootstrapBasicModernBootstrapAlert.noticeId + ' .notice-dismiss';
        var button = event.target.closest(selector);
        if (!button) {
            return;
        }

        var body = new URLSearchParams();
        body.append('action', bootstrapBasicModernBootstrapAlert.action);
        body.append('nonce', bootstrapBasicModernBootstrapAlert.nonce);

        fetch(bootstrapBasicModernBootstrapAlert.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            keepalive: true,
            body: body
        });
    });
})();
