/**
 * Welcome Page JavaScript
 * School location map initialization with Leaflet
 */

/**
 * Initialize school location map
 * Loads map with school location marker and popup
 */
document.addEventListener('DOMContentLoaded', function () {
  const mapElement = document.getElementById('school-public-map');
  if (!mapElement) return;

  const loadMap = function () {
    const leafletCss = document.createElement('link');
    leafletCss.rel = 'stylesheet';
    leafletCss.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    leafletCss.onerror = function () {
      console.error('Gagal memuat stylesheet peta Leaflet.');
    };
    document.head.appendChild(leafletCss);

    const leafletScript = document.createElement('script');
    leafletScript.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    leafletScript.async = true;
    leafletScript.onload = function () {
      const latitude = Number(window.schoolLatitude || '-3.695');
      const longitude = Number(window.schoolLongitude || '128.18');
      const schoolName = window.schoolName || 'SD Negeri Negeri Lama';
      const schoolAddress = window.schoolAddress || 'Lokasi sekolah';

      const schoolMap = L.map(mapElement, { scrollWheelZoom: false }).setView([latitude, longitude], 16);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
      }).addTo(schoolMap);

      const popupContent = document.createElement('div');
      const schoolLabel = document.createElement('strong');
      schoolLabel.textContent = schoolName;
      popupContent.appendChild(schoolLabel);
      popupContent.appendChild(document.createElement('br'));
      popupContent.appendChild(document.createTextNode(schoolAddress));

      L.marker([latitude, longitude])
        .addTo(schoolMap)
        .bindPopup(popupContent)
        .openPopup();

      setTimeout(function () {
        schoolMap.invalidateSize();
      }, 250);
    };
    leafletScript.onerror = function () {
      console.error('Gagal memuat JavaScript peta Leaflet.');
    };
    document.body.appendChild(leafletScript);
  };

  if ('IntersectionObserver' in window) {
    const mapObserver = new IntersectionObserver(function (entries) {
      if (entries.some(function (entry) { return entry.isIntersecting; })) {
        mapObserver.disconnect();
        loadMap();
      }
    }, { rootMargin: '200px 0px' });

    mapObserver.observe(mapElement);
  } else {
    loadMap();
  }
});
