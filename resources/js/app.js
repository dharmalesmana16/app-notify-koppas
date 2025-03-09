import './bootstrap';
import 'flowbite';
import { DataTable,convertJSON } from 'simple-datatables';
import Alpine from 'alpinejs';
import $ from "jquery";
window.$ = $
window.DataTable = DataTable;
window.convertJSON = convertJSON;
window.Alpine = Alpine;
Alpine.start();
