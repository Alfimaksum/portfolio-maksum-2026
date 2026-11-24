import { initReactComponents } from './bootstrap';

/**
 * Main Frontend Application Entry Point
 * Inisialisasi komponen interaktif React dan micro-interactions
 */
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initReactComponents);
} else {
  initReactComponents();
}
