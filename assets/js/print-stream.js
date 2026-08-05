(function($) {
    'use strict';

    var pollingInterval = null;
    var isPrinting = false;

    function receiptjet_open_print_window(html) {
        var win = window.open('', '_blank');
        if (!win) {
            return false;
        }
        win.document.write(html);
        win.document.close();
        win.focus();
        return true;
    }

    function receiptjet_poll() {
        if (isPrinting) {
            return;
        }

        $.ajax({
            url: receiptjetStream.ajaxUrl,
            type: 'POST',
            data: {
                action: 'receiptjet_poll',
                nonce: receiptjetStream.nonce
            },
            success: function(response) {
                if (!response.success || !response.data.html) {
                    return;
                }

                isPrinting = true;

                var jobId = response.data.job_id || 0;
                var opened = receiptjet_open_print_window(response.data.html);

                if (opened && jobId) {
                    setTimeout(function() {
                        $.ajax({
                            url: receiptjetStream.ajaxUrl,
                            type: 'POST',
                            data: {
                                action: 'receiptjet_mark_printed',
                                job_id: jobId,
                                nonce: receiptjetStream.nonce
                            }
                        });
                    }, 1000);
                }

                setTimeout(function() {
                    isPrinting = false;
                }, 5000);
            }
        });
    }

    function receiptjet_start_stream() {
        if (pollingInterval) {
            return;
        }

        var interval = parseInt(receiptjetStream.interval, 10) || 5000;
        pollingInterval = setInterval(receiptjet_poll, interval);

        receiptjet_poll();
    }

    function receiptjet_stop_stream() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    }

    $(document).ready(function() {
        if (typeof receiptjetStream !== 'undefined' && receiptjetStream.enabled === '1') {
            receiptjet_start_stream();
        }
    });

})(jQuery);
