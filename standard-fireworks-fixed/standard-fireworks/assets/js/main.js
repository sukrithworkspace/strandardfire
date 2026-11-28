/* ==========================================================================
   STANDARD FIREWORKS — global interactions
   ========================================================================== */
(function () {
    'use strict';

    var SF = window.SF || {};
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------- Helpers ------------------------------ */
    function $(selector, scope) { return (scope || document).querySelector(selector); }
    function $$(selector, scope) { return Array.prototype.slice.call((scope || document).querySelectorAll(selector)); }

    function toast(message, type) {
        var stack = $('#toastStack');
        if (!stack) { return; }
        var el = document.createElement('div');
        el.className = 'toast' + (type ? ' toast--' + type : '');
        el.textContent = message;
        stack.appendChild(el);
        window.setTimeout(function () {
            el.style.transition = 'opacity .3s, transform .3s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';
            window.setTimeout(function () { el.remove(); }, 320);
        }, 3200);
    }
    window.sfToast = toast;

    function buildWhatsapp(name) {
        var number = SF.whatsapp || '';
        var text = 'Hello Standard Fireworks! I would like to enquire about "' + name + '" from your 2026 catalogue.';
        return 'https://wa.me/' + number + '?text=' + encodeURIComponent(text);
    }
    window.sfWhatsapp = buildWhatsapp;

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    /* --------------------------- Header behaviour ------------------------- */
    /* The header stays pinned at the top at all times: it only picks up a
       darker background once the page is scrolled. */
    var header = $('#siteHeader');
    var toTop = $('#backToTop');

    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        if (header) { header.classList.toggle('is-scrolled', y > 12); }
        if (toTop) { toTop.classList.toggle('is-visible', y > 600); }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (toTop) {
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
        });
    }

    /* ------------------------------ Mobile nav ---------------------------- */
    var menuToggle = $('#menuToggle');
    var mobileNav = $('#mobileNav');
    var navClose = $('#mobileNavClose');
    var siteHeader = $('#siteHeader');

    /* The drawer is fixed below the sticky header. Because the top bar scrolls
       away, the offset is measured from the header instead of hard-coded. */
    function positionMenu() {
        if (!mobileNav || !siteHeader) { return; }
        var bottom = Math.max(0, Math.round(siteHeader.getBoundingClientRect().bottom));
        mobileNav.style.top = bottom + 'px';
    }

    function closeMenu(focusToggle) {
        if (!mobileNav || !menuToggle) { return; }
        mobileNav.classList.remove('is-open');
        mobileNav.hidden = true;
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open menu');
        document.body.classList.remove('no-scroll');
        if (focusToggle) { menuToggle.focus(); }
    }

    if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                closeMenu(true);
            } else {
                positionMenu();
                mobileNav.hidden = false;
                // Force reflow so the animation runs every time.
                void mobileNav.offsetHeight;
                mobileNav.classList.add('is-open');
                mobileNav.scrollTop = 0;
                menuToggle.setAttribute('aria-expanded', 'true');
                menuToggle.setAttribute('aria-label', 'Close menu');
                document.body.classList.add('no-scroll');
                if (navClose) { navClose.focus(); }
            }
        });

        if (navClose) {
            navClose.addEventListener('click', function () { closeMenu(true); });
        }

        $$('a', mobileNav).forEach(function (link) {
            link.addEventListener('click', function () { closeMenu(false); });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { closeMenu(true); }
        });

        window.addEventListener('scroll', function () {
            if (mobileNav.classList.contains('is-open')) { positionMenu(); }
        }, { passive: true });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1080) {
                closeMenu(false);
            } else if (mobileNav.classList.contains('is-open')) {
                positionMenu();
            }
        });
    }

    /* ----------------------------- Scroll reveal -------------------------- */
    var revealItems = $$('[data-reveal]');
    if (revealItems.length) {
        $$('[data-reveal]').forEach(function (item, index) {
            var delay = item.getAttribute('data-reveal-delay');
            if (delay) { item.style.setProperty('--reveal-delay', delay); }
            else if (item.hasAttribute('data-reveal-stagger')) {
                item.style.setProperty('--reveal-delay', (index % 4) * 0.07 + 's');
            }
        });

        if ('IntersectionObserver' in window && !reducedMotion) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            revealItems.forEach(function (item) { observer.observe(item); });
        } else {
            revealItems.forEach(function (item) { item.classList.add('is-visible'); });
        }
    }

    /* --------------------------- Hero spark canvas ------------------------ */
    (function heroSparks() {
        var canvas = $('#heroSparks');
        if (!canvas || reducedMotion) { return; }

        var ctx = canvas.getContext('2d');
        if (!ctx) { return; }

        var width = 0, height = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
        var sparks = [];
        var running = false;
        var frame = 0;

        function resize() {
            var rect = canvas.getBoundingClientRect();
            width = rect.width;
            height = rect.height;
            canvas.width = Math.round(width * dpr);
            canvas.height = Math.round(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            buildSparks();
        }

        function buildSparks() {
            sparks = [];
            var count = width < 640 ? 22 : 46;
            for (var i = 0; i < count; i++) {
                sparks.push({
                    x: Math.random() * width,
                    y: height * (0.35 + Math.random() * 0.7),
                    speed: 0.25 + Math.random() * 0.7,
                    drift: (Math.random() - 0.5) * 0.35,
                    size: 0.8 + Math.random() * 1.8,
                    alpha: 0.18 + Math.random() * 0.55,
                    flicker: Math.random() * Math.PI * 2
                });
            }
        }

        function draw() {
            if (!running) { return; }
            frame++;
            ctx.clearRect(0, 0, width, height);

            for (var i = 0; i < sparks.length; i++) {
                var s = sparks[i];
                s.y -= s.speed;
                s.x += s.drift + Math.sin((frame * 0.01) + s.flicker) * 0.18;
                s.flicker += 0.045;

                if (s.y < -10) {
                    s.y = height + Math.random() * 40;
                    s.x = Math.random() * width;
                }

                var twinkle = 0.55 + Math.sin(s.flicker) * 0.45;
                ctx.beginPath();
                ctx.fillStyle = 'rgba(255, 205, 60, ' + (s.alpha * twinkle).toFixed(3) + ')';
                ctx.shadowColor = 'rgba(255, 190, 40, 0.9)';
                ctx.shadowBlur = 8;
                ctx.arc(s.x, s.y, s.size, 0, Math.PI * 2);
                ctx.fill();
            }

            ctx.shadowBlur = 0;
            window.requestAnimationFrame(draw);
        }

        function start() {
            if (running) { return; }
            running = true;
            window.requestAnimationFrame(draw);
        }

        function stop() { running = false; }

        window.addEventListener('resize', resize, { passive: true });
        resize();
        start();

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) { stop(); } else { start(); }
        });

        // Pause when the hero scrolls out of view (saves battery).
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) { start(); } else { stop(); }
                });
            }, { threshold: 0 }).observe(canvas);
        }
    })();

    /* ----------------------------- Quick view ----------------------------- */
    var modal = $('#quickView');
    var modalOpen = false;
    var lastFocused = null;

    function closeModal() {
        if (!modal || !modalOpen) { return; }
        modal.hidden = true;
        modalOpen = false;
        document.body.classList.remove('no-scroll');
        if (lastFocused) { lastFocused.focus(); }
    }

    function openModal() {
        if (!modal) { return; }
        lastFocused = document.activeElement;
        modal.hidden = false;
        modalOpen = true;
        document.body.classList.add('no-scroll');
        var closeBtn = $('.modal-close', modal);
        if (closeBtn) { closeBtn.focus(); }
    }

    function loadQuickView(slug) {
        if (!modal) { return; }
        var loading = $('#qvLoading');
        var content = $('#qvContent');

        loading.hidden = false;
        content.hidden = true;
        openModal();

        fetch((SF.base || '') + '/api/product.php?slug=' + encodeURIComponent(slug), {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (response) {
                if (!response.ok) { throw new Error('Not found'); }
                return response.json();
            })
            .then(function (product) {
                $('#qvImage').src = product.image;
                $('#qvImage').alt = product.name + ' — Standard Fireworks';
                $('#qvCategory').textContent = product.category_name;
                $('#qvTitle').textContent = product.name;
                $('#qvTamil').textContent = product.tamil_name || '';
                $('#qvPack').textContent = product.pack_size || '—';
                $('#qvPrice').textContent = '₹' + Number(product.price).toLocaleString('en-IN');
                $('#qvDesc').textContent = product.description;
                $('#qvWhatsapp').href = buildWhatsapp(product.name);
                $('#qvDetails').href = (SF.base || '') + '/product.php?slug=' + encodeURIComponent(product.slug);

                var qvAdd = $('#qvAdd');
                if (qvAdd) {
                    qvAdd.setAttribute('data-id', product.id);
                    qvAdd.setAttribute('data-name', product.name);
                    qvAdd.classList.remove('is-added');
                }

                loading.hidden = true;
                content.hidden = false;
            })
            .catch(function () {
                loading.hidden = true;
                content.hidden = false;
                $('#qvTitle').textContent = 'Product unavailable';
                $('#qvDesc').textContent = 'We could not load this item. Please browse the shop or contact us on WhatsApp.';
                $('#qvWhatsapp').href = buildWhatsapp('your 2026 collection');
                $('#qvDetails').href = (SF.base || '') + '/shop.php';
            });
    }

    if (modal) {
        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-quickview]');
            if (trigger) {
                event.preventDefault();
                loadQuickView(trigger.getAttribute('data-quickview'));
            }
        });

        modal.addEventListener('click', function (event) {
            if (event.target.closest('[data-modal-close]')) {
                event.preventDefault();
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modalOpen) { closeModal(); }
        });
    }

    /* ------------------------------- Lightbox ----------------------------- */
    var lightbox = $('#lightbox');
    var lightboxImage = $('#lightboxImage');
    var lightboxCaption = $('#lightboxCaption');

    function closeLightbox() {
        if (!lightbox) { return; }
        lightbox.hidden = true;
        document.body.classList.remove('no-scroll');
    }

    if (lightbox) {
        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-lightbox]');
            if (trigger) {
                event.preventDefault();
                var img = trigger.querySelector('img');
                lightboxImage.src = trigger.getAttribute('data-lightbox');
                lightboxImage.alt = trigger.getAttribute('data-lightbox-alt') || (img ? img.alt : '');
                lightboxCaption.textContent = trigger.getAttribute('data-lightbox-caption') || (img ? img.alt : '');
                lightbox.hidden = false;
                document.body.classList.add('no-scroll');
            }

            if (event.target.closest('[data-lightbox-close]')) {
                closeLightbox();
            }
        });

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) { closeLightbox(); }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !lightbox.hidden) { closeLightbox(); }
        });
    }

    /* ------------------------------- Accordion ---------------------------- */
    $$('.accordion-trigger').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var item = trigger.closest('.accordion-item');
            var panel = $('.accordion-panel', item);
            var isOpen = item.classList.contains('is-open');

            $$('.accordion-item.is-open').forEach(function (other) {
                other.classList.remove('is-open');
                $('.accordion-trigger', other).setAttribute('aria-expanded', 'false');
                var otherPanel = $('.accordion-panel', other);
                if (otherPanel) { otherPanel.hidden = true; }
            });

            if (!isOpen) {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                if (panel) { panel.hidden = false; }
            }
        });
    });

    /* ---------------------------- Reading progress? --------------------- */
    // (Reserved for future enhancements — kept intentionally light.)

    /* --------------------------- Lazy image fallback ---------------------- */
    $$('img[data-fallback]').forEach(function (img) {
        img.addEventListener('error', function handler() {
            img.removeEventListener('error', handler);
            img.src = img.getAttribute('data-fallback');
        });
    });

    /* ------------------------- Contact form feedback ---------------------- */
    var contactForm = $('#contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (event) {
            var name = contactForm.querySelector('[name="name"]');
            var email = contactForm.querySelector('[name="email"]');
            var message = contactForm.querySelector('[name="message"]');
            var valid = true;

            [name, email, message].forEach(function (field) {
                if (field && !field.value.trim()) {
                    valid = false;
                    field.parentElement.classList.add('has-error');
                } else if (field) {
                    field.parentElement.classList.remove('has-error');
                }
            });

            if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                valid = false;
                email.parentElement.classList.add('has-error');
            }

            if (!valid) {
                event.preventDefault();
                toast('Please complete the highlighted fields.', 'error');
            }
        });

        $$('input, textarea, select', contactForm).forEach(function (field) {
            field.addEventListener('input', function () {
                field.parentElement.classList.remove('has-error');
            });
        });
    }

    /* ------------------------------- Cart -------------------------------- */
    function updateCartCount(count) {
        $$('[data-cart-count]').forEach(function (el) {
            el.textContent = count;
            if (el.classList.contains('cart-count')) { el.hidden = count <= 0; }
        });
        $$('.cart-link').forEach(function (link) {
            link.classList.toggle('has-items', count > 0);
        });
    }

    function addToCart(id, qty) {
        return fetch(SF.cartApi, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ action: 'add', id: id, qty: qty || 1, csrf: SF.csrf })
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.ok) {
                        throw new Error(data.error || 'Could not add that item.');
                    }
                    return data;
                });
            })
            .then(function (data) {
                updateCartCount(data.count);
                toast(data.message || 'Added to your cart.', 'success');
                return data;
            });
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-add-to-cart]');
        if (!trigger) { return; }

        event.preventDefault();
        var id = parseInt(trigger.getAttribute('data-id'), 10);
        if (!id || trigger.disabled) { return; }

        trigger.disabled = true;
        addToCart(id, 1)
            .then(function () {
                trigger.classList.add('is-added');
                window.setTimeout(function () { trigger.classList.remove('is-added'); }, 1400);
            })
            .catch(function (error) {
                toast(error.message, 'error');
            })
            .finally(function () {
                trigger.disabled = false;
            });
    });

    // Product page: add to cart / buy now without leaving the page.
    $$('[data-cart-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var idField = form.querySelector('[name="id"]');
            var qtyField = form.querySelector('[name="qty"]');
            var id = idField ? parseInt(idField.value, 10) : 0;
            var qty = qtyField ? Math.max(1, Math.min(99, parseInt(qtyField.value, 10) || 1)) : 1;
            var submitter = event.submitter;
            var wantsCheckout = submitter && submitter.name === 'buy_now';
            var button = submitter || form.querySelector('button[type="submit"]');

            if (button) { button.disabled = true; }

            addToCart(id, qty)
                .then(function () {
                    if (wantsCheckout) {
                        window.location.href = SF.checkoutUrl;
                    }
                })
                .catch(function (error) {
                    toast(error.message, 'error');
                })
                .finally(function () {
                    if (button) { button.disabled = false; }
                });
        });
    });

    // Quantity steppers.
    document.addEventListener('click', function (event) {
        var up = event.target.closest('[data-qty-up]');
        var down = event.target.closest('[data-qty-down]');
        if (!up && !down) { return; }

        var wrap = event.target.closest('[data-qty]');
        if (!wrap) { return; }

        var input = wrap.querySelector('input[name="qty"]');
        if (!input) { return; }

        var value = parseInt(input.value, 10) || 1;
        value = up ? value + 1 : value - 1;
        input.value = String(Math.max(1, Math.min(99, value)));
    });

    // Confirm destructive forms on the storefront.
    $$('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    /* --------------------------- Best Friend bot -------------------------- */
    var buddy = $('#buddy');
    var buddyToggle = $('#buddyToggle');
    var buddyPanel = $('#buddyPanel');
    var buddyClose = $('#buddyClose');
    var buddyLog = $('#buddyLog');
    var buddyChips = $('#buddyChips');
    var buddyForm = $('#buddyForm');
    var buddyInput = $('#buddyInput');
    var buddyBusy = false;

    function buddyScroll() {
        if (buddyLog) { buddyLog.scrollTop = buddyLog.scrollHeight; }
    }

    function buddyAppend(role, html) {
        if (!buddyLog) { return null; }
        var el = document.createElement('div');
        el.className = 'buddy-msg buddy-msg--' + role;
        el.innerHTML = html;
        buddyLog.appendChild(el);
        buddyScroll();
        return el;
    }

    function buddyProductList(products) {
        var wrap = document.createElement('div');
        wrap.className = 'buddy-products';

        products.forEach(function (product) {
            var row = document.createElement('div');
            row.className = 'buddy-product';
            row.innerHTML =
                '<img src="' + escapeHtml(product.image) + '" alt="" width="46" height="36" loading="lazy">' +
                '<div class="buddy-product-info">' +
                    '<a href="' + escapeHtml(product.url) + '">' + escapeHtml(product.name) + '</a>' +
                    '<span>' + escapeHtml(product.price_formatted) + ' · ' + escapeHtml(product.category_name) + '</span>' +
                '</div>' +
                '<button type="button" data-add-to-cart data-id="' + Number(product.id) + '">Add</button>';
            wrap.appendChild(row);
        });

        return wrap;
    }

    function buddyRenderChips(chips) {
        if (!buddyChips) { return; }
        buddyChips.innerHTML = '';
        (chips || []).forEach(function (chip) {
            var button = document.createElement('button');
            button.type = 'button';
            button.textContent = chip.label;
            button.setAttribute('data-buddy-chip', chip.message);
            buddyChips.appendChild(button);
        });
    }

    function buddySend(message) {
        if (!buddyPanel || buddyBusy) { return; }

        message = String(message || '').trim();
        if (!message) { return; }

        buddyBusy = true;
        buddyAppend('user', escapeHtml(message));
        if (buddyInput) { buddyInput.value = ''; }
        if (buddyChips) { buddyChips.innerHTML = ''; }

        var typing = buddyAppend('bot', '<span class="buddy-typing" aria-label="Thinking"><span></span><span></span><span></span></span>');

        fetch(SF.assistantApi, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ message: message, csrf: SF.csrf })
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.ok) {
                        throw new Error(data.error || 'I could not answer that just now.');
                    }
                    return data;
                });
            })
            .then(function (data) {
                if (typing) { typing.remove(); }

                var bubble = buddyAppend('bot', escapeHtml(data.reply).replace(/\n/g, '<br>'));
                if (bubble && data.products && data.products.length) {
                    bubble.appendChild(buddyProductList(data.products));
                }
                if (bubble && data.link && data.link.url) {
                    var link = document.createElement('a');
                    link.className = 'link-arrow';
                    link.href = data.link.url;
                    link.textContent = data.link.label || 'Learn more';
                    bubble.appendChild(document.createElement('br'));
                    bubble.appendChild(link);
                }

                buddyRenderChips(data.chips);

                // Keep the reply itself in view, above any product list.
                if (bubble && buddyLog) {
                    var top = bubble.getBoundingClientRect().top - buddyLog.getBoundingClientRect().top + buddyLog.scrollTop;
                    buddyLog.scrollTop = Math.max(0, top - 8);
                } else {
                    buddyScroll();
                }
            })
            .catch(function (error) {
                if (typing) { typing.remove(); }
                buddyAppend('bot', 'Sorry — ' + escapeHtml(error.message) + ' Please try again.');
            })
            .finally(function () {
                buddyBusy = false;
            });
    }

    function openBuddy() {
        if (!buddyPanel || !buddyToggle) { return; }
        buddyPanel.hidden = false;
        buddyToggle.setAttribute('aria-expanded', 'true');
        if (buddyInput) { buddyInput.focus(); }
        buddyScroll();
    }

    function closeBuddy() {
        if (!buddyPanel || !buddyToggle) { return; }
        buddyPanel.hidden = true;
        buddyToggle.setAttribute('aria-expanded', 'false');
        buddyToggle.focus();
    }

    if (buddyToggle && buddyPanel) {
        buddyToggle.addEventListener('click', function () {
            if (buddyPanel.hidden) { openBuddy(); } else { closeBuddy(); }
        });

        if (buddyClose) {
            buddyClose.addEventListener('click', closeBuddy);
        }

        if (buddyForm) {
            buddyForm.addEventListener('submit', function (event) {
                event.preventDefault();
                buddySend(buddyInput ? buddyInput.value : '');
            });
        }

        if (buddyChips) {
            buddyChips.addEventListener('click', function (event) {
                var chip = event.target.closest('[data-buddy-chip]');
                if (chip) { buddySend(chip.getAttribute('data-buddy-chip')); }
            });
        }

        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-open-buddy]')) {
                event.preventDefault();
                openBuddy();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !buddyPanel.hidden) { closeBuddy(); }
        });
    }

    /* ------------------------------- Splash ------------------------------- */
    var splash = $('#splash');
    if (splash) {
        var dismissSplash = function () {
            splash.classList.add('is-done');
            try { sessionStorage.setItem('sf_splash_seen', '1'); } catch (e) {}
            window.setTimeout(function () { splash.remove(); }, 600);
        };

        var splashSkip = $('#splashSkip');
        if (splashSkip) { splashSkip.addEventListener('click', dismissSplash); }

        window.setTimeout(function () {
            try { sessionStorage.setItem('sf_splash_seen', '1'); } catch (e) {}
        }, 2300);

        window.setTimeout(function () {
            if (splash.parentNode) { splash.remove(); }
        }, 3400);
    }

    /* -------------------------------- Print ------------------------------- */
    $$('[data-print]').forEach(function (button) {
        button.addEventListener('click', function () { window.print(); });
    });
})();
