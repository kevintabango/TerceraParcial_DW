<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $password = password_hash('12345', PASSWORD_DEFAULT);

        $data = [
            'username' => 'tabango',
            'password' => $password,
            
        ];

        $this->db->table('tbl_credenciales')->insert($data);
    }
}
