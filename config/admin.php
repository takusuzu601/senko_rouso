<?php

// 管理ログイン用アカウント(DatabaseSeeder で作成・更新する際に使用)。
// 認証情報はコードに書かず、必ず環境変数で渡すこと。
return [
    'name' => env('ADMIN_NAME', 'SENKO Union'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
