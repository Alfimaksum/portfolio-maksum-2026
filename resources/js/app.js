import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import { initReactComponents } from './bootstrap';

/**
 * Main Frontend Application Entry Point
 * Inisialisasi Alpine.js (beserta plugin Intersect) dan komponen interaktif React
 */
window.Alpine = Alpine;
Alpine.plugin(intersect);

const bootstrapFrontend = () => {
  Alpine.start();
  initReactComponents();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootstrapFrontend);
} else {
  bootstrapFrontend();
}
