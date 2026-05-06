<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Job extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->ion_auth->logged_in()) {
            redirect('/', 'refresh');
        }
        $this->load->model('M_Job', 'm_job');
        $config['allowed_types'] = 'pdf';
        $config['upload_path'] = '../jobs';
        $this->load->library('upload', $config);
        $this->load->library('image_lib');
        $this->load->helper(array("file", "url", "form"));
    }

    public function index()
    {

        $data['elements'] = $this->m_job->get_data();
        $data['content'] = 'job/index';
        $this->load->view('template/layout', $data);
    }

    public function add()
    {

        $data['content'] = 'blog/add';
        $this->load->view('template/layout', $data);
    }

    public function view()
    {
        $args = func_get_args();
        $this->m_job->id = $args[0];
        $data['elements'] = $this->m_job->get_record();
        $data['content'] = 'job/view';
        $this->load->view('template/layout', $data);
    }

    public function delete()
    {
        $args = func_get_args();
        unlink('../assets/images/blog/' . $args[1]);
        unlink('../assets/images/blog/' . $args[2]);
        $this->m_job->id = $args[0];
        echo json_encode($this->m_job->delete(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function edit()
    {
        $args = func_get_args();
        $this->m_job->id = $args[0];
        $data['elements'] = $this->m_job->get_record();
        $data['content'] = 'job/edit';
        $this->load->view('template/layout', $data);
    }

    public function update()
    {

        if (!empty($_FILES['job_desc']['name'])) {
            unlink('../jobs/' . $this->input->post('job_desc_old'));
            $this->m_job->job_desc = $this->uploadPDF('job_desc');;
        } else {
            $this->m_job->job_desc = $this->input->post('job_desc_old');
        }


        $this->m_job->id = $this->input->post('id');
        $this->m_job->title_en = $this->input->post('title_en');
        $this->m_job->title_fr = $this->input->post('title_fr');
        $this->m_job->type = $this->input->post('type');
        $this->m_job->location = $this->input->post('location');
        $this->m_job->deadline = $this->input->post('deadline');

        $this->m_job->publication_date = $this->input->post('publication_date');
        $this->m_job->last_update_date = date("Y-m-d H:i:s");
        $this->m_job->save();

        echo json_encode("", JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    public function save()
    {
        if (!empty($_FILES['job_desc']['name'])) {
            $job_desc = $this->uploadPDF('job_desc');
            $this->m_job->job_desc = $job_desc;
        }

        $this->m_job->title_en = $this->input->post('title_en');
        $this->m_job->title_fr = $this->input->post('title_fr');
        $this->m_job->type = $this->input->post('type');
        $this->m_job->location = $this->input->post('location');
        $this->m_job->deadline = $this->input->post('deadline');

        $this->m_job->publication_date = date("Y-m-d H:i:s");
        $this->m_job->last_update_date = date("Y-m-d H:i:s");
        $this->m_job->save();
        echo json_encode($this->input->post('page'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    }

    private function uploadPDF($pdf_name)
    {
        $this->upload->do_upload($pdf_name);
        $pdf_data = $this->upload->data();


        return $pdf_data['file_name'];
    }
}
