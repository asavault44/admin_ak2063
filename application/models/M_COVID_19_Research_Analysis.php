<?php
  class M_COVID_19_Research_Analysis extends  MY_Model{

      public $id;
      public $id_category;
      public $publication_date;
      public $authors_en;
      public $authors_fr;
      public $title_en;
      public $title_fr;
      public $content_en;
      public $content_fr;
      public $type;
      public $pdf_file_en;
      public $pdf_file_fr;
      public $illustration_filename;
      public $illustration_filename_fr;
      public $illustration_filename_thumb;
      public $illustration_filename_thumb_fr;
      public $last_update_date;


      public function get_db_table()
      {
         return 'covid_19_content';
      }

      public function get_db_table_pk()
      {
          return 'id';
      }

      public function get_intro_methodology($id_category=''){

    	if(!empty($id_category))
    		{
          $array = ['a.id_category' => $id_category, 'a.type' => 'Intro_methodology'];

    			$this->db->select('a.id,a.authors_en,a.title_en,a.publication_date,a.last_update_date,a.illustration_filename')
    			->from('covid_19_content a')
    			->where($array)
    			;
    		}
        $query = $this->db->get();
        return $query->result();
      }

      public function get_list_bulletins($id_category=''){

    	if(!empty($id_category))
    		{
          $array = ['a.id_category' => $id_category, 'a.type' => 'Bulletin'];

    			$this->db->select('a.id,a.authors_en,a.title_en,a.publication_date,a.last_update_date,a.illustration_filename,a.illustration_filename_fr,a.pdf_file_en,a.pdf_file_fr')
    			->from('covid_19_content a')
    			->where($array)
    			;
    		}
        $query = $this->db->get();
        return $query->result();
      }

      public function get_list_newsletters($id_category=''){

    	if(!empty($id_category))
    		{
          $array = ['a.id_category' => $id_category, 'a.type' => 'Newsletter'];

    			$this->db->select('a.id,a.authors_en,a.title_en,a.publication_date,a.last_update_date,a.illustration_filename,a.illustration_filename_fr,a.pdf_file_en,a.pdf_file_fr')
    			->from('covid_19_content a')
    			->where($array)
    			;
    		}
        $query = $this->db->get();
        return $query->result();
      }

      public function get_list_data_charts_maps($id_category=''){

    	if(!empty($id_category))
    		{
          $array = ['a.id_category' => $id_category, 'a.type' => 'Data_chart_map'];

    			$this->db->select('a.id,a.authors_en,a.title_en,a.publication_date,a.last_update_date,a.illustration_filename,a.illustration_filename_fr,a.pdf_file_en,a.pdf_file_fr,a.illustration_filename_thumb,a.illustration_filename_thumb_fr')
    			->from('covid_19_content a')
    			->where($array)
    			;
    		}
        $query = $this->db->get();
        return $query->result();
      }


  }
