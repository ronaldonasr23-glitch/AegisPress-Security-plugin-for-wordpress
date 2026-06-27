<?php
namespace ASP\Admin\Pages;

class Dashboard
{

    public function render()
    {
        ?>
        <div class="wrap asp-dashboard">
            <h1>Security Dashboard</h1>
            <div class="asp-card-grid">
                <div class="asp-card">
                    <h2>Status</h2>
                    <p class="status-ok"><span class="dashicons dashicons-yes"></span> Firewall Active</p>
                    <p>Protected against injection, XSS, CSRF, and more.</p>
                </div>
                <div class="asp-card">
                    <h2>Recent Activity</h2>
                    <p>Check the <a href="<?php echo admin_url('admin.php?page=asp-tracker'); ?>">Tracker</a> for detailed logs.
                    </p>
                </div>
                <div class="asp-card">
                    <h2>Configuration</h2>
                    <ul>
                        <li><a href="<?php echo admin_url('admin.php?page=asp-injection'); ?>">Injection Protection</a></li>
                        <li><a href="<?php echo admin_url('admin.php?page=asp-xss'); ?>">XSS Protection</a></li>
                        <li><a href="<?php echo admin_url('admin.php?page=asp-csrf'); ?>">CSRF Protection</a></li>
                        <li><a href="<?php echo admin_url('admin.php?page=asp-auth'); ?>">Authentication</a></li>
                        <li><a href="<?php echo admin_url('admin.php?page=asp-access'); ?>">Access Control</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }
}
