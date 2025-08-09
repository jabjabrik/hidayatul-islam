<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tendik extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('base_model');
		is_logged_in();
	}

	public function index()
	{
		$data['title'] = 'Tenaga Pendidik';
		$data['data_result'] = $this->base_model->get_all('tendik');
		$this->load->view('admin/tendik/index', $data);
	}

	public function insert()
	{
		$data['nama'] = $this->input->post('nama');
		$data['foto'] = upload_file('foto');
		$this->base_model->insert('tendik', $data);
		redirect('tendik');
	}

	public function edit()
	{
		$id_tendik = trim($this->input->post('id_tendik', true));

		$foto = $this->base_model->get_one_data_by('tendik', 'id_tendik', $id_tendik)->foto;

		unlink("./uploads/$foto");
		$data['nama'] = $this->input->post('nama');
		$data['foto'] = upload_file('foto');

		$this->base_model->update('tendik', $data, $id_tendik);
		redirect('tendik');
	}


	public function delete($id_tendik = null)
	{
		if (is_null($id_tendik)) redirect('tendik');

		$foto = $this->base_model->get_one_data_by('tendik', 'id_tendik', $id_tendik)->foto;
		unlink("./uploads/$foto");

		$this->base_model->delete('tendik', $id_tendik);
		redirect('tendik');
	}
}
