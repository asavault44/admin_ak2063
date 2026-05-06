<?php
  class M_Webinars extends  MY_Model{

      public $id;
      public $title_en;
      public $title_fr;
      public $id_category;
      public $date_webinar;
      public $description_en;
      public $description_fr;
      public $url_embed;
      public $url_embed_fr;
      public $creation_date;
      public $last_update_date;


      public function get_db_table()
      {
         return 'webinars';
      }

      public function get_db_table_pk()
      {
          return 'id';
      }

      public function get_list_webinars(){
        $this->db->select('a.*')
        ->from('webinars a');
        $query = $this->db->get();
        return $query->result();
      }


  }
