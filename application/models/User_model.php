<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Fungsi untuk mengecek keberadaan user berdasarkan username dan password
    public function check_login($username, $password)
    {
        // Pastikan password dienkripsi sesuai dengan metode yang digunakan saat penyimpanan
        // Misalnya menggunakan md5 (meskipun tidak disarankan untuk aplikasi production)
        $this->db->where('username', $username);
        $this->db->where('password', md5($password));
        $query = $this->db->get('003_users'); // 'users' adalah nama tabel user

        if($query->num_rows() == 1){
            return $query->row(); // Mengembalikan data user
        } else {
            return false;
        }
    }
}
