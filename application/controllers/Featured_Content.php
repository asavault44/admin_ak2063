<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Featured_Content extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		if(!$this->ion_auth->logged_in())
		{
			redirect('/','refresh');
		}
		$this->load->model('M_Featured_Content', 'm_modele');
		$config['allowed_types']='jpg|png';
		$config['upload_path']='../uploads';
		$this->load->library('upload',$config);
		$this->load->library('image_lib');
		$this->load->helper("file");
	}

	public function index()
	{
		$data['elements'] = $this->m_modele->get_all_featured_content();
		$data['content'] = 'covid_19_resources/featured_content';
		$this->load->view('template/layout',$data);
	}

	public function view()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'covid_19_resources/view_featured_content';
		$this->load->view('template/layout', $data);
	}

	public function add()
	{
		$data['content'] = 'covid_19_resources/add_featured_content';
		$this->load->view('template/layout', $data);
	}

	public function save()
	{
		$this->upload->do_upload('illustration');
		$upload_data=$this->upload->data();
		$illustration_filename =   $upload_data['file_name'];

		$config['image_library'] = 'gd2';
    $config['source_image'] = '../uploads/'.$illustration_filename;
    $config['maintain_ratio'] = FALSE;
    $config['width']     = 382;
    $config['height']   = 238;
    $this->image_lib->clear();
    $this->image_lib->initialize($config);
		$this->image_lib->resize();


		$this->m_modele->category_label = $this->input->post('category_label');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->content_en = $this->input->post('content_en');
		$this->m_modele->content_fr	 = $this->input->post('content_fr');
		$this->m_modele->publication_date = date("Y-m-d H:i:s");
		$this->m_modele->illustration_filename = $illustration_filename;
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		echo json_encode($this->m_modele->save(),JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function edit()
	{
		$args = func_get_args();
    $this->m_modele->id = $args[0];
		$data['elements'] = $this->m_modele->get_record();
		$data['content'] = 'covid_19_resources/edit_featured_content';
		$this->load->view('template/layout', $data);
	}

	public function update()
	{
		if (!empty($_FILES['illustration']['name']))
		{
			$this->upload->do_upload('illustration');
			$upload_data=$this->upload->data();
			$illustration_filename =   $upload_data['file_name'];
			$this->m_modele->illustration_filename = $illustration_filename;

			$config['image_library'] = 'gd2';
	    $config['source_image'] = '../uploads/'.$illustration_filename;
	    $config['maintain_ratio'] = FALSE;
	    $config['width']     = 382;
	    $config['height']   = 238;
	    $this->image_lib->clear();
	    $this->image_lib->initialize($config);
			$this->image_lib->resize();
		}
		else
		{
			$this->m_modele->illustration_filename = $this->input->post('illustration_old');
		}

		$this->m_modele->id = $this->input->post('id');
		$this->m_modele->category_label = $this->input->post('category_label');
		$this->m_modele->title_en = $this->input->post('title_en');
		$this->m_modele->title_fr = $this->input->post('title_fr');
		$this->m_modele->content_en = $this->input->post('content_en');
		$this->m_modele->content_fr = $this->input->post('content_fr');
		$this->m_modele->last_update_date = date("Y-m-d H:i:s");
		$this->m_modele->save();
		echo json_encode($page,JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

	public function delete()
	{
		$args = func_get_args();
		unlink('../uploads/'.$args[1]);
    $this->m_modele->id = $args[0];
		echo json_encode($this->m_modele->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
	}

}
