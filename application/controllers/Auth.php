<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();
        // Memuat model user
        $this->load->model('User_model');
        // Memuat library form validation
        $this->load->library('form_validation');
    }

    // Menampilkan form login
    public function index()
    {
        // Jika user sudah login, redirect ke halaman dashboard sesuai role
        if($this->session->userdata('logged_in')){
            $role = $this->session->userdata('role');
            if($role == 'guru'){
                redirect('guru/dashboard');
            } else if($role == 'siswa'){
                redirect('siswa/dashboard');
            } else {
                // redirect ke halaman default
                redirect('akademik/dashboard');
            }
        }
        $this->load->view('auth/login');
    }

    // Proses login
    public function login()
    {
        // Aturan validasi form
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        // Jika validasi gagal, kembali ke form login
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            // Mengambil data dari form
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            // Mengecek kredensial user
            $user = $this->User_model->check_login($username, $password);

            if($user){
                // Set session data
                $session_data = array(
                    'user_id'   => $user->id,
                    'username'  => $user->username,
                    'role'      => $user->role, // pastikan di tabel 'users' terdapat field 'role', misalnya 'guru' atau 'siswa'
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($session_data);

                // Redirect berdasarkan role
                if($user->role == 'guru'){
                    redirect('guru/dashboard');
                } else if($user->role == 'siswa'){
                    redirect('siswa/dashboard');
                } else {
                    redirect('akademik/dashboard');
                }
            } else {
                // Jika kredensial salah, set pesan error dan kembali ke halaman login
                $this->session->set_flashdata('error', 'Username atau password salah.');
                redirect('auth');
            }
        }
    }

    // Proses logout
    public function logout()
    {
        $this->session->unset_userdata('logged_in');
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('role');

        $this->session->sess_destroy(); // Hancurkan sesi
        redirect('auth/login'); // Redirect ke halaman login
    }
}
