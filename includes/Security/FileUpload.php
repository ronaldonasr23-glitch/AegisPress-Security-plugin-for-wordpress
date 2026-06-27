<?php
namespace ASP\Security;

use ASP\Logger;

class FileUpload
{

    public function run()
    {
        add_filter('wp_handle_upload_prefilter', [$this, 'scan_upload']);
    }

    public function scan_upload($file)
    {
        $settings = get_option('asp_settings', []);
        if (empty($settings['upload_security'])) {
            return $file;
        }

        $filename = $file['name'];
        $file_tmp = $file['tmp_name'];

        // 1. Check Double Extensions (e.g., shell.php.jpg)
        if (preg_match('/\.(php|php[0-9]|phtml|pl|py|cgi|asp|aspx)\./i', $filename)) {
            $file['error'] = 'Security Block: Double extension detected.';
            Logger::log('File Upload Block', "Double extension detected: $filename");
            return $file;
        }

        // 2. Check Blacklisted Extensions
        $blacklist = ['php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'pht', 'phar', 'exe', 'sh', 'bin', 'pl', 'py', 'cgi', 'asp', 'aspx', 'jsp'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $blacklist)) {
            $file['error'] = 'Security Block: File type not allowed.';
            Logger::log('File Upload Block', "Blacklisted extension: $filename");
            return $file;
        }

        // 3. MIME Type Validation (Real content check)
        // finfo_file is reliable
        if (function_exists('finfo_file')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file_tmp);
            finfo_close($finfo);

            // Mapping simple extension to mime (simplified)
            $allowed_mimes = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'pdf' => 'application/pdf',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'zip' => 'application/zip'
            ];

            if (isset($allowed_mimes[$ext])) {
                if (is_array($allowed_mimes[$ext])) {
                    if (!in_array($mime_type, $allowed_mimes[$ext])) {
                        // $file['error'] = "Security Block: MIME type mismatch. Expected " . implode(',', $allowed_mimes[$ext]) . ", got $mime_type";
                        // Strict checking can be flaky with some systems, so mostly just blocking specific bad mimes
                    }
                } else {
                    if (strpos($mime_type, $allowed_mimes[$ext]) === false && strpos($mime_type, 'application/octet-stream') === false) {
                        // Allow octet-stream as fallback for some binaries? No, strict for images.
                        if (in_array($ext, ['jpg', 'png', 'gif']) && strpos($mime_type, 'image/') === false) {
                            $file['error'] = "Security Block: Invalid Image file. Real type: $mime_type";
                            Logger::log('File Upload Block', "MIME mismatch for $filename. Real: $mime_type");
                            return $file;
                        }
                    }
                }
            }

            // Block generic executable mimes even if named .jpg
            if (strpos($mime_type, 'php') !== false || strpos($mime_type, 'application/x-dosexec') !== false) {
                $file['error'] = "Security Block: Executable file detected.";
                Logger::log('File Upload Block', "Executable MIME detected: $filename ($mime_type)");
                return $file;
            }
        }

        return $file;
    }
}
