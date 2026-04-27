<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->library('session');

        // cek login
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index() {
        $data['laporan'] = $this->Laporan_model->getAll();
        $this->load->view('dashboard', $data);
    }

    public function simpan() {

        // konfigurasi upload
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';

        $this->load->library('upload', $config);

        $file = "";

        if (!empty($_FILES['foto']['name'])) {
            if ($this->upload->do_upload('foto')) {
                $file = $this->upload->data('file_name');
            }
        }

        $data = [
            'nama' => $this->input->post('nama'),
            'lokasi' => $this->input->post('lokasi'),
            'jenis' => $this->input->post('jenis'),
            'keterangan' => $this->input->post('ket'),
            'foto' => $file
        ];

        if ($this->input->post('id')) {
            // UPDATE
            $this->Laporan_model->update($this->input->post('id'), $data);
        } else {
            // CREATE
            $this->Laporan_model->insert($data);
        }

        redirect('dashboard');
    }

    public function hapus($id) {
        $this->Laporan_model->delete($id);
        redirect('dashboard');
    }

    public function edit($id) {
        $data['edit'] = $this->Laporan_model->getById($id);
        $data['laporan'] = $this->Laporan_model->getAll();
        $this->load->view('dashboard', $data);
    }
}