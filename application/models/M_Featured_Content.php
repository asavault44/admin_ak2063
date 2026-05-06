<?php
  class M_Featured_Content extends  MY_Model{

      public $id;
      public $category_label;
      public $title_en;
      public $title_fr;
      public $publication_date;
      public $content_en;
      public $content_fr;
      public $last_update_date;


      public function get_db_table()
      {
         return 'featured_content';
      }

      public function get_db_table_pk()
      {
          return 'id';
      }

      public function get_all_featured_content(){
        $this->db->select('a.*')
        ->from('featured_content a');
        $query = $this->db->get();
        return $query->result();
      }


  }
