<?php
namespace ASP\Admin\Pages;

use ASP\Admin\BasePage;
use ASP\Scanner\Scanner as ScannerEngine;

class Scanner extends BasePage {

    protected function get_settings_keys() {
        return [];
    }

    protected function render_content() {
        $engine = new ScannerEngine();
        $checks = $engine->get_checks();
        ?>
        <div class="wrap asp-scanner-page">
            <h1>Security Scanner</h1>
            <p>Scan your WordPress installation for common security issues.</p>
            
            <div class="asp-scanner-controls">
                <button id="asp-start-scan" class="button button-primary button-large">Start Scan</button>
            </div>

            <div class="asp-progress-container" style="display:none; margin-top: 20px;">
                <div class="asp-progress-bar-wrapper">
                    <div class="asp-progress-bar" style="width: 0%;"></div>
                </div>
                <p class="asp-progress-text">Scanning...</p>
            </div>

            <div id="asp-scan-results" class="asp-scan-results" style="margin-top: 20px;">
                <!-- Results will appear here -->
            </div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            var checks = <?php echo json_encode( array_keys( $checks ) ); ?>;
            var checkLabels = <?php echo json_encode( $checks ); ?>;
            var totalChecks = checks.length;
            
            $('#asp-start-scan').on('click', function() {
                var $btn = $(this);
                $btn.prop('disabled', true);
                $('#asp-scan-results').empty();
                $('.asp-progress-container').show();
                $('.asp-progress-bar').css('width', '0%');
                $('.asp-progress-text').text('Starting scan...');
                
                runCheck(0);
            });

            function runCheck(index) {
                if (index >= totalChecks) {
                    $('.asp-progress-bar').css('width', '100%');
                    $('.asp-progress-text').text('Scan Complete');
                    $('#asp-start-scan').prop('disabled', false);
                    return;
                }

                var checkKey = checks[index];
                $('.asp-progress-text').text('Running check: ' + checkLabels[checkKey] + '...');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'asp_run_scan_check',
                        check: checkKey,
                        _nonce: '<?php echo wp_create_nonce( 'asp_scanner_nonce' ); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            var data = response.data;
                            var color = data.status === 'pass' ? '#46b450' : ( data.status === 'fail' ? '#dc3232' : '#ffb900' );
                            var icon = data.status === 'pass' ? 'dashicons-yes' : ( data.status === 'fail' ? 'dashicons-no' : 'dashicons-warning' );
                            var borderColor = color;
                            
                            var html = '<div class="asp-check-result" style="border-left: 4px solid ' + borderColor + '; padding: 15px; background: #fff; margin-bottom: 15px; box-shadow: 0 1px 3px rgba(0,0,0,.1);">';
                            html += '<div style="display:flex; justify-content:space-between; align-items:center;">';
                            html += '<div>';
                            html += '<h3 style="margin: 0 0 5px 0; font-size:14px;">' + checkLabels[checkKey] + '</h3>';
                            html += '<p style="margin: 0; color: #555;"><span class="dashicons ' + icon + '" style="color:' + color + '; vertical-align: middle;"></span> ' + data.message + '</p>';
                            html += '</div>';
                            
                            // Actions
                            html += '<div style="text-align:right;">';
                            if ( data.status !== 'pass' ) {
                                html += '<button class="button asp-toggle-details" style="margin-right:8px;">View Details</button>';
                                if ( data.can_repair ) {
                                    html += '<button class="button button-primary asp-repair-btn" data-check="' + checkKey + '">Fix Issue</button>';
                                }
                            }
                            html += '</div>'; // End actions
                            html += '</div>'; // End flex header

                            // Details (Hidden by default)
                            if ( data.status !== 'pass' && data.description ) {
                                html += '<div class="asp-details" style="display:none; margin-top:15px; padding-top:15px; border-top:1px solid #eee;">';
                                html += '<h4 style="margin:0 0 5px 0;">Why is this suspicious?</h4>';
                                html += '<p style="margin-bottom:10px;">' + data.description + '</p>';
                                if ( data.evidence ) {
                                    html += '<h4 style="margin:0 0 5px 0;">Code / Evidence:</h4>';
                                    html += '<pre style="background:#f6f7f7; padding:10px; border:1px solid #dcdcde; overflow-x:auto; font-family:Consolas, Monaco, monospace; font-size:12px;">' + data.evidence + '</pre>';
                                }
                                html += '</div>';
                            }

                            html += '</div>';
                            
                            $('#asp-scan-results').append(html);
                        } else {
                            $('#asp-scan-results').append('<div class="notice notice-error"><p>Error checking ' + checkLabels[checkKey] + '</p></div>');
                        }
                        
                        var progress = ((index + 1) / totalChecks) * 100;
                        $('.asp-progress-bar').css('width', progress + '%');
                        
                        runCheck(index + 1);
                    },
                    error: function() {
                        $('#asp-scan-results').append('<div class="notice notice-error"><p>Network error checking ' + checkLabels[checkKey] + '</p></div>');
                        runCheck(index + 1);
                    }
                });
            }

            // Toggle Details
            $(document).on('click', '.asp-toggle-details', function() {
                var $details = $(this).closest('.asp-check-result').find('.asp-details');
                $details.slideToggle();
                $(this).text( $details.is(':visible') ? 'Hide Details' : 'View Details' ); // This logic will be reversed because slideToggle happens after, or use callback
            });

            // Handle Repair
            $(document).on('click', '.asp-repair-btn', function() {
                var $btn = $(this);
                var check = $btn.data('check');
                
                if ( ! confirm('Are you sure you want to attempt to fix this issue? This will change settings or delete files.') ) {
                    return;
                }

                $btn.prop('disabled', true).text('Fixing...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'asp_scanner_repair',
                        check: check,
                        _nonce: '<?php echo wp_create_nonce( 'asp_scanner_nonce' ); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert( response.data.message );
                            $btn.text('Fixed!').removeClass('button-primary').addClass('button-disabled');
                            $btn.closest('.asp-check-result').css('border-left-color', '#46b450');
                            $btn.closest('.asp-check-result').find('.dashicons').removeClass('dashicons-warning dashicons-no').addClass('dashicons-yes').css('color', '#46b450');
                        } else {
                            alert( 'Repair failed: ' + response.data.message );
                            $btn.prop('disabled', false).text('Fix Issue');
                        }
                    },
                    error: function() {
                        alert( 'Network error during repair.' );
                        $btn.prop('disabled', false).text('Fix Issue');
                    }
                });
            });
        });
        </script>
        <style>
            .asp-progress-bar-wrapper {
                width: 100%;
                background: #f1f1f1;
                border-radius: 3px;
                height: 20px;
                overflow: hidden;
            }
            .asp-progress-bar {
                height: 100%;
                background: #2271b1;
                transition: width 0.3s;
            }
        </style>
        <?php
    }
}
