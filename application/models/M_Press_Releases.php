<?php
  class M_Press_Releases extends  MY_Model{

      public $id;
      public $title_en;
      public $title_fr;
      public $publication_date;
      public $pdf_press_rel_en;
      public $pdf_press_rel_fr;
      public $category;
      public $last_update_date;


      public function get_db_table()
      {
         return 'press_releases';
      }

      public function get_db_table_pk()
      {
          return 'id';
      }


  }
