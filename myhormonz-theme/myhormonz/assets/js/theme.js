/**
 * MyHormonz Theme Interactions
 *
 * Mirrors https://mh-website-black.vercel.app/ client behavior:
 * - Navbar scroll elevation & background opacity
 * - Mobile hamburger drawer
 * - Scroll-reveal animations (Framer Motion parity)
 * - Interactive 5-step Process & Journey groups (purple active state)
 * - 8-screen Coverflow PhoneCarousel with desktop arrows & responsive scaling
 * - Cookie consent banner + cookie-gated YouTube embeds
 * - Waitlist modal + Google Apps Script POST submission
 *
 * @package myhormonz
 */
(function () {
  'use strict';

  var config = window.myhormonzConfig || {
    waitlistEndpoint: '',
    cookieKey: 'mh_cookie_consent',
    cookieEnabled: true,
    messages: {
      emptyEmail: 'Please enter your email address.',
      invalidEmail: 'Please enter a valid email address.',
      success: "You're on the list!",
      duplicate: "You're already on the list!",
      genericError: 'Something went wrong. Please try again.',
    },
  };

  // ── 1. Navbar scroll shadow & background opacity ─────────────────────────
  function initNavbarScroll() {
    var nav = document.getElementById('mh-navbar');
    if (!nav) return;

    function updateNav() {
      var y = Math.min(Math.max(window.scrollY || window.pageYOffset || 0, 0), 40);
      var ratio = y / 40;
      var alpha = 0.8 + ratio * 0.16;
      var shadowAlpha = ratio * 0.08;
      nav.style.backgroundColor = 'rgba(255,255,255,' + alpha.toFixed(3) + ')';
      nav.style.boxShadow =
        ratio > 0 ? '0 1px 24px 0 rgba(0,0,0,' + shadowAlpha.toFixed(4) + ')' : 'none';
    }

    updateNav();
    window.addEventListener('scroll', updateNav, { passive: true });
  }

  // ── 2. Mobile hamburger menu ──────────────────────────────────────────────
  function initMobileMenu() {
    var toggle = document.getElementById('mh-mobile-toggle');
    var menu = document.getElementById('mh-mobile-menu');
    if (!toggle || !menu) return;

    var barTop = toggle.querySelector('.mh-bar-top');
    var barMid = toggle.querySelector('.mh-bar-mid');
    var barBot = toggle.querySelector('.mh-bar-bot');
    var isOpen = false;

    function setMenuOpen(open) {
      isOpen = open;
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        menu.classList.remove('hidden');
        if (barTop) barTop.style.transform = 'translateY(8px) rotate(45deg)';
        if (barMid) barMid.style.opacity = '0';
        if (barBot) barBot.style.transform = 'translateY(-8px) rotate(-45deg)';
      } else {
        menu.classList.add('hidden');
        if (barTop) barTop.style.transform = '';
        if (barMid) barMid.style.opacity = '1';
        if (barBot) barBot.style.transform = '';
      }
    }

    toggle.addEventListener('click', function () {
      setMenuOpen(!isOpen);
    });

    menu.querySelectorAll('a, button').forEach(function (el) {
      el.addEventListener('click', function () {
        setMenuOpen(false);
      });
    });
  }

  // ── 3. Smooth scroll buttons ──────────────────────────────────────────────
  function initSmoothScroll() {
    document.querySelectorAll('[data-scroll-to]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var selector = btn.getAttribute('data-scroll-to');
        if (!selector) return;
        var target = document.querySelector(selector);
        if (target) {
          target.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });
  }

  // ── 4. Scroll-reveal animations ───────────────────────────────────────────
  function initScrollReveals() {
    var revealEls = document.querySelectorAll('[data-reveal]');
    if (!revealEls.length) return;

    document.querySelectorAll('[data-stagger]').forEach(function (container) {
      var children = container.querySelectorAll('[data-reveal]');
      var idx = 0;
      children.forEach(function (child) {
        if (child.closest('[data-stagger]') === container && !child.hasAttribute('data-delay')) {
          var delay = 50 + idx * 120;
          child.setAttribute('data-delay', String(Math.min(delay, 600)));
          idx++;
        }
      });
    });

    var prefersReduced =
      window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach(function (el) {
        el.classList.add('is-revealed');
      });
      return;
    }

    function revealElement(el) {
      var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
      if (delay > 0) {
        el.style.transitionDelay = delay + 'ms';
      }
      el.classList.add('is-revealed');
    }

    revealEls.forEach(function (el) {
      if (el.hasAttribute('data-immediate') || el.closest('[data-immediate]')) {
        requestAnimationFrame(function () {
          revealElement(el);
        });
      }
    });

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            revealElement(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.18 }
    );

    revealEls.forEach(function (el) {
      if (!el.classList.contains('is-revealed')) {
        observer.observe(el);
      }
    });
  }

  // ── 5. Interactive ProcessSteps & JourneySteps (Purple #60346b theme) ─────
  function initStepGroups() {
    document.querySelectorAll('[data-step-group]').forEach(function (group) {
      var items = Array.prototype.slice.call(group.querySelectorAll('[data-step-item]'));
      if (!items.length) return;

      function setActive(activeNumber) {
        items.forEach(function (item) {
          var num = item.getAttribute('data-step-number');
          var isActive = num === String(activeNumber);
          var circle = item.querySelector('.mh-step-circle');
          var numSpan = item.querySelector('.mh-step-num');
          var title = item.querySelector('.mh-step-title');

          item.classList.toggle('is-active', isActive);

          if (circle) {
            if (isActive) {
              circle.classList.add('bg-[#60346b]');
              circle.classList.remove('bg-white', 'border-2', 'border-[#ece7ed]');
              circle.style.boxShadow =
                '0px 10px 7.5px rgba(96,52,107,0.25), 0px 4px 3px rgba(96,52,107,0.25)';
            } else {
              circle.classList.remove('bg-[#60346b]');
              circle.classList.add('bg-white', 'border-2', 'border-[#ece7ed]');
              circle.style.boxShadow = 'none';
            }
          }

          if (numSpan) {
            numSpan.classList.toggle('text-white', isActive);
            numSpan.classList.toggle('text-[#60346b]', !isActive);
          }

          if (title) {
            title.classList.toggle('text-[#60346b]', isActive);
            title.classList.toggle('text-[#1a1a2e]', !isActive);
          }
        });
      }

      items.forEach(function (item) {
        var num = item.getAttribute('data-step-number');
        item.addEventListener('mouseenter', function () {
          setActive(num);
        });
        item.addEventListener('click', function () {
          setActive(num);
        });
      });

      group.addEventListener('mouseleave', function () {
        setActive('1');
      });
    });
  }

  // ── 6. 8-Screen Coverflow Phone Carousel (matches chunk 883 1:1) ──────────
  function initPhoneCarousel() {
    var carousel = document.getElementById('mh-phone-carousel');
    if (!carousel) return;

    var items = Array.prototype.slice.call(carousel.querySelectorAll('.mh-carousel-item'));
    if (!items.length) return;

    var prevWrap = document.getElementById('mh-carousel-prev-wrap');
    var nextWrap = document.getElementById('mh-carousel-next-wrap');
    var prevBtn = document.getElementById('mh-carousel-prev');
    var nextBtn = document.getElementById('mh-carousel-next');

    function isMobileView() {
      return window.innerWidth < 768;
    }

    function updateCarousel() {
      var rect = carousel.getBoundingClientRect();
      var containerCenter = rect.left + rect.width / 2;
      var activeIdx = 0;
      var bestDist = Infinity;

      items.forEach(function (item, idx) {
        var r = item.getBoundingClientRect();
        var dist = Math.abs(containerCenter - (r.left + r.width / 2));
        if (dist < bestDist) {
          bestDist = dist;
          activeIdx = idx;
        }
      });

      var activeScale = isMobileView() ? 1.15 : 1.1;

      items.forEach(function (item, idx) {
        var isCenter = idx === activeIdx;
        item.style.transform = 'scale(' + (isCenter ? activeScale : 1) + ')';
        var label = item.querySelector('.mh-carousel-label');
        if (label) {
          label.classList.toggle('text-[#e91e63]', isCenter);
          label.classList.toggle('font-semibold', isCenter);
          label.classList.toggle('text-[#4b5563]', !isCenter);
        }
      });

      var canPrev = carousel.scrollLeft > 8;
      var canNext = carousel.scrollLeft + carousel.offsetWidth < carousel.scrollWidth - 8;

      if (prevWrap && prevBtn) {
        prevWrap.classList.toggle('opacity-100', canPrev);
        prevWrap.classList.toggle('opacity-0', !canPrev);
        prevWrap.classList.toggle('pointer-events-none', !canPrev);
        prevBtn.disabled = !canPrev;
      }
      if (nextWrap && nextBtn) {
        nextWrap.classList.toggle('opacity-100', canNext);
        nextWrap.classList.toggle('opacity-0', !canNext);
        nextWrap.classList.toggle('pointer-events-none', !canNext);
        nextBtn.disabled = !canNext;
      }
    }

    function centerInitial() {
      var targetIdx = isMobileView() ? 1 : Math.floor(items.length / 2);
      var target = items[targetIdx] || items[0];
      if (!target) return;
      var cRect = carousel.getBoundingClientRect();
      var tRect = target.getBoundingClientRect();
      var targetCenter = tRect.left + tRect.width / 2;
      var cCenter = cRect.left + cRect.width / 2;
      carousel.scrollLeft += targetCenter - cCenter;
      updateCarousel();
    }

    function scrollByStep(dir) {
      var mobile = isMobileView();
      var step = (mobile ? 200 : 260) + (mobile ? 0 : 32);
      carousel.scrollBy({ left: dir * step, behavior: 'smooth' });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        scrollByStep(-1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        scrollByStep(1);
      });
    }

    items.forEach(function (item) {
      item.addEventListener('click', function () {
        var cRect = carousel.getBoundingClientRect();
        var tRect = item.getBoundingClientRect();
        var delta = tRect.left + tRect.width / 2 - (cRect.left + cRect.width / 2);
        carousel.scrollBy({ left: delta, behavior: 'smooth' });
      });
    });

    centerInitial();
    setTimeout(centerInitial, 150);
    carousel.addEventListener('scroll', updateCarousel, { passive: true });
    window.addEventListener('resize', updateCarousel, { passive: true });
  }

  // ── 7. Waitlist Modal ─────────────────────────────────────────────────────
  function initWaitlistModal() {
    var modal = document.getElementById('mh-waitlist-modal');
    if (!modal) return;

    var backdrop = document.getElementById('mh-waitlist-backdrop');
    var closeBtn = document.getElementById('mh-waitlist-close');
    var modalWidget = modal.querySelector('[data-waitlist-widget]');
    var modalInput = modal.querySelector('[data-waitlist-input]');
    var isOpen = false;

    function openModal(source) {
      if (modalWidget && source) {
        modalWidget.setAttribute('data-source', source);
      }
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      isOpen = true;
      if (modalInput) {
        setTimeout(function () {
          modalInput.focus();
        }, 100);
      }
    }

    function closeModal() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      isOpen = false;
    }

    document.querySelectorAll('[data-open-waitlist]').forEach(function (trigger) {
      trigger.addEventListener('click', function (e) {
        if (trigger.tagName === 'A') {
          e.preventDefault();
        }
        var source = trigger.getAttribute('data-open-waitlist') || 'modal';
        openModal(source);
      });
    });

    if (backdrop) {
      backdrop.addEventListener('click', closeModal);
    }
    if (closeBtn) {
      closeBtn.addEventListener('click', closeModal);
    }
    document.addEventListener('keydown', function (e) {
      if (isOpen && e.key === 'Escape') {
        closeModal();
      }
    });
  }

  // ── 8. Waitlist Form Submission ───────────────────────────────────────────
  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function initWaitlistForms() {
    document.querySelectorAll('[data-waitlist-widget]').forEach(function (widget) {
      var form = widget.querySelector('[data-waitlist-form]');
      var input = widget.querySelector('[data-waitlist-input]');
      var submitBtn = widget.querySelector('[data-waitlist-submit]');
      var btnLabel = widget.querySelector('[data-waitlist-btn-label]');
      var spinner = widget.querySelector('[data-waitlist-spinner]');
      var errorEl = widget.querySelector('[data-waitlist-error]');
      var successEl = widget.querySelector('[data-waitlist-success]');
      var successTitle = widget.querySelector('[data-waitlist-success-title]');

      if (!form || !input || !submitBtn) return;

      function setError(msg) {
        if (errorEl) {
          errorEl.textContent = msg;
          errorEl.classList.remove('hidden');
        }
        input.classList.add('border-red-400');
      }

      function clearError() {
        if (errorEl) {
          errorEl.textContent = '';
          errorEl.classList.add('hidden');
        }
        input.classList.remove('border-red-400');
      }

      function setSubmitting(submitting) {
        input.disabled = submitting;
        submitBtn.disabled = submitting;
        input.classList.toggle('opacity-60', submitting);
        input.classList.toggle('cursor-not-allowed', submitting);
        submitBtn.classList.toggle('opacity-80', submitting);
        submitBtn.classList.toggle('cursor-not-allowed', submitting);

        if (btnLabel) btnLabel.classList.toggle('hidden', submitting);
        if (spinner) {
          spinner.classList.toggle('hidden', !submitting);
          spinner.classList.toggle('inline-flex', submitting);
        }
      }

      input.addEventListener('input', function () {
        if (errorEl && !errorEl.classList.contains('hidden')) {
          clearError();
        }
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearError();

        var trimmed = input.value.trim().toLowerCase();
        if (!trimmed) {
          setError(config.messages.emptyEmail);
          return;
        }
        if (!isValidEmail(trimmed)) {
          setError(config.messages.invalidEmail);
          return;
        }

        if (!config.waitlistEndpoint) {
          setError(config.messages.genericError);
          return;
        }

        setSubmitting(true);
        var source = widget.getAttribute('data-source') || 'website';

        fetch(config.waitlistEndpoint, {
          method: 'POST',
          redirect: 'follow',
          headers: { 'Content-Type': 'text/plain' },
          body: JSON.stringify({ email: trimmed, source: source }),
        })
          .then(function (res) {
            if (!res.ok) {
              throw new Error('Network error');
            }
            return res.json();
          })
          .then(function (data) {
            if (data && (data.status === 'success' || data.status === 'duplicate')) {
              form.classList.add('hidden');
              if (successTitle) {
                successTitle.textContent =
                  data.status === 'duplicate' ? config.messages.duplicate : config.messages.success;
              }
              if (successEl) {
                successEl.classList.remove('hidden');
                successEl.classList.add('flex');
              }
            } else {
              setSubmitting(false);
              setError((data && data.message) || config.messages.genericError);
            }
          })
          .catch(function () {
            setSubmitting(false);
            setError(config.messages.genericError);
          });
      });
    });
  }

  // ── 9. Cookie Consent & Cookie-Gated YouTube Embeds ───────────────────────
  function unlockYoutubeEmbeds() {
    document.querySelectorAll('[data-yt-embed]').forEach(function (wrap) {
      var placeholder = wrap.querySelector('[data-yt-placeholder]');
      var iframe = wrap.querySelector('[data-yt-iframe]');
      if (!iframe) return;
      var src = iframe.getAttribute('data-src');
      if (src && !iframe.getAttribute('src')) {
        iframe.setAttribute('src', src);
      }
      if (placeholder) placeholder.classList.add('hidden');
      iframe.classList.remove('hidden');
    });
  }

  function initCookieConsentAndEmbeds() {
    var banner = document.getElementById('mh-cookie-consent');
    var acceptBtn = document.getElementById('mh-cookie-accept');
    var rejectBtn = document.getElementById('mh-cookie-reject');
    var key = config.cookieKey || 'mh_cookie_consent';

    var stored = null;
    try {
      stored = window.localStorage.getItem(key);
    } catch (err) {
      stored = null;
    }

    if (stored === 'accepted') {
      unlockYoutubeEmbeds();
    } else if (banner && config.cookieEnabled && !stored) {
      setTimeout(function () {
        banner.classList.remove('hidden');
        banner.classList.add('mh-cookie-enter');
      }, 1500);
    }

    function saveChoice(choice) {
      try {
        window.localStorage.setItem(key, choice);
      } catch (err) {
        // ignore storage errors
      }
      if (banner) {
        banner.classList.add('hidden');
      }
      if (choice === 'accepted') {
        unlockYoutubeEmbeds();
      }
    }

    if (acceptBtn) {
      acceptBtn.addEventListener('click', function () {
        saveChoice('accepted');
      });
    }
    if (rejectBtn) {
      rejectBtn.addEventListener('click', function () {
        saveChoice('rejected');
      });
    }

    document.querySelectorAll('[data-yt-accept]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        saveChoice('accepted');
      });
    });
  }

  // ── Boot ──────────────────────────────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {
    initNavbarScroll();
    initMobileMenu();
    initSmoothScroll();
    initScrollReveals();
    initStepGroups();
    initPhoneCarousel();
    initWaitlistModal();
    initWaitlistForms();
    initCookieConsentAndEmbeds();
  });
})();
