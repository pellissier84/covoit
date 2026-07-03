/**
 * 1. DEFINITIONS GLOBALES 
 */

window.notify = function(message, type) {
    var $banner = $('#ajax-notification');
    if ($banner.length === 0) return;

    var alertClass = (type === 'success') ? 'alert-success' : 
                     (type === 'error') ? 'alert-danger' : 'alert-info';

    $banner.removeClass('alert-success alert-danger alert-info')
        .addClass(alertClass)
        .find('#notification-text').text(message);

    $banner.stop(true, true).slideDown();

    if (type !== 'error') {
        setTimeout(function() { $banner.slideUp(); }, 5000);
    }
};

window.executeNotify = function(msg, type) {
    if (window.notify) {
        window.notify(msg, type);
    } else {
        setTimeout(function() { window.notify(msg, type); }, 500);
    }
};

window.initFlashes = function(flashes) {
    for (var type in flashes) {
        if (flashes.hasOwnProperty(type)) {
            var jsType = (type === 'error' || type === 'danger') ? 'error' : 'success';
            var messages = flashes[type];
            if (Array.isArray(messages)) {
                messages.forEach(function(msg) { window.executeNotify(msg, jsType); });
            } else {
                window.executeNotify(messages, jsType);
            }
        }
    }
};

/**
 * LOGIQUE D'INITIALISATION DU PSEUDO 
 */
window.initPseudoChecker = function(inputSelector, checkUrl) {
    var $field = $(inputSelector);
    if ($field.length === 0) return;

    var $submitBtn = $field.closest('form').find('button[type="submit"]');

    function toggleSubmit(isValid) {
        $submitBtn.prop('disabled', !isValid).css('opacity', isValid ? '1' : '0.6');
    }

    $field.on('blur', function() {
        var pseudo = $field.val().trim();
        if (pseudo.length < 3) {
            $field.addClass('is-invalid');
            toggleSubmit(false);
            return;
        }

        $.get(checkUrl, {pseudo: pseudo}, function(data) {
            if (data.success === false) {
                window.notify(data.message, 'error');
                $field.addClass('is-invalid').removeClass('is-valid');
                $field.parent().find('.invalid-feedback').remove();
                $field.after('<div class="invalid-feedback">' + data.message + '</div>');
                toggleSubmit(false);
            } else {
                $field.removeClass('is-invalid').addClass('is-valid');
                $field.parent().find('.invalid-feedback').remove();
                toggleSubmit(true);
            }
        });
    });
};

/**
 * 2. LOGIQUE DEPENDANT DU DOM (Dans un seul ready)
 */
$(document).ready(function() {
    console.log('✅ recherche.js opérationnel');

    // Message de bienvenue sur la page recherche
    if (window.location.pathname.includes('recherche')) {
        setTimeout(function() {
            window.notify('Système de recherche prêt ', 'info');
        }, 300);
    }

    // Gestion de la Recherche AJAX
    $(document).on('submit', '#search-form', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $results = $('#search-results-container');
        const $btn = $('#search-btn');

        

        // --- 2. ENVOI AJAX (Si tout est bon) ---

        $.ajax({
            url: $form.attr('action') || $form.data('ajax-url'),
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            beforeSend: function() { $btn.prop('disabled', true).text('Recherche...'); },
            success: function(response) {
                window.notify(response.message, response.success ? 'success' : 'error');
                if (response.success && response.html) {
                    $results.hide().html(response.html).fadeIn();
                }
            },
            error: function() { window.notify('Erreur de connexion au serveur', 'error'); },
            complete: function() { $btn.prop('disabled', false).text('🔍 Rechercher des voyages'); }
        });
     });
    

    // Autocomplete des villes
    $(document).on('input', '.autocomplete', function() {
        const $input = $(this);
        const term = $input.val().trim();
        const url = $input.data('url');

        if (term.length < 2) {
            $('.autocomplete-suggestions').remove();
            return;
        }

        $.getJSON(url, { term: term }, function(data) {
            $('.autocomplete-suggestions').remove();
            const $list = $('<div class="autocomplete-suggestions"></div>');
            const offset = $input.offset();
            
            $list.css({
                top: offset.top + $input.outerHeight(),
                left: offset.left,
                width: $input.outerWidth(),
                position: 'absolute',
                zIndex: 1000,
                background: '#fff',
                border: '1px solid #ccc',
                cursor: 'pointer'
            });

            $.each(data, function(i, ville) {
                $('<div class="suggestion-item p-2"></div>').text(ville).on('click', function() {
                    $input.val(ville);
                    $list.remove();
                }).appendTo($list);
            });
            $('body').append($list);
        });
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.autocomplete').length) {
            $('.autocomplete-suggestions').remove();
        }
    });
});