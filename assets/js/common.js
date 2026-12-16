/**
 * Common JavaScript
 * Normalizes default browser and HTML behaviors
 */

(function () {
  'use strict';

  // ===== Prevent Default Behaviors =====

  /**
   * Prevent form default submission
   * Add data-no-submit to forms that shouldn't submit normally
   */
  document.addEventListener('submit', function (e) {
    if (e.target.hasAttribute('data-no-submit')) {
      e.preventDefault();
    }
  });

  /**
   * Prevent context menu on elements with data-no-context
   */
  document.addEventListener('contextmenu', function (e) {
    if (e.target.closest('[data-no-context]')) {
      e.preventDefault();
    }
  });

  /**
   * Prevent drag on images with data-no-drag
   */
  document.addEventListener('dragstart', function (e) {
    if (e.target.closest('[data-no-drag]')) {
      e.preventDefault();
    }
  });

  /**
   * Prevent text selection on elements with data-no-select
   */
  document.addEventListener('selectstart', function (e) {
    if (e.target.closest('[data-no-select]')) {
      e.preventDefault();
    }
  });

  // ===== Smooth Scroll for Anchor Links =====

  document.addEventListener('click', function (e) {
    const link = e.target.closest('a[href^="#"]');
    if (!link) return;

    const targetId = link.getAttribute('href');
    if (targetId === '#' || targetId === '#!') return;

    const target = document.querySelector(targetId);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
      // Update URL without scroll jump
      history.pushState(null, null, targetId);
    }
  });

  // ===== Lazy Loading for Images =====

  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          const img = entry.target;
          if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
          }
          if (img.dataset.srcset) {
            img.srcset = img.dataset.srcset;
            img.removeAttribute('data-srcset');
          }
          imageObserver.unobserve(img);
        }
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('img[data-src]').forEach(function (img) {
        imageObserver.observe(img);
      });
    });
  }

  // ===== External Links =====

  document.addEventListener('click', function (e) {
    const link = e.target.closest('a');
    if (!link) return;

    const href = link.getAttribute('href');
    if (!href) return;

    // Open external links in new tab
    if (href.startsWith('http') && !href.startsWith(window.location.origin)) {
      link.setAttribute('target', '_blank');
      link.setAttribute('rel', 'noopener noreferrer');
    }
  });

  // ===== Focus Management =====

  /**
   * Trap focus within modal or overlay
   * Usage: <div data-focus-trap>...</div>
   */
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Tab') return;

    const trap = document.querySelector('[data-focus-trap]');
    if (!trap) return;

    const focusable = trap.querySelectorAll(
      'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );

    if (focusable.length === 0) return;

    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    if (e.shiftKey) {
      if (document.activeElement === first) {
        last.focus();
        e.preventDefault();
      }
    } else {
      if (document.activeElement === last) {
        first.focus();
        e.preventDefault();
      }
    }
  });

  // ===== Prevent Double Click on Buttons =====

  document.addEventListener('click', function (e) {
    const button = e.target.closest('button, input[type="submit"]');
    if (!button) return;

    if (button.disabled) {
      e.preventDefault();
      e.stopPropagation();
      return;
    }

    // Disable button after click to prevent double submission
    if (button.hasAttribute('data-prevent-double')) {
      button.disabled = true;
      setTimeout(function () {
        button.disabled = false;
      }, 2000);
    }
  });

  // ===== Auto Resize Textarea =====

  document.addEventListener('input', function (e) {
    if (e.target.tagName !== 'TEXTAREA') return;
    if (!e.target.hasAttribute('data-auto-resize')) return;

    e.target.style.height = 'auto';
    e.target.style.height = e.target.scrollHeight + 'px';
  });

  // ===== Close on Outside Click =====

  document.addEventListener('click', function (e) {
    const closeElements = document.querySelectorAll('[data-close-outside]');
    closeElements.forEach(function (el) {
      const trigger = document.querySelector(
        '[data-toggle="' + el.id + '"]'
      );
      if (trigger && !el.contains(e.target) && !trigger.contains(e.target)) {
        el.classList.remove('is-active');
        el.setAttribute('aria-hidden', 'true');
      }
    });
  });

  // ===== Escape Key Handler =====

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;

    // Close modals
    document.querySelectorAll('[data-closeable].is-active').forEach(function (el) {
      el.classList.remove('is-active');
      el.setAttribute('aria-hidden', 'true');
    });

    // Close dropdowns
    document.querySelectorAll('[data-dropdown].is-open').forEach(function (el) {
      el.classList.remove('is-open');
    });
  });

  // ===== Prevent Zoom on Double Tap (Mobile) =====

  let lastTouchEnd = 0;
  document.addEventListener('touchend', function (e) {
    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
      e.preventDefault();
    }
    lastTouchEnd = now;
  }, { passive: false });

  // ===== Form Validation UI =====

  document.addEventListener('invalid', function (e) {
    const input = e.target;
    if (!input.hasAttribute('data-custom-validation')) return;

    e.preventDefault();
    input.classList.add('is-invalid');

    // Show error message
    const error = input.parentElement.querySelector('.error-message');
    if (error) {
      error.textContent = input.validationMessage;
      error.style.display = 'block';
    }
  }, true);

  document.addEventListener('input', function (e) {
    const input = e.target;
    if (!input.classList.contains('is-invalid')) return;

    if (input.validity.valid) {
      input.classList.remove('is-invalid');
      const error = input.parentElement.querySelector('.error-message');
      if (error) {
        error.style.display = 'none';
      }
    }
  });

  // ===== Copy to Clipboard Utility =====

  window.copyToClipboard = function (text) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(text);
    } else {
      // Fallback for older browsers
      const textarea = document.createElement('textarea');
      textarea.value = text;
      textarea.style.position = 'fixed';
      textarea.style.left = '-9999px';
      document.body.appendChild(textarea);
      textarea.select();
      try {
        document.execCommand('copy');
      } catch (err) {
        console.error('Copy failed:', err);
      }
      document.body.removeChild(textarea);
    }
  };

  // ===== Debounce & Throttle Utilities =====

  window.debounce = function (func, wait) {
    let timeout;
    return function () {
      const context = this;
      const args = arguments;
      clearTimeout(timeout);
      timeout = setTimeout(function () {
        func.apply(context, args);
      }, wait);
    };
  };

  window.throttle = function (func, limit) {
    let inThrottle;
    return function () {
      const context = this;
      const args = arguments;
      if (!inThrottle) {
        func.apply(context, args);
        inThrottle = true;
        setTimeout(function () {
          inThrottle = false;
        }, limit);
      }
    };
  };

  // ===== DOM Ready =====

  document.addEventListener('DOMContentLoaded', function () {
    // Add loaded class to body
    document.body.classList.add('is-loaded');

    // Auto-resize textareas on load
    document.querySelectorAll('textarea[data-auto-resize]').forEach(function (textarea) {
      textarea.style.height = 'auto';
      textarea.style.height = textarea.scrollHeight + 'px';
    });
  });

})();
