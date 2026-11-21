import React from 'react';
import { createRoot } from 'react-dom/client';
import PortfolioFoldersShowcase from './components/PortfolioFoldersShowcase';

export function initPortfolioFolders(): void {
  const rootElement = document.getElementById('portfolio-folders-root');
  if (rootElement && !rootElement.dataset.mounted) {
    rootElement.dataset.mounted = 'true';
    let projects: any[] = [];
    try {
      const raw = rootElement.getAttribute('data-projects');
      if (raw) {
        projects = typeof raw === 'string' ? JSON.parse(raw) : raw;
      }
    } catch (e) {
      console.warn('Menggunakan fallback data proyek lokal:', e);
    }
    const root = createRoot(rootElement);
    root.render(<PortfolioFoldersShowcase projects={projects} />);
  }
}
