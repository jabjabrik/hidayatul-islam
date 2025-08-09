<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prestasi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('base_model');
		is_logged_in();
	}

	public function index()
	{
		$data['title'] = 'Prestasi';
		$data['data_result'] = $this->base_model->get_all('prestasi');
		$this->load->view('admin/prestasi/index', $data);
	}

	public function insert()
	{
		$data['deskripsi'] = $this->input->post('deskripsi');
		$data['foto'] = upload_file('foto');
		$this->base_model->insert('prestasi', $data);
		redirect('prestasi');
	}

	public function edit()
	{
		$id_prestasi = trim($this->input->post('id_prestasi', true));

		$foto = $this->base_model->get_one_data_by('prestasi', 'id_prestasi', $id_prestasi)->foto;

		unlink("./uploads/$foto");
		$data['deskripsi'] = $this->input->post('deskripsi');
		$data['foto'] = upload_file('foto');

		$this->base_model->update('prestasi', $data, $id_prestasi);
		redirect('prestasi');
	}


	public function delete($id_prestasi = null)
	{
		if (is_null($id_prestasi)) redirect('prestasi');

		$foto = $this->base_model->get_one_data_by('prestasi', 'id_prestasi', $id_prestasi)->foto;
		unlink("./uploads/$foto");

		$this->base_model->delete('prestasi', $id_prestasi);
		redirect('prestasi');
	}
}
