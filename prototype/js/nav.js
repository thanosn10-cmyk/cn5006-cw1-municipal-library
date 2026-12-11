'use strict';

const sectionLinks = document.querySelectorAll('.library-nav a');

/**
 * Ενημερώνει το aria-current στο μενού ώστε να ανακοινώνεται η ενεργή ενότητα.
 */
function markCurrentSection() {
    for (const link of sectionLinks) {
        if (link.hash && location.hash === link.hash && document.getElementById(link.hash.slice(1))) {
            link.setAttribute('aria-current', 'location');
        } else {
            link.removeAttribute('aria-current');
        }
    }
}
window.addEventListener('hashchange', markCurrentSection);
markCurrentSection();
