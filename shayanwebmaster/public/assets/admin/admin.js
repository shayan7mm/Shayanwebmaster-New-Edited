(function () {
    'use strict';

    // منوی موبایل
    var body = document.body;
    var menuBtn = document.getElementById('menuBtn');
    var backdrop = document.getElementById('sidebarBackdrop');
    if (menuBtn) {
        menuBtn.addEventListener('click', function () { body.classList.toggle('sidebar-open'); });
    }
    if (backdrop) {
        backdrop.addEventListener('click', function () { body.classList.remove('sidebar-open'); });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') body.classList.remove('sidebar-open');
    });

    // تایید قبل از ارسال فرم‌های حذف
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
        });
    });

    // پیش‌نمایش تصویر قبل از آپلود: <input type="file" data-preview="#imgId">
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.getAttribute('data-preview'));
            var file = input.files && input.files[0];
            if (!target || !file) return;
            target.src = URL.createObjectURL(file);
        });
    });

    // جلوگیری از ارسال دوباره فرم
    document.querySelectorAll('form:not([data-confirm])').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"]');
            if (btn) setTimeout(function () { btn.disabled = true; }, 0);
        });
    });
})();
