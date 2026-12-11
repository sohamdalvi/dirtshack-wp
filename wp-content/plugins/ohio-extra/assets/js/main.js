jQuery(function ($) {

    // Ohio Hub
    if ($('.clb-hub').length) {
        // Tabs
        jQuery(".clb-hub #tabs > ul a").on('click', function () {
            jQuery(".clb-hub #tabs > ul a").removeClass('selected');
            jQuery(this).addClass('selected');

            jQuery('.clb-hub #tabs .tab-item').hide();
            jQuery(jQuery(this).attr('href')).show();

            // Keep the open tab in the URL, so a refresh or a copied link opens the same tab
            if ( window.history.replaceState && /^#tabs-\d+$/.test( jQuery(this).attr('href') ) ) {
                window.history.replaceState( null, '', jQuery(this).attr('href') );
            }

            return false;
        });

        // Open a dashboard tab from the URL hash, e.g. admin.php?page=ohio_hub#tabs-4 (System Status)
        if ( /^#tabs-\d+$/.test( window.location.hash ) ) {
            var $hashTab = jQuery('.clb-nav-inner [href="' + window.location.hash + '"]');
            if ( $hashTab.length ) $hashTab.trigger('click');
        }

        jQuery('#check-issues').on('click', function(e) {
            e.preventDefault();
            document.querySelector('.clb-nav-inner [href="#tabs-4"]').click();
        });

        // Dashboard/Settings license activation notice - dismiss for 30 days via cookie
        var $dashboardActivationNotice = $('.clb-hub .notice-ohio-info');

        if ($dashboardActivationNotice.length) {
            $dashboardActivationNotice.on('click', '.notice-dismiss', function () {
                var expires = new Date();
                expires.setTime(expires.getTime() + (30 * 24 * 60 * 60 * 1000));
                document.cookie = 'ohio_license_notice_dismissed=1; expires=' + expires.toUTCString() + '; path=/';

                $dashboardActivationNotice.fadeOut(200, function () {
                    $(this).remove();
                });
            });
        }

        // Accordion
        var accordion = $('.clb-hub #accordion');
        var items = accordion.find('.accordionItem');
        var contents = accordion.find('.accordionItem_content');

        var toggle = function (num) {
            var opened = accordion.find('.visible');
            var content = accordion.find('.accordionItem_content').eq(num);

            if (!items.eq(num).hasClass('active')) {
                items.removeClass('active').eq(num).addClass('active');

                setTimeout(function () {
                    content.css('height', '').addClass('no-transition visible');
                    let height = content.outerHeight() + 'px';
                    content.removeClass('no-transition visible').css('height', '0px');

                    setTimeout(function () {
                        opened.removeClass('visible no-transition').css('height', '0px');
                        content.addClass('visible').css('height', height);

                        accordion.find('.accordionItem_title .accordionItem_control i').removeClass('dashicons-minus').addClass('dashicons-plus-alt2');
                        accordion.find('.accordionItem_title').eq(num).find('.accordionItem_control i').removeClass('dashicons-plus-alt2').addClass('dashicons-minus');
                    }, 30);
                }, 30);
            } else {
                items.eq(num).removeClass('active');
                items.eq(num).find('.accordionItem_content.visible').removeClass('visible').css('height', '0px');
                items.eq(num).find('.accordionItem_title .accordionItem_control i').removeClass('dashicons-minus').addClass('dashicons-plus-alt2');
            }
        };

        accordion.find('.accordionItem_title').each(function (i) {
            $(this).on('click', function () { toggle(i); });
        });

        contents.attr('style', 'height:0;overflow:hidden');

        // Activation button
        $('#ohio-activate-theme-license').on('click', function () {
            if ($(this).attr('loading')) {
                return false;
            }

			const popupWindow = window.open(
				'https://demo.clbthemes.com/v1/activate?product=ohio',
				'Theme activation',
				'resizable,width=840,height=570'
			);

			/**
			 * 
			 * @param {MessageEvent} e 
			 * @returns
			 */
			const messageListener = (e) => {
				const licenseJSON = e.data;

				let license;
				try {
					license = JSON.parse(licenseJSON);
				} catch (e) {
					// Not a license
					return;
				}

				if (!license?.code) {
					// Not a license
					return;
				}

				popupWindow.close();
				$(this).attr('loading', true).addClass('btn-spinner').text(((window.ohioExtraL10n||{}).proceeding||'Proceeding..'));

				jQuery.post(window.ajaxurl, {
					action: 'ohio_save_license_code',
					license: licenseJSON
				}, () => {
					window.location.reload();
				});

				window.removeEventListener('message', messageListener);
			};

			window.addEventListener('message', messageListener);

            return false;
        });

        $('#ohio-remove-theme-license').on('click', function () {
            if ($(this).attr('loading')) {
                return false;
            }

            $(this).attr('loading', true).addClass('btn-spinner').text(((window.ohioExtraL10n||{}).deactivating||'Deactivating..'));

            jQuery.post(window.ajaxurl, { 'action': 'ohio_remove_license_code' }, () => {
                window.location.reload();
            });
        });

        jQuery('#sync-languages-action').on('click', function () {
            if (!confirm('It will take all non-empty global settings from the main language and apply them to the current. This action cannot be undone. Are you sure?')) return;

            jQuery.post(window.ajaxurl, {
                'action': 'ohio_sync_settings_with_main_lang',
                'current_lang': jQuery(this).attr('lang-code')
            }, (res) => {
                if (res != 'OK') alert('Can\'t sync languages. An unknown error has occurred');
                window.location.reload();
            });
        });

        jQuery('#export_theme_settings').on('click', function(e) {
            e.preventDefault();

            if (this.classList.contains('btn-spinner')) return;
            this.classList.add('btn-spinner');

            jQuery.post(window.ajaxurl, {
                action: 'ohio_export_theme_settings'
            }, response => {
                const link = document.createElement('a');
                const file = new Blob([response], { type: 'application/json' });
                link.href = URL.createObjectURL(file);
                link.download = `ohio_setting_export_${new Date().toISOString()}.json`;
                link.click();
                URL.revokeObjectURL(link.href);
                
                this.classList.remove('btn-spinner');
            });
        });

        const submitButton = document.querySelector('#settings_import_submit');
        const triggerButton = document.querySelector('#settings_import_file_trigger');
        jQuery(triggerButton).on('click', function() {
            const file = document.querySelector('#settings_import_file');
            file.click();
            file.addEventListener('change', function(e) {
                if (this.files.length) {
                    const fileName = this.files[0].name;
                    triggerButton.style = "display: none;";
                    submitButton.style = '';
                    submitButton.innerText = `Import ${fileName.length > 50 ? fileName.slice(0, 50) + '...' : fileName}`;
                }
            });
        });

        jQuery('#import_theme_settings').on('submit', function(e) {
            e.preventDefault();
            const submitButton = document.querySelector('#settings_import_submit');

            if (submitButton.classList.contains('btn-spinner')) {
                return;
            }

            submitButton.classList.add('btn-spinner');
            const data = new FormData(this);
            data.append('action', 'ohio_import_theme_settings');

            jQuery.post({
                url: window.ajaxurl,
                processData: false,
                contentType: false,
                enctype: 'multipart/form-data',
            }, data, () => {
                $('.notice.o-notice.o-notice-settings.notice-success').addClass('visible');

                setTimeout(() => {
                    window.location.reload();
                }, 500);
            });
        });

        jQuery('#reset_theme_settings').on('click', function(e) {
            e.preventDefault();

            if (this.classList.contains('btn-spinner')) return;
            this.classList.add('btn-spinner');


            if (confirm('Are you sure you want to reset your settings? This process is irreversible unless you\'ve made a backup.')) {
                jQuery.post(window.ajaxurl, {
                    action: 'ohio_reset_theme_settings',
                    '_wpnonce': jQuery(this).data('nonce'),
                }, () => {
                    window.location.reload();
                })
            }
        });

        // Check actual theme version
        jQuery.post(window.ajaxurl, { 'action': 'ohio_check_last_version' }, (response) => {
            let data = JSON.parse(response);

            if (versionCompare(data.current, data.actual) < 0) {
                $('#ohio-version-table-placeholder').text(data.actual);
                $('#ohio-version-table-value').find('mark').removeClass('yes').addClass('no');
                $('#ohio-version-table-value').find('.ohio-new-version-available').show();
            }
        });

        // Demo Import page: warn when its System Status tab (#tabs-2) reports a problem
        if ($('.clb-importer #tabs-2 .error').length) {
            var l10n = window.ohioExtraL10n || {};
            $('.wp-header-end').after('<div class="notice o-notice warning is-dismissible"><i class="bi bi-exclamation-triangle"></i><div class="holder"><p class="title">' + (l10n.systemStatusTitle || 'System status') + '</p> ' + (l10n.systemStatusText || 'Your server doesn\'t meet some requirements, which could cause issues while importing demos.') + ' <a href="#tabs-2" class="js-open-system-status">' + (l10n.systemStatusLink || 'Check System Status') + '</a></div></div>');
            $(document).trigger('wp-updates-notice-added');

            $(document).on('click', '.js-open-system-status', function (e) {
                e.preventDefault();
                $('.clb-nav-inner [href="#tabs-2"]').trigger('click');
            });
        }

        jQuery('#get-system-report').on('click', function(e) {
            e.preventDefault();

            const systemReportContent = document.getElementById('system-report');
            systemReportContent.setAttribute('style', '');
            systemReportContent.focus();
            systemReportContent.select();
        });

        jQuery('#sync-support-status').on('click', function(e) {
            e.preventDefault();

            if (confirm('Sync current support status?')) {
                jQuery.post(window.ajaxurl, {
                    action: 'ohio_update_supported_until'
                }, () => {
                    window.location.reload();
                });
            }
        });
    }

    // Save settings
    $('#fake-publishing-action .button-publish').on('click', function () {
        $(this).addClass('btn-spinner').text(((window.ohioExtraL10n||{}).saving||'Saving..'));
        $('input#publish').trigger('click');
        return false;
    });

    $('.clb-hub .acf-settings-wrap form#post').on('submit', function (e) {
        e.preventDefault();
        var form = $(this);
        var actionUrl = form.attr('action');
        var $saveButton = $('#fake-publishing-action .button-publish');
        var $successNotice = $('.notice.o-notice.o-notice-settings.notice-success');
        var $errorNotice = $('.notice.o-notice.o-notice-settings.notice-error');
        var defaultErrorText = $errorNotice.data('default-text') || $errorNotice.find('.holder').text().trim();
        $errorNotice.data('default-text', defaultErrorText);

        $('.acf-postbox').addClass('loading');
        form.find('.acf-field.acf-error').removeClass('acf-error').find('> .acf-input > .acf-notice.-error').remove();

        var finish = function () {
            $('.acf-postbox').removeClass('loading');
            $saveButton.removeClass('btn-spinner').text('Save Changes');
        };

        var showError = function (message) {
            $errorNotice.find('.holder').text(message || defaultErrorText);
            $errorNotice.addClass('visible');
            setTimeout(function () {
                $errorNotice.removeClass('visible');
            }, 5000);
        };

        $.ajax({
            type: "POST",
            url: actionUrl,
            data: form.serialize() + '&ohio_ajax_save=1',
            dataType: 'json',
            success(response) {
                finish();

                if (!response || !response.success) {
                    showError(response && response.data && response.data.message);
                    return;
                }

                $successNotice.addClass('visible');
                setTimeout(function () {
                    $successNotice.removeClass('visible');
                }, 3000);
            },
            error(xhr) {
                finish();

                var data = xhr.responseJSON && xhr.responseJSON.data ? xhr.responseJSON.data : null;

                // No JSON: either the login page came back (session expired) or a server error
                if (!data) {
                    var loggedOut = /id="loginform"|interim-login/.test(xhr.responseText || '');
                    showError(loggedOut ? ((window.ohioExtraL10n||{}).sessionExpired) : null);
                    return;
                }

                // Mark fields that failed validation the same way ACF does
                (data.errors || []).forEach(function (error) {
                    var $input = form.find('[name="' + error.input + '"]').first();
                    var $field = $input.closest('.acf-field');
                    if ($field.length) {
                        $field.addClass('acf-error');
                        $field.find('> .acf-input').prepend('<div class="acf-notice -error acf-error-message"><p>' + $('<div>').text(error.message).html() + '</p></div>');
                    }
                });

                showError(data.message);
            }
        });
    });

    function versionCompare(v1, v2, options) {
        var lexicographical = options && options.lexicographical,
            zeroExtend = options && options.zeroExtend,
            v1parts = v1.split('.'),
            v2parts = v2.split('.');

        function isValidPart(x) {
            return (lexicographical ? /^\d+[A-Za-z]*$/ : /^\d+$/).test(x);
        }

        if (!v1parts.every(isValidPart) || !v2parts.every(isValidPart)) {
            return NaN;
        }

        if (zeroExtend) {
            while (v1parts.length < v2parts.length) v1parts.push("0");
            while (v2parts.length < v1parts.length) v2parts.push("0");
        }

        if (!lexicographical) {
            v1parts = v1parts.map(Number);
            v2parts = v2parts.map(Number);
        }

        for (var i = 0; i < v1parts.length; ++i) {
            if (v2parts.length == i) {
                return 1;
            }

            if (v1parts[i] == v2parts[i]) {
                continue;
            }
            else if (v1parts[i] > v2parts[i]) {
                return 1;
            }
            else {
                return -1;
            }
        }

        if (v1parts.length != v2parts.length) {
            return -1;
        }

        return 0;
    }

    $(document).ready(function () {
        // ACF fields preloader
        $('.acf-postbox').addClass('visible');
        $(window).unbind('beforeunload');
        $('.notice.o-notice.o-notice-settings button.notice-dismiss')
            .off('click')
            .on('click', function () {
                $(this).parent('.notice.o-notice.o-notice-settings').removeClass('visible');
            });

        $('.o-notice.activation').removeClass('-hidden');
    });

    $(".clb-steps-item:first-child").on({
        mouseenter: function () {
            $('.toplevel_page_ohio_hub').addClass('visible');
        },
        mouseleave: function () {
            $('.toplevel_page_ohio_hub').removeClass('visible');
        }
    });
});
