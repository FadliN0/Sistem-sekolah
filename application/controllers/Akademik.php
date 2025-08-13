<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akademik extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('App_model');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
    }
    
    public function dashboard() {
        try {
            // Ambil data statistik untuk dashboard menggunakan method yang tersedia di App_model
            $stats = $this->App_model->get_dashboard_statistics();
            $data['total_siswa'] = $stats['total_siswa'];
            $data['total_mapel'] = $stats['total_mapel'];
            $data['siswa_aktif'] = $stats['siswa_aktif'];
            $data['total_nilai'] = $stats['total_nilai'];
            

            
            // Hitung rata-rata nilai secara manual
            $all_nilai = $this->App_model->ambil_semua_nilai_join();
            if (!empty($all_nilai)) {
                $total_final_score = 0;
                $count = 0;
                foreach ($all_nilai as $nilai) {
                    $total_final_score += $nilai->final_score;
                    $count++;
                }
                $data['rata_rata_nilai'] = $count > 0 ? round($total_final_score / $count, 2) : 0;
                
                // Hitung nilai excellent (>= 85)
                $excellent_count = 0;
                foreach ($all_nilai as $nilai) {
                    if ($nilai->final_score >= 85) {
                        $excellent_count++;
                    }
                }
                $data['nilai_excellent'] = $excellent_count;
            } else {
                $data['rata_rata_nilai'] = 0;
                $data['nilai_excellent'] = 0;
            }
            
            $data['siswa_detail'] = $this->App_model->get_siswa_with_details();
            $data['data_nilai'] = $this->App_model->ambil_semua_nilai_join();
            
            // Set alert messages jika ada
            $data['success_message'] = $this->session->flashdata('success');
            $data['error_message'] = $this->session->flashdata('error');
            
            $this->load->view('akademik/dashboard', $data);
            
        } catch (Exception $e) {
            log_message('error', 'Dashboard Error: ' . $e->getMessage());
            $data['error_message'] = 'Terjadi kesalahan saat memuat dashboard';
            $this->load->view('akademik/dashboard', $data);
        }
    }
    
    // Method untuk tambah siswa
    public function tambah_siswa() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('nis', 'NIS', 'required|is_unique[003_siswa.nis]');
            $this->form_validation->set_rules('name', 'Nama Siswa', 'required');
            $this->form_validation->set_rules('kelas', 'Kelas', 'required');
            $this->form_validation->set_rules('alamat', 'Alamat', 'required');
            
            if ($this->form_validation->run() == TRUE) {
                $data_siswa = array(
                    'nis' => $this->input->post('nis'),
                    'name' => $this->input->post('name'),
                    'kelas' => $this->input->post('kelas'),
                    'alamat' => $this->input->post('alamat'),
                    'status' => 'aktif',
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                // Method insert_siswa tidak ada di App_model, gunakan method lain atau buat manual
                if ($this->db->insert('003_siswa', $data_siswa)) {
                    $this->session->set_flashdata('success', 'Siswa berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan siswa');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
            
            redirect('akademik/dashboard');
        }
        
        $this->load->view('akademik/tambah_siswa');
    }
    
    // Method untuk edit siswa
    public function edit_siswa($nis) {
    // Jika form disubmit
    if ($this->input->post()) {
        $this->form_validation->set_rules('name', 'Nama Siswa', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data_siswa = array(
                'name'       => $this->input->post('name'),
                'kelas'      => $this->input->post('kelas'),
                'alamat'     => $this->input->post('alamat'),
                'status'     => $this->input->post('status'),
                'updated_at' => date('Y-m-d H:i:s')
            );

            // Gunakan where id (bukan nis lagi)
            if ($this->App_model->update_siswa($nis, $data_siswa)) {
                $this->session->set_flashdata('success', 'Data siswa berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate data siswa');
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
        }

        redirect('akademik/dashboard');
    }

    // Ambil data siswa berdasarkan ID
    $data['siswa'] = $this->App_model->ambil_siswa_by_id($nis);

    if (!$data['siswa']) {
        $this->session->set_flashdata('error', 'Siswa tidak ditemukan');
        redirect('akademik/dashboard');
    }

    $this->load->view('akademik/edit_siswa', $data);
}

    
    // Method untuk hapus siswa
    public function hapus_siswa($nis) {
        // Method delete_siswa tidak ada di App_model, buat query manual
        $this->db->where('nis', $nis);
        if ($this->db->delete('003_siswa')) {
            $this->session->set_flashdata('success', 'Siswa berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus siswa');
        }
        
        redirect('akademik/dashboard');
    }
    
    // Method untuk melihat detail siswa
    public function view_siswa($nis) {
        // Method get_siswa_by_nis tidak ada di App_model, buat query manual
        $this->db->where('nis', $nis);
        $query = $this->db->get('003_siswa');
        $data['siswa'] = $query->row();
        
        // Gunakan method yang tersedia di App_model
        $data['nilai_siswa'] = $this->App_model->ambil_nilai_by_nis($nis);
        
        if (!$data['siswa']) {
            $this->session->set_flashdata('error', 'Siswa tidak ditemukan');
            redirect('akademik/dashboard');
        }
        
        $this->load->view('akademik/view_siswa', $data);
    }
    
    // Method untuk form input nilai
    public function input_nilai($nis = null) {
        if ($this->input->post()) {
            $this->form_validation->set_rules('nis', 'NIS', 'required');
            $this->form_validation->set_rules('mapel', 'Mata Pelajaran', 'required');
            $this->form_validation->set_rules('tugas', 'Nilai Tugas', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('formatif', 'Nilai Formatif', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('uts', 'Nilai UTS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('uas', 'Nilai UAS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            
            if ($this->form_validation->run() == TRUE) {
                // Gunakan method yang tersedia di App_model
                $existing = $this->App_model->cek_nilai_exists(
                    $this->input->post('nis'), 
                    $this->input->post('mapel')
                );
                
                if ($existing) {
                    $this->session->set_flashdata('error', 'Nilai untuk siswa dan mata pelajaran ini sudah ada');
                    redirect('akademik/input_nilai/' . $this->input->post('nis'));
                    return;
                }
                
                $data_nilai = array(
                    'nis' => $this->input->post('nis'),
                    'mapel' => $this->input->post('mapel'),
                    'tugas' => $this->input->post('tugas'),
                    'formatif' => $this->input->post('formatif'),
                    'uts' => $this->input->post('uts'),
                    'uas' => $this->input->post('uas')
                );
                
                // Gunakan method yang tersedia di App_model (sudah otomatis menghitung final_score)
                if ($this->App_model->input_nilai($data_nilai)) {
                    $this->session->set_flashdata('success', 'Nilai berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan nilai');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
            
            redirect('akademik/dashboard');
        }
        
        // Ambil data siswa jika ada NIS
        if ($nis) {
            $this->db->where('nis', $nis);
            $query = $this->db->get('003_siswa');
            $data['siswa'] = $query->row();
        } else {
            $data['siswa'] = null;
        }
        
        // Gunakan method yang tersedia di App_model
        $data['all_siswa'] = $this->App_model->ambil_semua_siswa();
        $data['all_mapel'] = $this->App_model->ambil_semua_mapel();
        
        $this->load->view('akademik/input_nilai', $data);
    }
    
    // Method untuk edit nilai
    public function edit_nilai($id) {
        if ($this->input->post()) {
            $this->form_validation->set_rules('tugas', 'Nilai Tugas', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('formatif', 'Nilai Formatif', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('uts', 'Nilai UTS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            $this->form_validation->set_rules('uas', 'Nilai UAS', 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            
            if ($this->form_validation->run() == TRUE) {
                $data_nilai = array(
                    'tugas' => $this->input->post('tugas'),
                    'formatif' => $this->input->post('formatif'),
                    'uts' => $this->input->post('uts'),
                    'uas' => $this->input->post('uas')
                );
                
                // Gunakan method yang tersedia di App_model (sudah otomatis menghitung final_score)
                if ($this->App_model->perbarui_nilai($id, $data_nilai)) {
                    $this->session->set_flashdata('success', 'Nilai berhasil diupdate');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate nilai');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
            
            redirect('akademik/dashboard');
        }
        
        // Gunakan method yang tersedia di App_model
        $data['nilai'] = $this->App_model->ambil_nilai($id);
        if (!$data['nilai']) {
            $this->session->set_flashdata('error', 'Data nilai tidak ditemukan');
            redirect('akademik/dashboard');
        }
        
        $this->load->view('akademik/edit_nilai', $data);
    }
    
    // Method untuk hapus nilai
    public function hapus_nilai($id) {
        // Gunakan method yang tersedia di App_model
        if ($this->App_model->hapus_nilai($id)) {
            $this->session->set_flashdata('success', 'Nilai berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus nilai');
        }
        
        redirect('akademik/dashboard');
    }
    
    // Method untuk menghitung nilai akhir (tidak diperlukan lagi karena sudah otomatis di model)
    private function calculate_final_score($tugas, $formatif, $uts, $uas) {
        // Formula: (Tugas * 10%) + (Formatif * 20%) + (UTS * 30%) + (UAS * 40%)
        // Sesuaikan dengan formula di App_model
        $final = ($tugas * 0.10) + ($formatif * 0.20) + ($uts * 0.30) + ($uas * 0.40);
        return round($final, 2);
    }
    
    // Method untuk cek struktur database
    public function check_database_structure() {
        $checks = array();
        
        // Cek tabel yang diperlukan
        $required_tables = array('003_siswa', '003_mapel', '003_nilai', '003_users');
        foreach ($required_tables as $table) {
            $checks['tables'][$table] = $this->db->table_exists($table);
        }
        
        // Cek kolom di tabel siswa
        if ($this->db->table_exists('003_siswa')) {
            $checks['siswa_columns']['nis'] = $this->db->field_exists('nis', '003_siswa');
            $checks['siswa_columns']['name'] = $this->db->field_exists('name', '003_siswa');
            $checks['siswa_columns']['status'] = $this->db->field_exists('status', '003_siswa');
            $checks['siswa_columns']['created_at'] = $this->db->field_exists('created_at', '003_siswa');
        }
        
        return $checks;
    }
    
    // Method untuk tambah user
public function tambah_user() {
    if ($this->input->post()) {
        // Set validation rules
        $this->form_validation->set_rules('nis', 'NIS Siswa', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
        
        if ($this->form_validation->run() == TRUE) {
            $nis = $this->input->post('nis');
            
            // Ambil data siswa berdasarkan NIS
            $siswa = $this->App_model->ambil_semua_siswa();
            
            if ($siswa) {
                // Buat data user berdasarkan data siswa
                $data_user = array(
                    'username' => $siswa->nis, // Username menggunakan NIS dari data siswa
                    'password' => md5($this->input->post('password')),
                    'role' => 'siswa',
                    'status' => 'aktif',
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                // Simpan user baru
                if ($this->App_model->tambah_user($data_user)) {
                    $this->session->set_flashdata('success', 'Akun user untuk siswa ' . $siswa->name . ' berhasil dibuat');
                } else {
                    $this->session->set_flashdata('error', 'Gagal membuat akun user');
                }
            } else {
                $this->session->set_flashdata('error', 'Data siswa tidak ditemukan');
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
        }
        
        redirect('akademik/tambah_user');
    }
    
    // Load semua data siswa aktif untuk form
    $data['siswa_list'] = $this->App_model->get_siswa_without_user();
    $this->load->view('akademik/tambah_user', $data);
}
    
    // Method untuk daftar user (jika diperlukan)
    public function daftar_user() {
        // Ambil semua data user
        $this->db->select('id, username, email, full_name, role, status, created_at');
        $this->db->from('users');
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get();
        $data['users'] = $query->result();
        
        // Set alert messages jika ada
        $data['success_message'] = $this->session->flashdata('success');
        $data['error_message'] = $this->session->flashdata('error');
        
        $this->load->view('akademik/daftar_user', $data);
    }
    
    // Method untuk edit user
    public function edit_user($id) {
        if ($this->input->post()) {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,teacher,staff]');
            $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');
            
            // Validasi password jika diisi
            if ($this->input->post('password')) {
                $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
                $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'matches[password]');
            }
            
            if ($this->form_validation->run() == TRUE) {
                $data_user = array(
                    'email' => $this->input->post('email'),
                    'full_name' => $this->input->post('full_name'),
                    'role' => $this->input->post('role'),
                    'status' => $this->input->post('status'),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                
                // Update password jika diisi
                if ($this->input->post('password')) {
                    $data_user['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                }
                
                $this->db->where('id', $id);
                if ($this->db->update('users', $data_user)) {
                    $this->session->set_flashdata('success', 'Data user berhasil diupdate');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate data user');
                }
            } else {
                $this->session->set_flashdata('error', validation_errors());
            }
            
            redirect('akademik/daftar_user');
        }
        
        // Ambil data user berdasarkan ID
        $this->db->where('id', $id);
        $query = $this->db->get('users');
        $data['user'] = $query->row();
        
        if (!$data['user']) {
            $this->session->set_flashdata('error', 'User tidak ditemukan');
            redirect('akademik/daftar_user');
        }
        
        $this->load->view('akademik/edit_user', $data);
    }
    
    // Method untuk hapus user
    public function hapus_user($id) {
        // Cek apakah user yang akan dihapus bukan user yang sedang login
        $current_user_id = $this->session->userdata('user_id');
        if ($id == $current_user_id) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus akun sendiri');
            redirect('akademik/daftar_user');
            return;
        }
        
        $this->db->where('id', $id);
        if ($this->db->delete('users')) {
            $this->session->set_flashdata('success', 'User berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user');
        }
        
        redirect('akademik/daftar_user');
    }
    
    // Method untuk export data nilai ke CSV
    public function export_nilai() {
        // Gunakan method yang tersedia di App_model
        $data = $this->App_model->ambil_semua_nilai_join();
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="data_nilai_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, array('NIS', 'Nama Siswa', 'Mata Pelajaran', 'Tugas', 'Formatif', 'UTS', 'UAS', 'Nilai Akhir'));
        
        foreach ($data as $row) {
            fputcsv($output, array(
                $row->nis,
                $row->name,
                $row->nama,
                $row->tugas,
                $row->formatif,
                $row->uts,
                $row->uas,
                $row->final_score
            ));
        }
        
        fclose($output);
    }
}