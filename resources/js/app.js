import './bootstrap';
import 'flowbite';
import { DataTable,convertJSON } from 'simple-datatables';
import Alpine from 'alpinejs';
window.DataTable = DataTable;
window.convertJSON = convertJSON;
window.Alpine = Alpine;
Alpine.start();
