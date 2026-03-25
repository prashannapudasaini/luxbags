<?php
define('BASE_URL', 'http://localhost/luxbags/backend/');
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/luxbags/backend/uploads/');
define('PRODUCT_IMAGE_PATH', 'uploads/products/');

// Response codes
define('RESPONSE_SUCCESS', 200);
define('RESPONSE_CREATED', 201);
define('RESPONSE_BAD_REQUEST', 400);
define('RESPONSE_UNAUTHORIZED', 401);
define('RESPONSE_FORBIDDEN', 403);
define('RESPONSE_NOT_FOUND', 404);
define('RESPONSE_SERVER_ERROR', 500);

// User roles
define('ROLE_USER', 0);
define('ROLE_ADMIN', 1);
?>