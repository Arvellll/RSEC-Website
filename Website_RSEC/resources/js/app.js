import './bootstrap';

// Font & ikon di-bundle lewat Vite (tanpa CDN)
import '@fontsource-variable/plus-jakarta-sans';
import 'bootstrap-icons/font/bootstrap-icons.css';

// Hanya plugin Bootstrap yang dipakai (dropdown, offcanvas, collapse)
import { Collapse, Dropdown, Offcanvas } from 'bootstrap';

import Alpine from 'alpinejs';
import { registerA11yStore } from './modules/accessibility';
import { initNavbar } from './modules/navbar';

window.bootstrap = { Collapse, Dropdown, Offcanvas };

registerA11yStore(Alpine);
window.Alpine = Alpine;
Alpine.start();

initNavbar();
