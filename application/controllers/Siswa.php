<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('App_model');
        $this->load->helper('url');
        $this->load->library('session');

        // Pastikan hanya siswa yang sudah login yang bisa mengakses halaman ini
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'siswa') {
            redirect('auth/login');
        }
    }

    // Menampilkan nilai siswa berdasarkan NIS yang sedang login
    public function dashboard() {
        $nis_siswa = $this->session->userdata('nis');  // Mengambil NIS siswa yang login
        $data['nilai'] = $this->App_model->ambil_nilai_by_nis($nis_siswa);  // Mengambil nilai siswa berdasarkan NIS
        $this->load->view('siswa/dashboard', $data);
    }
}
