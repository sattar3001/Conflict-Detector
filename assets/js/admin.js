jQuery(document).ready(function ($) {
    $('#pcd-scan-btn').on('click', function () {
        const $btn = $(this);
        const $results = $('#pcd-scan-results');

        $btn.prop('disabled', true).text('Scanning...');
        $results.html('<p>Scanning active plugins for potential conflicts...</p>');

        $.ajax({
            method: 'POST',
            url: PCD_Ajax.ajax_url,
            data: {
                action: 'pcd_run_scan',
                nonce: PCD_Ajax.nonce
            },
            success: function (response) {
                $btn.prop('disabled', false).text('Start Scan');
                if (response.success) {
                    let html = '<table class="widefat fixed striped"><thead><tr><th>Plugin 1</th><th>Plugin 2</th><th>Conflict Status</th></tr></thead><tbody>';
                    response.data.forEach(row => {
                        const status = row.conflict === 'Possible' ? '<span style="color:red;">Possible</span>' : '<span style="color:green;">No Conflict</span>';
                        html += `<tr><td>${row.plugin_1}</td><td>${row.plugin_2}</td><td>${status}</td></tr>`;
                    });
                    html += '</tbody></table>';
                    $results.html(html);
                } else {
                    $results.html('<p style="color:red;">Failed to complete scan.</p>');
                }
            },
            error: function () {
                $btn.prop('disabled', false).text('Start Scan');
                $results.html('<p style="color:red;">AJAX error occurred.</p>');
            }
        });
    });
});
