import React from 'react';
import { createRoot } from 'react-dom/client';
import PortfolioFoldersShowcase from './components/PortfolioFoldersShowcase';
import SkillsIconFolders from './components/SkillsIconFolders';

export function initPortfolioFolders(): void {
  const rootElement = document.getElementById('portfolio-folders-root');
  if (rootElement && !rootElement.dataset.mounted) {
    rootElement.dataset.mounted = 'true';
    let projects: any[] = [];
    let profile: any = null;
    try {
      const rawProjects = rootElement.getAttribute('data-projects');
      if (rawProjects) {
        projects = typeof rawProjects === 'string' ? JSON.parse(rawProjects) : rawProjects;
      }
      const rawProfile = rootElement.getAttribute('data-profile');
      if (rawProfile) {
        profile = typeof rawProfile === 'string' ? JSON.parse(rawProfile) : rawProfile;
      }
    } catch (e) {
      console.warn('Menggunakan fallback data lokal:', e);
    }
    const root = createRoot(rootElement);
    root.render(<PortfolioFoldersShowcase projects={projects} profile={profile} />);
  }
}

export function initSkillsIconFolders(): void {
  const rootElement = document.getElementById('skills-icon-folders-root');
  if (rootElement && !rootElement.dataset.mounted) {
    rootElement.dataset.mounted = 'true';
    let skills: any[] = [];
    try {
      const raw = rootElement.getAttribute('data-skills');
      if (raw) {
        skills = typeof raw === 'string' ? JSON.parse(raw) : raw;
      }
    } catch (e) {
      console.warn('Menggunakan fallback data skills lokal:', e);
    }
    const root = createRoot(rootElement);
    root.render(<SkillsIconFolders skills={skills} />);
  }
}
