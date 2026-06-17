import './bootstrap';

import Alpine from 'alpinejs';
import optimizer from './components/optimizer';

window.Alpine = Alpine;

Alpine.data('optimizer', optimizer);

Alpine.start();
