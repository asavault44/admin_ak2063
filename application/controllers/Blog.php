<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Blog extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('/', 'refresh');
        }
        $this->load->model('M_Blog', 'm_blog');
        $config['allowed_types'] = 'jpg|png|jpeg|webp';
        $config['upload_path'] = '../assets/images/blog';
        $this->load->library('upload', $config);
        $this->load->library('image_lib');
        $this->load->helper(array("file", "url", "form"));
    }

    public function index()
    {

        $data['elements'] = $this->m_blog->get_data();
        $data['content'] = 'blog/index';
        $this->load->view('template/layout', $data);
    }

    public function add()
    {

        $data['content'] = 'blog/add';
        $this->load->view('template/layout', $data);
    }

    public function delete()
    {
        $args = func_get_args();
        unlink('../assets/images/blog/' . $args[1]);
        $this->m_blog->id = $args[0];
        echo json_encode($this->m_blog->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function edit()
    {
        $args = func_get_args();
        $this->m_blog->id = $args[0];
        $data['elements'] = $this->m_blog->get_record();
        $data['content'] = 'blog/edit';
        $this->load->view('template/layout', $data);
    }

    public function update()
    {

        if (!empty($_FILES['image_banner']['name'])) {
            unlink('../assets/images/blog/' . $this->input->post('image_banner_old'));
            $this->m_blog->image_banner = $this->uploadImage('image_banner');;
        } else {
            $this->m_blog->image_banner = $this->input->post('image_banner_old');
        }


        $this->m_blog->id = $this->input->post('id');
        $this->m_blog->title_en = $this->input->post('title_en');
        $this->m_blog->title_fr = $this->input->post('title_fr');
        $this->m_blog->content_en = $this->input->post('content_en');
        $this->m_blog->content_fr = $this->input->post('content_fr');
        $this->m_blog->summary_en = $this->input->post('summary_en');
        $this->m_blog->summary_fr = $this->input->post('summary_fr');
        $this->m_blog->author = $this->input->post('author');
        $this->m_blog->publication_date = $this->input->post('publication_date');
        $this->m_blog->last_update_date = date("Y-m-d H:i:s");
        $this->m_blog->save();

        echo json_encode("", JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function save()
    {
        if (!empty($_FILES['image_banner']['name'])) {
            $image_banner = $this->uploadImage('image_banner');
            $this->m_blog->image_banner = $image_banner;
        }

        $this->m_blog->title_en = $this->input->post('title_en');
        $this->m_blog->title_fr = $this->input->post('title_fr');
        $this->m_blog->content_en = $this->input->post('content_en');
        $this->m_blog->content_fr = $this->input->post('content_fr');
        $this->m_blog->summary_en = $this->input->post('summary_en');
        $this->m_blog->summary_fr = $this->input->post('summary_fr');
        $this->m_blog->author = $this->input->post('author');
        $this->m_blog->publication_date = date("Y-m-d H:i:s");
        $this->m_blog->last_update_date = date("Y-m-d H:i:s");
        $this->m_blog->save();
        echo json_encode($this->input->post('page'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    private function uploadImage($image_name)
    {
        $this->upload->do_upload($image_name);
        $image_data = $this->upload->data();

        if ($image_data['is_image'] && ($image_data['width'] != 360 || $image_data['height'] != 184)) {

            $config = array(
                'image_library' => 'gd2',
                'source_image' => $image_data['full_path'],
                'maintain_ratio' => FALSE,
                'width' => 360,
                'height' => 184,
            );

            $this->image_lib->clear();
            $this->image_lib->initialize($config);
            $this->image_lib->resize();
        }

        return $image_data['file_name'];
    }
}
