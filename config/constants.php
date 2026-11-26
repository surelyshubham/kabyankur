<?php
declare(strict_types=1);

/**
 * Application Constants
 */
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('LANG_PATH', ROOT_PATH . '/lang');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Business Rules
define('STUDENT_ID_PREFIX', 'REC');
define('CERTIFICATE_PREFIX', 'CERT');
define('INVOICE_PREFIX', 'INV');
define('FEE_GATE_CUTOFF_DAY', 15); // Unpaid after 15th locks Google Meet link
define('DEFAULT_LANG', 'bn');
define('SUPPORTED_LANGS', ['bn', 'en']);

// Upload Limits
define('MAX_PHOTO_SIZE_BYTES', 2 * 1024 * 1024); // 2 MB
define('MAX_CERT_SIZE_BYTES', 5 * 1024 * 1024);  // 5 MB
