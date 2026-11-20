/**
 * TitikTemu 2.0 — Master Orchestration Script
 */

import { initNavigation } from './navigation.js';
import { initMotion } from './motion.js';
import { initInteractions } from './interactions.js';

document.addEventListener('DOMContentLoaded', () => {
  initNavigation();
  initMotion();
  initInteractions();
});
