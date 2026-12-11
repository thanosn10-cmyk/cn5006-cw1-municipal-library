'use strict';

// Οι μονάδες είναι μέτρα στο υποθετικό τοπικό σύστημα, με αφετηρία τη νοτιοδυτική γωνία.
const neighbourhood = L.latLngBounds([0, 0], [520, 900]);
const mapElement = document.getElementById('library-map');
const library = {x: Number(mapElement.dataset.x), y: Number(mapElement.dataset.y)};
const libraryPoint = [library.y, library.x]; // Στο Leaflet ο κατακόρυφος άξονας προηγείται.
const locationMap = L.map(mapElement, {
    crs: L.CRS.Simple,
    minZoom: -3,
    maxZoom: 2,
    zoomSnap: 0,
    zoomDelta: .5,
    zoomControl: false,
    scrollWheelZoom: false,
    maxBounds: neighbourhood,
    maxBoundsViscosity: 1
});

L.imageOverlay('pictures/neighbourhood.svg', neighbourhood, {
    alt: 'Το Άλσος των Πεύκων, η Πλατεία της Ελιάς και οι γύρω δρόμοι.'
}).addTo(locationMap);

L.control.zoom({
    position: 'topleft',
    zoomInTitle: 'Μεγέθυνση',
    zoomOutTitle: 'Σμίκρυνση'
}).addTo(locationMap);
L.control.scale({position: 'bottomleft', imperial: false, maxWidth: 76}).addTo(locationMap);

const north = L.control({position: 'topright'});
/**
 * Δημιουργεί την ένδειξη του βορρά όταν το Leaflet την προσθέτει στον χάρτη.
 * @returns {HTMLDivElement} Το στοιχείο που εμφανίζει την ένδειξη.
 */
north.onAdd = function () {
    const compass = L.DomUtil.create('div', 'map-north');
    compass.setAttribute('aria-label', 'Βορράς');
    compass.textContent = 'Β';
    return compass;
};
north.addTo(locationMap);

const markerIcon = L.divIcon({
    className: 'map-pin',
    iconSize: [44, 44],
    iconAnchor: [22, 39],
    popupAnchor: [0, -33],
    html: '<svg aria-hidden="true" viewBox="0 0 44 44"><path d="M22 39C19 33 8 24 8 17a14 14 0 0 1 28 0c0 7-11 16-14 22Z" fill="#4b1836" stroke="#fffdfa" stroke-width="2"/><path d="M14 12c3-.8 6-.2 8 1.4 2-1.6 5-2.2 8-1.4v10c-3-.7-6-.1-8 1.2-2-1.3-5-1.9-8-1.2z M22 13.4v9.8" fill="none" stroke="#fffdfa" stroke-width="1.4" stroke-linejoin="round"/></svg>'
});
const libraryMarker = L.marker(libraryPoint, {
    icon: markerIcon,
    title: 'Δημοτική Βιβλιοθήκη',
    alt: 'Δημοτική Βιβλιοθήκη'
}).addTo(locationMap);
libraryMarker.bindTooltip('Βιβλιοθήκη', {
    permanent: true, direction: 'top', offset: [0, -32], className: 'map-place', opacity: 1
});
libraryMarker.bindPopup(
    '<strong>Δημοτική Βιβλιοθήκη</strong><br>Είσοδος από την Πλατεία της Ελιάς.' +
    '<br><small>Από τη νοτιοδυτική γωνία του χάρτη: ' + library.x + ' μ. ανατολικά και ' + library.y + ' μ. βόρεια.</small>',
    {maxWidth: 222}
);

/**
 * Προσαρμόζει το κέντρο και την κλίμακα του χάρτη στο διαθέσιμο πλάτος.
 */
function fitNeighbourhood() {
    locationMap.setMinZoom(-3);
    const minimum = locationMap.getBoundsZoom(neighbourhood, true);
    locationMap.setMinZoom(minimum);
    const narrow = locationMap.getSize().x < 460;
    const centre = narrow ? [library.y, library.x - 52] : libraryPoint;
    locationMap.setView(centre, Math.max(minimum, narrow ? -.4 : -.18), {animate: false});
}
fitNeighbourhood();
locationMap.on('resize', fitNeighbourhood);
