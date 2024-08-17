import './bootstrap';

import '../../public/js/treeSortable';

$(".select2").select2({
    theme: "bootstrap-5",
    allowClear: false,
    placeholder: "Válasszon a listából...",
    width: '100%',
});

$(".select2-multi").select2({
    theme: "bootstrap-5",
    allowClear: false,
    placeholder: "Válasszon a listából...",
    width: '100%',
    multiple: true,
});

$(".select2-multi-clear").select2({
    theme: "bootstrap-5",
    allowClear: true,
    placeholder: "Válasszon a listából...",
    width: '100%',
    multiple: true,
});