import './bootstrap';
import 'flowbite';
// import * as DataTable from 'simple-datatables'
import { DataTable } from 'simple-datatables';
import Alpine from 'alpinejs';
import $ from "jquery";
window.$ = $
window.DataTable = DataTable;
// window.convertJSON = convertJSON;
window.Alpine = Alpine;
Alpine.start();
