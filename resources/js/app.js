import { initPortfolioFolders } from './mount-folders';

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initPortfolioFolders);
} else {
  initPortfolioFolders();
}
