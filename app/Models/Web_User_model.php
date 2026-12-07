<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Web_User_model extends Model
{
    protected $connection = 'mysql_disko';
    // login
    public function login($username,$password)
    {
        $query = DB::table('users')
            ->select('*')
            ->where('users.username', $username)
            ->first();

        if ($query) {
            // Cek apakah password di database bcrypt atau sha1
            if (substr($query->password, 0, 4) === '$2y$') {
                // Bcrypt password
                if (Hash::check($password, $query->password)) {
                    return $query;
                }
            } else {
                // SHA1 password (legacy)
                if ($query->password === sha1($password)) {
                    return $query;
                }
            }
        }
        return null;
    }
}
