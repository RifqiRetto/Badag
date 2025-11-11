<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class antrian extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('antrian_model'); // Perhatikan huruf kecil
        $this->load->helper('url'); // Tambahkan ini untuk base_url()
    }

    // Halaman utama pasien
    public function index() {
        $data['title'] = 'Ambil Nomor Antrian';
        $this->load->view('antrian_form', $data);
    }

    // Simpan antrian baru
    public function ambil() {
        $nama = $this->input->post('nama_pasien');
        $no_terakhir = $this->antrian_model->get_last_number(); // huruf kecil
        $no_baru = $no_terakhir + 1;

        $data = [
            'nama_pasien' => $nama,
            'no_antrian' => $no_baru,
            'status' => 'menunggu', // tambahkan status default
            'tanggal' => date('Y-m-d H:i:s') // tambahkan timestamp
        ];

        $this->antrian_model->insert($data); // huruf kecil
        redirect('antrian/berhasil/'.$no_baru);
    }

    public function berhasil($no) {
        $data['no_antrian'] = $no;
        $this->load->view('antrian_success', $data);
    }

    // Halaman admin
    public function admin() {
        $data['list'] = $this->antrian_model->get_all(); // huruf kecil
        $this->load->view('admin_antrian', $data);  
    }

    // Panggil antrian
    public function panggil($id) {
        $this->antrian_model->update_status($id, 'dipanggil'); // huruf kecil
        redirect('antrian/admin');
    }

    // Selesai antrian
    public function selesai($id) {
        $this->antrian_model->update_status($id, 'selesai'); // huruf kecil
        redirect('antrian/admin');
    }
}