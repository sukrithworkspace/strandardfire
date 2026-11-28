/* ==========================================================================
   STANDARD FIREWORKS — admin panel interactions
   Sidebar drawer, delete confirmations, image previews, auto slugs.
   ========================================================================== */
(function () {
    'use strict';

    /* --------------------------- Sidebar drawer --------------------------- */
    var menuBtn = document.getElementById('adminMenuBtn');

    if (menuBtn) {
        function closeSidebar() {
            document.body.classList.remove('admin-nav-open');
            menuBtn.setAttribute('aria-expanded', 'false');
        }

        menuBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            var open = document.body.classList.toggle('admin-nav-open');
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        // Clicking the dimmed backdrop (pseudo-element) closes the drawer.
        document.addEventListener('click', function (event) {
            if (!document.body.classList.contains('admin-nav-open')) { return; }
            if (event.target.closest('.admin-sidebar') || event.target.closest('#adminMenuBtn')) { return; }
            closeSidebar();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { closeSidebar(); }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1024) { closeSidebar(); }
        });
    }

    /* ------------------------ Delete confirmations ------------------------ */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    /* --------------------------- Image previews --------------------------- */
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var previewId = input.getAttribute('data-preview');
            var img = document.getElementById(previewId);
            if (!img) { return; }

            var wrap = img.closest('.admin-image-preview');
            var file = input.files && input.files[0];

            if (!file || !/^image\//.test(file.type)) {
                if (wrap) { wrap.hidden = true; }
                img.removeAttribute('src');
                return;
            }

            var url = URL.createObjectURL(file);
            img.onload = function () {
                URL.revokeObjectURL(url);
                if (wrap) { wrap.hidden = false; }
            };
            img.src = url;
        });
    });

    /* --------------------------- Auto slug helper -------------------------- */
    // When the slug field is empty, mirror the name while typing so editors
    // can see what the URL will look like.
    var nameInput = document.getElementById('name');
    var slugInput = document.getElementById('slug');
    var slugTouched = slugInput ? slugInput.value.trim() !== '' : false;

    if (nameInput && slugInput) {
        slugInput.addEventListener('input', function () {
            slugTouched = slugInput.value.trim() !== '';
        });

        nameInput.addEventListener('input', function () {
            if (slugTouched) { return; }
            slugInput.placeholder = nameInput.value
                .toLowerCase()
                .replace(/&/g, ' and ')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    }

    /* ------------------------- Table row shortcuts ------------------------- */
    // Clicking a table row (outside links/buttons/inputs) opens its edit link.
    document.querySelectorAll('[data-row-link]').forEach(function (row) {
        row.addEventListener('click', function (event) {
            if (event.target.closest('a, button, input, select, textarea, form')) { return; }
            var href = row.getAttribute('data-row-link');
            if (href) { window.location.href = href; }
        });
    });

    /* --------------------------- Dirty form guard -------------------------- */
    // Warn before leaving an editor with unsaved changes.
    var editorForm = document.querySelector('.admin-form[data-dirty-guard]');

    if (editorForm) {
        var dirty = false;

        editorForm.addEventListener('input', function () { dirty = true; });
        editorForm.addEventListener('change', function () { dirty = true; });

        editorForm.addEventListener('submit', function () { dirty = false; });

        window.addEventListener('beforeunload', function (event) {
            if (!dirty) { return; }
            event.preventDefault();
            event.returnValue = '';
        });
    }
})();
