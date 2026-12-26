/* سلوك مشترك بين كل الصفحات */
(function () {
    'use strict';

    const all = (selector) => document.querySelectorAll(selector);

    // ------------------------------------------------------- الوضع الداكن

    const root = document.documentElement;
    document.getElementById('theme-toggle').addEventListener('click', () => {
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem('yalla-theme', root.dataset.theme); } catch (error) { /* المتصفح يمنع الحفظ */ }
    });

    // --------------------------------------------- القائمة في الشاشات الصغيرة

    const menu = document.getElementById('menu');
    const menuToggle = document.getElementById('menu-toggle');
    const isMenuOpen = () => menu.classList.contains('is-open');

    function showMenu(open) {
        menu.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open);
    }
    menuToggle.addEventListener('click', () => showMenu(!isMenuOpen()));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isMenuOpen()) {
            showMenu(false);
            menuToggle.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (isMenuOpen() && !event.target.closest('.site-header')) {
            showMenu(false);
        }
    });

    // ------------------------------------------------------------ الرسائل

    const toasts = document.querySelector('.toasts');

    toasts.addEventListener('click', (event) => {
        if (event.target.closest('button')) {
            event.target.closest('.toast').remove();
        }
    });
    // رسائل الخطأ تبقى حتى يغلقها المستخدم، والبقية تختفي وحدها
    setTimeout(() => all('.toast:not(.toast-error)').forEach((toast) => toast.remove()), 7000);

    function showError(message) {
        const toast = document.getElementById('error-template').content.firstElementChild.cloneNode(true);
        toast.querySelector('span').textContent = message;
        toasts.replaceChildren(toast);
    }

    // ------------------------------------------------- معاينة الصورة قبل رفعها

    all('.photo-picker input').forEach((input) => {
        const preview = input.parentElement.querySelector('img');
        const hint = input.parentElement.querySelector('.photo-hint');

        input.addEventListener('change', () => {
            if (input.files[0] && input.files[0].size > 10 * 1024 * 1024) {
                showError('حجم الصورة أكبر من 10 ميغابايت. اختر صورة أصغر.');
                input.value = '';
            }
            const photo = input.files[0];
            URL.revokeObjectURL(preview.src);
            preview.hidden = !photo;
            hint.hidden = Boolean(photo);
            if (photo) {
                preview.src = URL.createObjectURL(photo);
            }
        });
    });

    // ------------------------------------- الإعجاب من غير إعادة تحميل الصفحة

    const isLoggedIn = Boolean(document.querySelector('[data-my-drops]'));

    all(isLoggedIn ? '.like-form' : 'none').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const button = form.querySelector('button');
            button.disabled = true;

            let answer;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json' },
                });
                answer = await response.json();
            } catch (error) {
                answer = { ok: false, message: 'تعذّر الاتصال بالموقع. حاول مرة أخرى.' };
            }

            if (!answer.ok) {
                button.disabled = false;
                showError(answer.message);
                return;
            }
            button.classList.add('is-liked', 'pop');
            button.title = 'أعطيته قطراتك';
            form.querySelector('[data-post-drops]').textContent = answer.post_drops;
            all('[data-my-drops]').forEach((counter) => { counter.textContent = answer.my_drops; });
        });
    });

    // ------------------------------------------------------------- النماذج

    // سؤال قبل الأوامر التي لا رجعة فيها
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-confirm]');
        if (button && !confirm(button.dataset.confirm)) {
            event.preventDefault();
        }
    });

    // تطابق كلمتي المرور
    const confirmation = document.querySelector('[name="password_confirm"]');
    if (confirmation) {
        const password = document.querySelector('[name="password"]');
        const compare = () => confirmation.setCustomValidity(
            confirmation.value === password.value ? '' : 'كلمتا المرور غير متطابقتين'
        );
        password.addEventListener('input', compare);
        confirmation.addEventListener('input', compare);
    }

    // الضغط مرتين على زر الإرسال لا يرسل النموذج مرتين
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (event.defaultPrevented || form.method !== 'post') {
            return;
        }
        if (form.dataset.sent) {
            event.preventDefault();
        }
        form.dataset.sent = 'yes';
    });
    window.addEventListener('pageshow', () => all('form').forEach((form) => delete form.dataset.sent));
})();
