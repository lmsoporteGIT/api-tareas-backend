<?php

return [
    'paths' => ['api/*', 'login', 'logout', 'register', 'user', 'me/tasks'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],
    'allowed_headers' => ['*'],
    'supports_credentials' => false,
];