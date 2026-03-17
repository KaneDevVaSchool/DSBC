<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Allowed Emails
    |--------------------------------------------------------------------------
    |
    | Danh sách email được phép đăng nhập qua Google. Chỉ những email trong
    | danh sách này mới có thể truy cập hệ thống.
    |
    | Định dạng: array hoặc từ env GOOGLE_ALLOWED_EMAILS (phân cách bằng dấu phẩy)
    | Ví dụ env: GOOGLE_ALLOWED_EMAILS=admin@company.com,user@company.com
    |
    */

    'allowed_emails' => array_filter(array_map(
        fn (string $e) => strtolower(trim($e)),
        explode(',', env('GOOGLE_ALLOWED_EMAILS', ''))
    )),

    /*
    |--------------------------------------------------------------------------
    | Use Domain Restriction (Optional)
    |--------------------------------------------------------------------------
    |
    | Nếu true, chỉ cho phép email có domain trong allowed_domains.
    | Khi bật, allowed_emails vẫn được ưu tiên (whitelist cụ thể).
    |
    */

    'domain_restriction' => (bool) env('GOOGLE_DOMAIN_RESTRICTION', false),

    'allowed_domains' => array_filter(array_map(
        fn (string $d) => strtolower(trim($d)),
        explode(',', env('GOOGLE_ALLOWED_DOMAINS', ''))
    )),

    /*
    |--------------------------------------------------------------------------
    | Redirect After Login
    |--------------------------------------------------------------------------
    */

    'redirect_after_login' => env('GOOGLE_REDIRECT_AFTER_LOGIN', '/dashboard'),

];
