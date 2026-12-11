import Alpine from 'alpinejs';
import scanner from './scanner';

Alpine.data('scanner', scanner);

window.Alpine = Alpine;
Alpine.start();
