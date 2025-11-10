<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Data Login Guru
    |--------------------------------------------------------------------------
    |
    | Data login guru disimpan di sini. Password menggunakan bcrypt hash.
    | Untuk membuat hash password baru, gunakan: Hash::make('password')
    |
    */

    'users' => [
        // Admin Account
        [
            'email' => 'admin@sdancol03.sch.id',
            'password' => '$2y$12$81UPN8e42WvzMcn731Kkfe8e0hkd9xqSG1zE/IfC038mD6AJ.jrJq', // password
            'name' => 'Administrator',
            'role' => 'admin',
        ],
       
    ],
];

