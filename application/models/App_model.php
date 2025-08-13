<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App_model extends CI_Model {

    // ... (method yang sudah ada tetap sama) ...

    // Mengambil seluruh data nilai
    public function ambil_semua_nilai_join() {
        $this->db->select('n.id, n.nis, s.name, n.mapel, m.nama, n.tugas, n.formatif, n.uts, n.uas, n.final_score');
        $this->db->from('003_nilai n');
        $this->db->join('003_siswa s', 'n.nis = s.nis', 'left');
        $this->db->join('003_mapel m', 'n.mapel = m.kode', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    // Mengambil satu data nilai berdasarkan ID
    public function ambil_nilai($id) {
        $this->db->select('n.*, s.name AS nama_siswa'); 
        $this->db->from('003_nilai n');
        $this->db->join('003_siswa s', 'n.nis = s.nis', 'left'); 
        $this->db->where('n.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Memasukkan data nilai baru dan menghitung nilai akhir secara otomatis
    public function input_nilai($data) {
        $nilai_tugas    = isset($data['tugas']) ? $data['tugas'] : 0;
        $nilai_formatif = isset($data['formatif']) ? $data['formatif'] : 0;
        $nilai_uts      = isset($data['uts']) ? $data['uts'] : 0;
        $nilai_uas      = isset($data['uas']) ? $data['uas'] : 0;

        // Menghitung nilai akhir dengan bobot: Tugas 10%, Formatif 20%, UTS 30%, UAS 40%
        $nilai_akhir = ($nilai_tugas * 0.10) + ($nilai_formatif * 0.20) + ($nilai_uts * 0.30) + ($nilai_uas * 0.40);
        $data['final_score'] = $nilai_akhir;

        return $this->db->insert('003_nilai', $data);
    }

    // Memperbarui data nilai berdasarkan ID dan menghitung ulang nilai akhir
    public function perbarui_nilai($id, $data) {
        $nilai_tugas    = isset($data['tugas']) ? $data['tugas'] : 0;
        $nilai_formatif = isset($data['formatif']) ? $data['formatif'] : 0;
        $nilai_uts      = isset($data['uts']) ? $data['uts'] : 0;
        $nilai_uas      = isset($data['uas']) ? $data['uas'] : 0;

        $nilai_akhir = ($nilai_tugas * 0.10) + ($nilai_formatif * 0.20) + ($nilai_uts * 0.30) + ($nilai_uas * 0.40);
        $data['final_score'] = $nilai_akhir;

        $this->db->where('id', $id);
        return $this->db->update('003_nilai', $data);
    }

    // Menghapus data nilai berdasarkan ID
    public function hapus_nilai($id) {
        $this->db->where('id', $id);
        return $this->db->delete('003_nilai');
    }

    // Mengambil daftar siswa untuk dropdown (menyesuaikan dengan pola dashboard)
    public function ambil_semua_siswa() {
        $this->db->select('nis, name');
        $this->db->from('003_siswa');
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // TAMBAHAN METHOD BARU YANG DIPERLUKAN:

    // Mengambil daftar mata pelajaran untuk dropdown (menyesuaikan dengan pola dashboard)
    public function ambil_semua_mapel() {
        $this->db->select('kode, nama');
        $this->db->from('003_mapel');
        $this->db->order_by('nama', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Mengambil data siswa berdasarkan ID
    public function ambil_siswa_by_id($nis) {
        $this->db->select(' nis, name');
        $this->db->from('003_siswa');
        $this->db->where('nis', $nis);
        $query = $this->db->get();
        return $query->row();
    }

    // Mengambil data mata pelajaran berdasarkan ID
    public function ambil_mapel_by_id($id) {
        $this->db->select('id, kode, nama');
        $this->db->from('003_mapel');
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Mengambil nilai berdasarkan NIS siswa (sudah ada)
    public function ambil_nilai_by_nis($nis) {
        $this->db->select('n.id, n.mapel, m.nama AS nama_mapel, n.tugas, n.formatif, n.uts, n.uas, n.final_score');
        $this->db->from('003_nilai n');
        $this->db->join('003_mapel m', 'n.mapel = m.kode', 'left');
        $this->db->where('n.nis', $nis);
        $query = $this->db->get();
        return $query->result();
    }

    // Fungsi untuk menambahkan user baru ke database (sudah ada)
    public function tambah_user($data) {
        return $this->db->insert('003_users', $data);
    }

    // OPSIONAL: Cek duplikasi nilai (siswa + mapel)
    public function cek_nilai_exists($nis, $kode_mapel) {
        $this->db->where('nis', $nis);
        $this->db->where('mapel', $kode_mapel);
        $query = $this->db->get('003_nilai');
        return $query->num_rows() > 0;
    }

    // ============ DASHBOARD AKADEMIK METHODS (TAMBAHAN MINIMAL) ============
    
    // Method untuk mendapatkan siswa aktif saja
    public function get_siswa_aktif() {
        $this->db->where('status', 'aktif');
        return $this->db->count_all_results('003_siswa');
    }
    
    // Method untuk mendapatkan detail siswa dengan jumlah nilai untuk dashboard
    // (Modifikasi dari ambil_semua_siswa untuk kebutuhan dashboard)
    public function get_siswa_with_details() {
        $this->db->select('s.nis, s.name, s.status, s.created_at, COUNT(n.id) as total_nilai');
        $this->db->from('003_siswa s');
        $this->db->join('003_nilai n', 's.nis = n.nis', 'left');
        $this->db->group_by('s.nis, s.name, s.status, s.created_at');
        $this->db->order_by('s.name', 'ASC');
        $query = $this->db->get();
        
        $result = $query->result();
        
        // Format data untuk view
        foreach ($result as $key => $siswa) {
            // Format tanggal
            if (!empty($siswa->created_at)) {
                $result[$key]->tanggal_daftar = date('d-m-Y', strtotime($siswa->created_at));
            } else {
                $result[$key]->tanggal_daftar = 'Tidak diketahui';
            }
            
            // Set status display dengan kapitalisasi yang benar
            $result[$key]->status = ucfirst($siswa->status);
        }
        
        return $result;
    }
    
    // Method untuk mendapatkan statistik dashboard lengkap
    public function get_dashboard_statistics() {
        $stats = array();
        
        // Total siswa - menggunakan count dari ambil_semua_siswa
        $all_siswa = $this->ambil_semua_siswa();
        $stats['total_siswa'] = count($all_siswa);
        
        // Siswa aktif
        $stats['siswa_aktif'] = $this->get_siswa_aktif();
        
        // Total mata pelajaran - menggunakan count dari ambil_semua_mapel
        $all_mapel = $this->ambil_semua_mapel();
        $stats['total_mapel'] = count($all_mapel);
        
        // Total nilai - menggunakan count dari ambil_semua_nilai_join
        $all_nilai = $this->ambil_semua_nilai_join();
        $stats['total_nilai'] = count($all_nilai);
        
        return $stats;
    }

    // Method Cek Siswa Yang Tidak Meimilki akun
    public function get_siswa_without_user() {
        $this->db->select('003_siswa.*');
        $this->db->from('003_siswa');
        $this->db->join('003_users', '003_users.username = 003_siswa.nis', 'left');
        $this->db->where('003_users.username IS NULL');
        $this->db->where('003_siswa.status', 'aktif'); // Hanya siswa aktif
        return $this->db->get()->result();
    }

}