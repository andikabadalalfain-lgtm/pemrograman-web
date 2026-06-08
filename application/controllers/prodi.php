<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class prodi extends CI_Controller {
    public function __construct()
	{
		parent::__construct();

		$this->load->model('prodiModel');
	}

    public function index()
	{
        $data['prodi'] = $this->prodiModel->getAll();
		
        $header['title'] = "prodi";
		$this->load->view('layout/header', $header);
		$this->load->view('prodi/index', $data);
		$this->load->view('layout/footer');
	}

	public function tambah()
	{
		if ($this->input->post()) {
			$data = [
                'prodi_id'=> $this->input->post('prodi_id', true),
				'fakultas_id' => $this->input->post('fakultas_id', true),
				'prodi_name' => $this->input->post('prodi_name', true),
                'prodi_strata'=> $this->input->post('prodi_strata', true),
			];

			$this->prodiModel->insert($data);
			redirect('prodi');
		}

		$data['fakultas'] = null;
		$data['action'] = base_url('prodi/tambah');
		$data['button'] = 'Simpan';
		
		$header['title'] = 'Tambah program studi';
		$this->load->view('layout/header', $header);
		$this->load->view('prodi/form', $data);
		$this->load->view('layout/footer');
	}

	public function ubah($id)
	{
		$prodi = $this->prodiModel->getById($id);

		if (!$prodi) {
			show_404();
		}

		if ($this->input->post()) {
			$data = [
				'fakultas_id' => $this->input->post('fakultas_id', true),
				'prodi_name' => $this->input->post('prodi_name', true),
                'prodi_strata'=> $this->input->post('prodi_strata', true),
			];

			$this->prodiModel->update($id, $data);
			redirect('prodi');
		}

		$data['prodi'] = $prodi;
		$data['action'] = base_url('prodi/ubah/' . $id);
		$data['button'] = 'Update';
		
		$header['title'] = 'Ubah program studi';
		$this->load->view('layout/header', $header);
		$this->load->view('prodi/form', $data);
		$this->load->view('layout/footer');
	}

	public function hapus($id)
	{
		$this->prodiModel->delete($id);
		redirect('prodi');
	}
}
