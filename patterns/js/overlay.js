/*!
 * overlay.js
 * API global: window.Notify
 * Methods:
 *  - Notify.showLoader(text)
 *  - Notify.hideLoader()
 *  - Notify.showSuccess(message, options)
 *  - Notify.showError(message, options)
 *
 * options: { autoHide: true|false, timeout: ms, title: string }
 */

(function(window, document, $) {
    'use strict';

    if (!$) {
        console.error('overlay.js requires jQuery. Inclui jQuery antes deste ficheiro.');
        return;
    }

    var $loader = $('#overlayLoader');
    var $loaderText = $('#overlayLoaderText');

    var $success = $('#overlaySuccess');
    var $successTitle = $('#overlaySuccessTitle');
    var $successText = $('#overlaySuccessText');

    var $error = $('#overlayError');
    var $errorTitle = $('#overlayErrorTitle');
    var $errorText = $('#overlayErrorText');

    // close buttons
    $(document).on('click', '[data-overlay-close]', function(e) {
        e.preventDefault();
        closeAllMessages();
    });

    // clicking on backdrop closes messages (but not loader)
    $(document).on('click', '.overlay__backdrop', function(e) {
        var $parent = $(this).closest('.overlay');
        if ($parent.is($success) || $parent.is($error)) {
            closeAllMessages();
        }
    });

    function ariaShow($el) {
        $el.removeClass('overlay--hidden').attr('aria-hidden', 'false');
    }
    function ariaHide($el) {
        $el.addClass('overlay--hidden').attr('aria-hidden', 'true');
    }

    var successTimer = null;
    var errorTimer = null;

    function closeAllMessages() {
        ariaHide($success);
        ariaHide($error);
        if (successTimer) {
            clearTimeout(successTimer);
            successTimer = null;
        }
        if (errorTimer) {
            clearTimeout(errorTimer);
            errorTimer = null;
        }
    }

    // Public API
    var Notify = {
        showLoader: function(text) {
            if (typeof text === 'string' && text.trim().length) {
                $loaderText.text(text);
            } else {
                $loaderText.text('A carregar...');
            }
            ariaHide($success);
            ariaHide($error);
            ariaShow($loader);
        },
        hideLoader: function() {
            ariaHide($loader);
        },
        showSuccess: function(message, options) {
            options = options || {};
            var title = options.title || 'Sucesso';
            var autoHide = (typeof options.autoHide === 'boolean') ? options.autoHide : true;
            var timeout = typeof options.timeout === 'number' ? options.timeout : 2500;

            closeAllMessages();
            $successTitle.text(title);
            $successText.text(message || '');
            ariaShow($success);

            if (autoHide) {
                if (successTimer) clearTimeout(successTimer);
                successTimer = setTimeout(function() {
                    ariaHide($success);
                    successTimer = null;
                }, timeout);
            }
        },
        showError: function(message, options) {
            options = options || {};
            var title = options.title || 'Erro';
            var autoHide = (typeof options.autoHide === 'boolean') ? options.autoHide : false;
            var timeout = typeof options.timeout === 'number' ? options.timeout : 5000;

            closeAllMessages();
            $errorTitle.text(title);
            $errorText.text(message || '');
            ariaShow($error);

            if (autoHide) {
                if (errorTimer) clearTimeout(errorTimer);
                errorTimer = setTimeout(function() {
                    ariaHide($error);
                    errorTimer = null;
                }, timeout);
            }
        }
    };

    // Expor globalmente
    window.Notify = Notify;

    // For accessibility: pressing Escape closes messages
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' || e.keyCode === 27) {
            closeAllMessages();
        }
    });

})(window, document, window.jQuery);