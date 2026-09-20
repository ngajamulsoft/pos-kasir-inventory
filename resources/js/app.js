import './bootstrap';
import { printNota } from './printer';

window.printNota = printNota;

// toastr-----
import $ from 'jquery';
window.$ = window.jQuery = $;

import toastr from 'toastr';

import 'toastr/build/toastr.min.css';

window.toastr = toastr;

toastr.options = {
    closeButton: true,
    progressBar: true,
    newestOnTop: true,
    preventDuplicates: true,
    positionClass: 'toast-top-right',
    timeOut: 3000,
};