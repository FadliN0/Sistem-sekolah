<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('App_model');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation'); // Tambahkan form validation

        // Pastikan hanya user dengan role 'guru' yang bisa mengakses
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'guru') {
            redirect('auth/login');
        }
    }

    // Menampilkan daftar nilai pada dashboard guru
    public function dashboard(){
        $data['nilai'] = $this->App_model->ambil_semua_nilai_join();
        $this->load->view('guru/dashboard', $data);
    }
    
    // Form untuk input nilai baru - DENGAN AUTO REDIRECT KE DASHBOARD
    public function input_nilai(){
        // Mengambil daftar siswa dan mata pelajaran untuk dropdown (sesuai pola dashboard)
        $data['siswa'] = $this->App_model->ambil_semua_siswa();
        $data['mata_pelajaran'] = $this->App_model->ambil_semua_mapel();
        
        // Set validation rules
        $this->form_validation->set_rules('siswa_id', 'Siswa', 'required');
        $this->form_validation->set_rules('mata_pelajaran_id', 'Mata Pelajaran', 'required');
        $this->form_validation->set_rules('tugas', 'Nilai Tugas', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('formatif', 'Nilai Formatif', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('uts', 'Nilai UTS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('uas', 'Nilai UAS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

        if ($this->form_validation->run() == TRUE) {
            // Langsung menggunakan value yang dipilih (sesuai pola dashboard)
            $data_nilai = array(
                'nis'        => $this->input->post('siswa_id'),    // Menggunakan NIS langsung
                'mapel'      => $this->input->post('mata_pelajaran_id'), // Menggunakan kode mapel langsung
                'tugas'      => $this->input->post('tugas'),
                'formatif'   => $this->input->post('formatif'),
                'uts'        => $this->input->post('uts'),
                'uas'        => $this->input->post('uas'),
            );
            
            // Memasukkan data nilai
            if($this->App_model->input_nilai($data_nilai)){
                $this->session->set_flashdata('success', 'Nilai berhasil diinput dan disimpan!');
                
                // REDIRECT LANGSUNG KE DASHBOARD SETELAH BERHASIL INPUT
                redirect('guru/dashboard');
                
            } else {
                $this->session->set_flashdata('error', 'Gagal menginput nilai. Silakan coba lagi.');
                // Tetap di halaman input jika gagal untuk perbaikan data
            }
        }

        $this->load->view('guru/input_nilai', $data);
    }

    // Method alternatif jika form menggunakan action berbeda
    public function simpan_nilai(){
        // Redirect ke input_nilai dengan POST data untuk konsistensi
        $this->input_nilai();
    }

    // Form untuk mengedit nilai yang sudah ada
    public function edit_nilai($id){
        $data['nilai'] = $this->App_model->ambil_nilai($id);
        $data['siswa'] = $this->App_model->ambil_semua_siswa();
        $data['mata_pelajaran'] = $this->App_model->ambil_semua_mapel();
        
        if(!$data['nilai']){
            show_404();
        }

        // Set validation rules untuk edit
        $this->form_validation->set_rules('tugas', 'Nilai Tugas', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('formatif', 'Nilai Formatif', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('uts', 'Nilai UTS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('uas', 'Nilai UAS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

        if ($this->form_validation->run() == TRUE) {
            $nilai_data = array(
                'tugas'    => $this->input->post('tugas'),
                'formatif' => $this->input->post('formatif'),
                'uts'      => $this->input->post('uts'),
                'uas'      => $this->input->post('uas'),
            );
            
            if($this->App_model->perbarui_nilai($id, $nilai_data)){
                $this->session->set_flashdata('success', 'Nilai berhasil diperbarui.');
                redirect('guru/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui nilai.');
            }
        }
        
        $this->load->view('guru/edit_nilai', $data);
    }

    // Fungsi untuk menghapus nilai
    public function hapus_nilai($id){
        if($this->App_model->hapus_nilai($id)){
            $this->session->set_flashdata('success', 'Nilai berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus nilai.');
        }
        redirect('guru/dashboard');
    }

    // Method tambahan untuk handling form dengan better UX
    public function quick_input_nilai(){
        // Method ini bisa digunakan untuk input nilai cepat dengan AJAX
        if ($this->input->is_ajax_request()) {
            $this->form_validation->set_rules('siswa_id', 'Siswa', 'required');
            $this->form_validation->set_rules('mata_pelajaran_id', 'Mata Pelajaran', 'required');
            $this->form_validation->set_rules('tugas', 'Nilai Tugas', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('formatif', 'Nilai Formatif', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('uts', 'Nilai UTS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('uas', 'Nilai UAS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

            if ($this->form_validation->run() == TRUE) {
                $data_nilai = array(
                    'nis'        => $this->input->post('siswa_id'),
                    'mapel'      => $this->input->post('mata_pelajaran_id'),
                    'tugas'      => $this->input->post('tugas'),
                    'formatif'   => $this->input->post('formatif'),
                    'uts'        => $this->input->post('uts'),
                    'uas'        => $this->input->post('uas'),
                );
                
                if($this->App_model->input_nilai($data_nilai)){
                    echo json_encode(['status' => 'success', 'message' => 'Nilai berhasil diinput!', 'redirect' => site_url('guru/dashboard')]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Gagal menginput nilai.']);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => validation_errors(), 'errors' => $this->form_validation->error_array()]);
            }
        } else {
            show_404();
        }
    }
}
?>