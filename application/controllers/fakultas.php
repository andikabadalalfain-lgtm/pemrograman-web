<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fakultas extends CI_Controller {
    public function __construct()
	{
		parent::__construct();

		$this->load->model('fakultasModel');
	}

    public function index()
	{
        $data['fakultas'] = $this->fakultasModel->getAll();
		
        $header['title'] = "fakultas";
		$this->load->view('layout/header', $header);
		$this->load->view('fakultas/index', $data);
		$this->load->view('layout/footer');
	}

	public function tambah()
	{
		if ($this->input->post()) {
			$data = [
				'fakultas_id' => $this->input->post('fakultas_id', true),
				'fakultas_name' => $this->input->post('fakultas_name', true),
			];

			$this->fakultasModel->insert($data);
			redirect('fakultas');
		}

		$data['fakultas'] = null;
		$data['action'] = base_url('fakultas/tambah');
		$data['button'] = 'Simpan';
		
		$header['title'] = 'Tambah fakultas';
		$this->load->view('layout/header', $header);
		$this->load->view('fakultas/form', $data);
		$this->load->view('layout/footer');
	}

	public function ubah($id)
	{
		$fakultas = $this->fakultasModel->getById($id);

		if (!$fakultas) {
			show_404();
		}

		if ($this->input->post()) {
			$data = [
				'fakultas_id' => $this->input->post('fakultas_id', true),
				'fakultas_name' => $this->input->post('fakultas_name', true),
			];

			$this->fakultasModel->update($id, $data);
			redirect('fakultas');
		}

		$data['fakultas'] = $fakultas;
		$data['action'] = base_url('fakultas/ubah/' . $id);
		$data['button'] = 'Update';
		
		$header['title'] = 'Ubah fakultas';
		$this->load->view('layout/header', $header);
		$this->load->view('fakultas/form', $data);
		$this->load->view('layout/footer');
	}

	public function hapus($id)
	{
		$this->fakultasModel->delete($id);
		redirect('fakultas');
	}
}
