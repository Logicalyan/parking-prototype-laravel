import './bootstrap';
import 'flowbite';
import { initDataTables } from './datatable';

// Initialize all DataTables when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    initDataTables();
});
