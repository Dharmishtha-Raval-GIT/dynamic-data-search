(function( $ ) {
    'use strict';
    /**
	 * All of the code for your public-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 */
    jQuery(document).ready(function ($) {
        let ddsp_typingTimer;
        const ddsp_doneTypingInterval = 300;
        let ddsp_lastKeyword = ''; // track last searched keyword

        // Primary plugin input (shortcode AJAX)
        const $ddsp_ajaxInput = $('#ddsp-input-btn');
        const $ddsp_resultBox = $('.ddsp-search_result');
        const $ddsp_ajaxCloseBtn = $('#ddsp-close-btn');
        const $ddsp_searchIcon = $('#ddsp-search-btn'); // shared icon id

        // Custom/default template input (non-AJAX or separate behavior)
        const $ddsp_customInput = $('.ddsp-cus-search-tmp-bar').first();
        const $ddsp_customCloseBtn = $('#ddsp-close-btn'); // same id used in your template

        // set aria-data if results container exists
        if ($ddsp_resultBox.length) {
            $ddsp_resultBox.attr('aria-data', 'polite');
        }
        if ($ddsp_ajaxCloseBtn.length) {
            $ddsp_ajaxCloseBtn.addClass('ddsp-hide');
        }

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) clearTimeout(ddsp_typingTimer);
        });

        // Safe triggerDataSearch expects a string; if undefined we'll guard before calling
        function triggerDataSearch(keyword, force = false) {
            if (typeof keyword !== 'string') return;

            const ddsp_trimmedKeyword = keyword.trim();

            if (ddsp_trimmedKeyword.length <= 2) {
                if ($ddsp_resultBox.length) $ddsp_resultBox.html('<p>Please enter at least 3 characters</p>');
                if ($ddsp_ajaxCloseBtn.length) $ddsp_ajaxCloseBtn.addClass('ddsp-hide');
                if ($ddsp_searchIcon.length) $ddsp_searchIcon.removeClass('ddsp-hide');
                ddsp_lastKeyword = '';
                return;
            }

            if (!force && ddsp_trimmedKeyword === ddsp_lastKeyword) return;
            ddsp_lastKeyword = ddsp_trimmedKeyword;

            $.ajax({
                url: ddsp_search_ajax_obj.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'ddsp_data_search_callback',
                    nonce: ddsp_search_ajax_obj.nonce,
                    keyword: ddsp_trimmedKeyword
                },
                beforeSend: function () {
                    if ($ddsp_resultBox.length) $ddsp_resultBox.html('<i class="ddsp-fa fa-spinner fa-spin"></i>');
                }
            })
            .done(function (response) {
                if (response && response.success && response.data && typeof response.data === 'object') {
                    let html = response.data.html || '';
                    const ddsp_total = Number(response.data.total_results) || 0;

                    if (ddsp_total > 2) {
                        html += `
                            <div class="ddsp-view-all-wrap">
                                <a href="${ddsp_search_ajax_obj.site_url}?s=${encodeURIComponent(ddsp_lastKeyword)}" class="ddsp-view-all-btn" target="_blank" rel="noopener">
                                    View All Results
                                </a>
                            </div>
                        `;
                    }

                    if ($ddsp_resultBox.length) $ddsp_resultBox.html(html);
                    if ($ddsp_searchIcon.length) $ddsp_searchIcon.addClass('ddsp-hide');
                    if ($ddsp_ajaxCloseBtn.length) $ddsp_ajaxCloseBtn.removeClass('ddsp-hide');
                } else {
                    if ($ddsp_resultBox.length) $ddsp_resultBox.html('<p>No results found.</p>');
                }
            })
            .fail(function () {
                if ($ddsp_resultBox.length) $ddsp_resultBox.html('<p>Something went wrong. Please try again.</p>');
                if ($ddsp_ajaxCloseBtn.length) $ddsp_ajaxCloseBtn.addClass('ddsp-hide');
                if ($ddsp_searchIcon.length) $ddsp_searchIcon.removeClass('ddsp-hide');
            });
        }

        // ——— Bindings only for AJAX input (shortcode/data search) ———
        if ($ddsp_ajaxInput.length) {
            $ddsp_ajaxInput.on('keyup', function () {
                clearTimeout(ddsp_typingTimer);
                ddsp_typingTimer = setTimeout(() => {
                    triggerDataSearch($ddsp_ajaxInput.val());
                }, ddsp_doneTypingInterval);
            });

            $ddsp_ajaxInput.on('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    clearTimeout(ddsp_typingTimer);
                    triggerDataSearch($ddsp_ajaxInput.val(), true);
                }
            });
        }

        // ——— Shared click handler for the search icon ———
        // Decides which flow to follow based on presence of AJAX input
        $ddsp_searchIcon.on('click', function (e) {
            e.preventDefault();
            clearTimeout(ddsp_typingTimer);

            // 1) If AJAX input exists on the page -> use data-search
            if ($ddsp_ajaxInput.length) {
                // guard against undefined .val()
                const ddsp_val = typeof $ddsp_ajaxInput.val() === 'string' ? $ddsp_ajaxInput.val() : '';
                triggerDataSearch(ddsp_val, true);
                return;
            }

            // 2) Otherwise, fall back to custom/default search input behavior (redirect)
            if ($ddsp_customInput.length) {
                const kw = (typeof $ddsp_customInput.val() === 'string') ? $ddsp_customInput.val().trim() : '';
                if (!kw || kw.length < 3) {
                    // keep friendly UI — map to same message as AJAX
                    // prefer UI message instead of alert if you have a result box
                    if ($ddsp_resultBox.length) {
                        $ddsp_resultBox.html('<p>Please enter at least 3 characters</p>');
                    } else {
                        alert('Please enter at least 3 characters');
                    }
                    return;
                }

                // redirect to WP search results page (default get param)
                window.location.href = ddsp_search_ajax_obj.site_url + '?s=' + encodeURIComponent(kw);
                return;
            }

            // 3) fallback: if nothing matches, just submit the nearest form (very defensive)
            const $ddsp_form = $(this).closest('form');
            if ($ddsp_form.length) {
                $ddsp_form.submit();
            }
        });

        // ——— Close buttons ———
        // AJAX close
        if ($ddsp_ajaxCloseBtn.length) {
            $ddsp_ajaxCloseBtn.on('click', function (e) {
                e.preventDefault();
                if ($ddsp_ajaxInput.length) $ddsp_ajaxInput.val('');
                if ($ddsp_resultBox.length) $ddsp_resultBox.empty();
                $(this).addClass('ddsp-hide');
                if ($ddsp_searchIcon.length) $ddsp_searchIcon.removeClass('ddsp-hide');
                ddsp_lastKeyword = '';
            });
        }

        // Custom close (if same id used, above will handle it; this is just defensive)
        if ($ddsp_customCloseBtn.length && $ddsp_customInput.length) {
            $ddsp_customCloseBtn.on('click', function (e) {
                e.preventDefault();
                $ddsp_customInput.val('');
            });
        }

        // ——— Load more button handler (unchanged) ———
        $(document).on('click', '.ddsp-load-more-btn', function (e) {
            e.preventDefault();
            const ddsp_button = $(this);
            const page = parseInt(ddsp_button.attr('data-page')) + 1;
            const max = parseInt(ddsp_button.attr('data-max'));
            const postType = ddsp_button.attr('data-type');
            const keyword = ddsp_button.attr('data-keyword');

            $.ajax({
                url: ddsp_search_ajax_obj.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'ddsp_load_more_results',
                    nonce: ddsp_search_ajax_obj.nonce,
                    page: page,
                    post_type: postType,
                    keyword: keyword
                },
                beforeSend: function () {
                    ddsp_button.text('Loading...').prop('disabled', true);
                },
                success: function (response) {
                    if (response && response.success && response.data && response.data.html) {
                        const html = response.data.html;
                        if (html.trim() !== '') {
                            ddsp_button.closest('.ddsp-search-group').find('.ddsp-search-grid, .ddsp-search-list ul').append(html);
                            ddsp_button.attr('data-page', page);
                            ddsp_button.text('Load More').prop('disabled', false);

                            if (page >= max) {
                                ddsp_button.closest('.ddsp-load-more-wrap').remove();
                            }
                        } else {
                            ddsp_button.closest('.ddsp-load-more-wrap').remove();
                        }
                    } else {
                        ddsp_button.closest('.ddsp-load-more-wrap').remove();
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    ddsp_button.text('Error! Try again').prop('disabled', false);
                }
            });
        });
    });
})( jQuery );