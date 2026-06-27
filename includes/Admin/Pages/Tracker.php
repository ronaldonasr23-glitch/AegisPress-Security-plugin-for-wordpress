<?php
namespace ASP\Admin\Pages;

use ASP\Logger;

class Tracker
{

    public function render()
    {
        global $wpdb;
        $table_name = Logger::get_table_name();

        // Pagination
        $per_page = 20;
        $page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $offset = ($page - 1) * $per_page;

        $total_items = $wpdb->get_var("SELECT COUNT(id) FROM $table_name");
        $logs = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_name ORDER BY time DESC LIMIT %d OFFSET %d", $per_page, $offset));

        $total_pages = ceil($total_items / $per_page);

        ?>
        <div class="wrap">
            <h1>Security Tracker & Logs</h1>
            <table class="wp-list-table widefat fixed striped posts">
                <thead>
                    <tr>
                        <th width="150">Time</th>
                        <th width="120">IP Address</th>
                        <th width="150">Attack Type</th>
                        <th>URL</th>
                        <th>Request Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($logs)): ?>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <?php echo esc_html($log->time); ?>
                                </td>
                                <td>
                                    <?php echo esc_html($log->ip_address); ?>
                                </td>
                                <td><span class="badge badge-error">
                                        <?php echo esc_html($log->attack_type); ?>
                                    </span></td>
                                <td>
                                    <?php echo esc_html($log->url); ?>
                                </td>
                                <td>
                                    <details>
                                        <summary>View Data</summary>
                                        <pre
                                            style="white-space: pre-wrap; word-wrap: break-word;"><?php echo esc_html(print_r(json_decode($log->request_data, true) ?: $log->request_data, true)); ?></pre>
                                    </details>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No logs found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($total_pages > 1): ?>
                <div class="tablenav bottom">
                    <div class="tablenav-pages">
                        <span class="pagination-links">
                            <?php
                            echo paginate_links(array(
                                'base' => add_query_arg('paged', '%#%'),
                                'format' => '',
                                'prev_text' => __('&laquo;'),
                                'next_text' => __('&raquo;'),
                                'total' => $total_pages,
                                'current' => $page
                            ));
                            ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
