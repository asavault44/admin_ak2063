<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Brochure extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('/', 'refresh');
        }
        $this->load->model('M_Brochure', 'm_brochure');
        $config['allowed_types'] = 'jpg|png|jpeg|webp';
        $config['upload_path'] = '../assets/images/brochures';
        $this->load->library('upload', $config);
        $this->load->library('image_lib');
        $this->load->helper(array("file", "url", "form"));
    }

    public function index()
    {

        $data['elements'] = $this->m_brochure->get_data();
        $data['content'] = 'brochure/index';
        $this->load->view('template/layout', $data);
    }

    public function add()
    {

        $data['content'] = 'brochure/add';
        $data['max_ranking'] = $this->m_brochure->get_max_value($this->m_brochure->getRankingColumn())->position;
        $this->load->view('template/layout', $data);
    }

    public function delete()
    {
        $args = func_get_args();
        unlink('../assets/images/brochures/' . $args[1]);
        $this->m_brochure->id = $args[0];
        echo json_encode($this->m_brochure->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function edit()
    {
        $args = func_get_args();
        $this->m_brochure->id = $args[0];
        $data['elements'] = $this->m_brochure->get_record();
        $data['max_ranking'] = $this->m_brochure->get_max_value($this->m_brochure->getRankingColumn())->position;
        $data['content'] = 'brochure/edit';
        $this->load->view('template/layout', $data);
    }

    public function update()
    {
        //echo "mog";

        if (!empty($_FILES['image_banner']['name'])) {
            unlink('../assets/images/brochures/' . $this->input->post('image_banner_old'));
            $this->m_brochure->image_banner = $this->uploadImage('image_banner');;
        } else {
            $this->m_brochure->image_banner = $this->input->post('image_banner_old');
        }


        $this->m_brochure->id = $this->input->post('id');
        $this->m_brochure->title = $this->input->post('title');
        $this->m_brochure->position = $this->input->post('position');
        $this->m_brochure->language = $this->input->post('language');
        $this->m_brochure->year = $this->input->post('year');
        $this->m_brochure->link = $this->input->post('link');
        /*$this->m_brochure->title_fr = $this->input->post('title_fr');
        $this->m_brochure->content_en = $this->input->post('content_en');
        $this->m_brochure->content_fr = $this->input->post('content_fr');
        $this->m_brochure->summary_en = $this->input->post('summary_en');
        $this->m_brochure->summary_fr = $this->input->post('summary_fr');
        $this->m_brochure->author = $this->input->post('author');*/
        $this->m_brochure->publication_date = $this->input->post('publication_date');
        $this->m_brochure->last_update_date = date("Y-m-d H:i:s");
        $this->m_brochure->save();


        echo json_encode("", JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function save()
    {
        if (!empty($_FILES['image_banner']['name'])) {
            $image_banner = $this->uploadImage('image_banner');
            $this->m_brochure->image_banner = $image_banner;
        }

        $this->m_brochure->title = $this->input->post('title');
        $this->m_brochure->position = $this->input->post('position');
        $this->m_brochure->language = $this->input->post('language');
        $this->m_brochure->year = $this->input->post('year');
        $this->m_brochure->link = $this->input->post('link');

        /*$this->m_brochure->content_fr = $this->input->post('content_fr');
        $this->m_brochure->summary_en = $this->input->post('summary_en');
        $this->m_brochure->summary_fr = $this->input->post('summary_fr');
        $this->m_brochure->author = $this->input->post('author');*/
        
        $this->m_brochure->publication_date = date("Y-m-d H:i:s");
        $this->m_brochure->last_update_date = date("Y-m-d H:i:s");

        $this->m_brochure->save();
        echo json_encode($this->input->post('page'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

     private function uploadImage($image_name)
    {
        $this->upload->do_upload($image_name);
        $image_data = $this->upload->data();


        return $image_data['file_name'];
    }
}