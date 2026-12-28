// Font & ikon di-bundle lewat Vite (tanpa CDN)
import '@fontsource-variable/plus-jakarta-sans';
import 'bootstrap-icons/font/bootstrap-icons.css';

// Hanya plugin Bootstrap yang dipakai (dropdown, offcanvas, collapse)
import { Collapse, Dropdown, Offcanvas } from 'bootstrap';

import Alpine from 'alpinejs';
import { registerA11yStore } from './modules/accessibility';
import { registerAppointment } from './modules/appointment';
import { registerDoctorSchedule } from './modules/doctor-schedule';
import { registerHemodialysisBeds } from './modules/hemodialysis-beds';
import { registerHealthCalculators } from './modules/health-calculators';
import { initCountUp } from './modules/count-up';
import { initNavbar } from './modules/navbar';
import { initReveal } from './modules/reveal';
import { registerSiteSearch } from './modules/site-search';

window.bootstrap = { Collapse, Dropdown, Offcanvas };

registerA11yStore(Alpine);
registerDoctorSchedule(Alpine);
registerHealthCalculators(Alpine);
registerAppointment(Alpine);
registerHemodialysisBeds(Alpine);
registerSiteSearch(Alpine);
window.Alpine = Alpine;
Alpine.start();

initNavbar();
initCountUp();
initReveal();
