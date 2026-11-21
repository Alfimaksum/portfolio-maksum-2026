import { initPortfolioFolders, initSkillsIconFolders } from './mount-folders';

function initAllReactComponents() {
  initPortfolioFolders();
  initSkillsIconFolders();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initAllReactComponents);
} else {
  initAllReactComponents();
}
