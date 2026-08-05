(function($) {
    'use strict';

    function receiptjet_open_print_window(html) {
        var win = window.open('', '_blank');
        if (!win) {
            alert(receiptjetAdmin.label.error);
            return;
        }
        win.document.write(html);
        win.document.close();
        win.focus();
    }

    function receiptjet_fetch_and_print(orderId) {
        $.ajax({
            url: receiptjetAdmin.ajaxUrl,
            type: 'POST',
            data: {
                action: 'receiptjet_get_receipt',
                order_id: orderId,
                nonce: receiptjetAdmin.nonce
            },
            beforeSend: function() {
                $('.receiptjet-print-btn, .receiptjet-print-btn-small, .receiptjet-print-btn-front').prop('disabled', true);
            },
            success: function(response) {
                if (response.success && response.data.html) {
                    receiptjet_open_print_window(response.data.html);
                } else {
                    alert(receiptjetAdmin.label.error);
                }
            },
            error: function() {
                alert(receiptjetAdmin.label.error);
            },
            complete: function() {
                $('.receiptjet-print-btn, .receiptjet-print-btn-small, .receiptjet-print-btn-front').prop('disabled', false);
            }
        });
    }

    function receiptjet_fetch_and_preview(orderId) {
        $.ajax({
            url: receiptjetAdmin.ajaxUrl,
            type: 'POST',
            data: {
                action: 'receiptjet_get_receipt',
                order_id: orderId,
                nonce: receiptjetAdmin.nonce
            },
            success: function(response) {
                if (response.success && response.data.html) {
                    var win = window.open('', '_blank');
                    if (!win) return;
                    win.document.write(response.data.html.replace(
                        '<script>window.onload = function() { window.print(); }<\/script>',
                        ''
                    ));
                    win.document.close();
                    win.focus();
                }
            }
        });
    }

    $(document).on('click', '.receiptjet-print-btn, .receiptjet-print-btn-small, .receiptjet-print-btn-front', function(e) {
        e.preventDefault();
        var orderId = $(this).data('order-id');
        if (orderId) {
            receiptjet_fetch_and_print(orderId);
        }
    });

    $(document).on('click', '.receiptjet-preview-btn', function(e) {
        e.preventDefault();
        var orderId = $(this).data('order-id');
        if (orderId) {
            receiptjet_fetch_and_preview(orderId);
        }
    });

    var $bulkPrintBtn = $('#receiptjet-bulk-print-btn');
    if ($bulkPrintBtn.length) {
        $bulkPrintBtn.on('click', function(e) {
            e.preventDefault();
            var ids = $(this).data('order-ids');
            if (!ids || !ids.length) return;

            $.ajax({
                url: receiptjetAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'receiptjet_get_bulk_receipts',
                    order_ids: ids,
                    nonce: receiptjetAdmin.nonce
                },
                success: function(response) {
                    if (response.success && response.data.html) {
                        receiptjet_open_print_window(response.data.html);
                    } else {
                        alert(receiptjetAdmin.label.error);
                    }
                },
                error: function() {
                    alert(receiptjetAdmin.label.error);
                }
            });
        });
    }

    var frame;
    $('#receiptjet-upload-header').on('click', function(e) {
        e.preventDefault();
        if (frame) {
            frame.open();
            return;
        }
        frame = wp.media({
            title: receiptjetAdmin.mediaTitle || 'Select Logo',
            multiple: false,
            library: { type: 'image' }
        });
        frame.on('select', function() {
            var attachment = frame.state().get('selection').first().toJSON();
            $('#receiptjet_header_image').val(attachment.id);
            $('#receiptjet-header-preview').html(
                '<img src="' + attachment.url + '" style="max-width:200px;height:auto;display:block;margin-bottom:8px;">'
            );
            $('#receiptjet-remove-header').show();
        });
        frame.open();
    });

    $('#receiptjet-remove-header').on('click', function(e) {
        e.preventDefault();
        $('#receiptjet_header_image').val('');
        $('#receiptjet-header-preview').empty();
        $(this).hide();
    });

    jQuery('.wp-list-table tbody').sortable({
        items: 'tr:not(.no-items)',
        cursor: 'grab',
        axis: 'y',
        handle: '.receiptjet-drag-handle',
        placeholder: 'ui-sortable-placeholder',
        update: function() {
            var ids = [];
            jQuery('.wp-list-table tbody tr').each(function() {
                var id = jQuery(this).attr('id').replace('post-', '');
                if (id) ids.push(parseInt(id));
            });
            if (ids.length && typeof receiptjetAdmin !== 'undefined') {
                jQuery.ajax({
                    url: receiptjetAdmin.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'receiptjet_save_rule_order',
                        rule_ids: ids,
                        nonce: receiptjetAdmin.nonce
                    }
                });
            }
        }
    });

})(jQuery);
