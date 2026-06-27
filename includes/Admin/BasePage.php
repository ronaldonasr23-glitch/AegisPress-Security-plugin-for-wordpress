<?php
namespace ASP\Admin;

abstract class BasePage
{

    public function render()
    {
        if (isset($_POST['asp_save_settings']) && check_admin_referer('asp_save_settings_nonce')) {
            $this->save_settings();
            echo '<div class="updated"><p>Settings saved.</p></div>';
        }

        $this->render_content();

        if (!empty($this->get_settings_keys())) {
            $this->render_select_all_script();
        }
    }

    protected function render_select_all_script()
    {
        ?>
        <script>
            jQuery(document).ready(function ($) {
                var $table = $('.form-table');
                if ($table.length) {
                    // Check if we strictly want to target specific pages or just generic form-table
                    var $row = $('<tr><th scope="row"></th><td><label style="font-weight:bold;"><input type="checkbox" id="asp-select-all"> Select All / Deselect All</label></td></tr>');
                    $table.prepend($row);

                    $('#asp-select-all').on('change', function () {
                        var checked = $(this).is(':checked');
                        $('input[name^="asp_settings"]').prop('checked', checked);
                    });

                    $('input[name^="asp_settings"]').on('change', function () {
                        var total = $('input[name^="asp_settings"]').length;
                        var checked = $('input[name^="asp_settings"]:checked').length;
                        $('#asp-select-all').prop('checked', total === checked);
                    });

                    // Initial check
                    $('input[name^="asp_settings"]').first().trigger('change');
                }
            });
        </script>
        <?php
    }

    abstract protected function render_content();

    // Derived classes should return array of setting keys they manage
    abstract protected function get_settings_keys();

    protected function save_settings()
    {
        $current_settings = get_option('asp_settings', []);
        $new_settings = $current_settings;
        $keys = $this->get_settings_keys();

        foreach ($keys as $key) {
            // Checkbox logic: if present in POST, set to 1, else set to 0 (if managing it)
            // But we need to distinguish between unchecked and not present (if handled by other pages)
            // Since this page explicitly manages these keys, we assume if we are saving, we should update their state.
            if (isset($_POST['asp_settings'][$key])) {
                $new_settings[$key] = 1;
            } else {
                // If not in POST but IS in our managed keys list, it means it was unchecked.
                // We unset it or set to 0. Our system checks isset(), so unset is fine, or 0.
                // Let's use unset to keep array clean, or 0 to be explicit.
                // Previous implementation checked isset($options[$key]) ? $options[$key] : 0
                // So setting to 0 or unsetting is equivalent if we use empty() or isset().
                // Let's unset to mimic "not enabled".
                unset($new_settings[$key]);
            }
        }

        update_option('asp_settings', $new_settings);
    }

    protected function render_checkbox($key, $label)
    {
        $options = get_option('asp_settings', []);
        $checked = isset($options[$key]) ? $options[$key] : 0;
        ?>
        <tr>
            <th scope="row">
                <?php echo esc_html($label); ?>
            </th>
            <td>
                <label>
                    <input type="checkbox" name="asp_settings[<?php echo $key; ?>]" value="1" <?php checked($checked, 1); ?>>
                    Enable
                </label>
            </td>
        </tr>
        <?php
    }
}
