<?php
namespace ASP\Scanner;

use ASP\Logger;
use ASP\Scanner\Scanner;

class AutoPilot
{
    public function run_daily_scan()
    {
        $settings = get_option('asp_settings', []);

        // Double check if enabled (redundant but safe)
        if (empty($settings['auto_scan_enabled'])) {
            return;
        }

        Logger::log('unknown', 'auto_scan_start', 'System', 'Automatic 24-Hour Scan Started');

        $scanner = new Scanner();
        $checks = $scanner->get_checks();
        $repairs_done = [];
        $issues_found = 0;

        foreach ($checks as $check_key => $label) {
            $result = $scanner->run_check($check_key);

            if ($result['status'] === 'fail' || $result['status'] === 'warning') {
                $issues_found++;

                // Attempt repair if possible
                if (!empty($result['can_repair']) && $result['can_repair'] === true) {
                    $repair_result = $scanner->repair($check_key);

                    if ($repair_result['success']) {
                        $repairs_done[] = "$label: Fixed (" . $repair_result['message'] . ")";
                        Logger::log('unknown', 'auto_repair_success', 'System', "Auto-Fixed: $label", json_encode($repair_result));
                    } else {
                        Logger::log('unknown', 'auto_repair_fail', 'System', "Failed to Fix: $label", json_encode($repair_result));
                    }
                }
            }
        }

        $summary = "Scan Complete. Issues found: $issues_found. Repairs made: " . count($repairs_done);
        if (!empty($repairs_done)) {
            $summary .= "\nDetails:\n" . implode("\n", $repairs_done);
        }

        Logger::log('unknown', 'auto_scan_complete', 'System', 'Automatic 24-Hour Scan Completed', $summary);
    }
}
