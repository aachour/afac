/**
 * Button click tracking (Meta Pixel + Google Analytics).
 *
 * Any element with data-track is tracked on click:
 *  - always:            fbq('trackCustom', 'ButtonClick', {...})
 *  - if data-fb-event:  fbq('track', <event>, {...})
 *  - if gtag exists:    gtag('event', 'button_click', {...})
 *
 * Attributes read: data-label, data-section, data-fb-event.
 */
(function () {
    document.addEventListener('click', function (e) {
        var el = e.target.closest ? e.target.closest('[data-track]') : null;
        if (!el) return;

        var params = {
            label: el.getAttribute('data-label') || (el.textContent || '').trim(),
            section: el.getAttribute('data-section') || '',
            page: window.location.pathname,
            url: el.getAttribute('href') || ''
        };
        var fbEvent = el.getAttribute('data-fb-event');

        try {
            if (typeof window.fbq === 'function') {
                window.fbq('trackCustom', 'ButtonClick', params);
                if (fbEvent) {
                    window.fbq('track', fbEvent, params);
                }
            }
        } catch (err) { /* never block the click */ }

        try {
            if (typeof window.gtag === 'function') {
                window.gtag('event', 'button_click', {
                    button_label: params.label,
                    section_id: params.section,
                    link_url: params.url,
                    fb_event: fbEvent || ''
                });
            }
        } catch (err) { /* never block the click */ }
    }, true);
})();
