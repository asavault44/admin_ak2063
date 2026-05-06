<?php
  class M_COVID_19_Research_Analysis_category extends  MY_Model{

      public $id;
      public $label_en;
      public $label_fr;
      public $date_last_modif;

      public function get_db_table()
      {
         return 'covid_19_categories';
      }

      public function get_db_table_pk()
      {
          return 'id';
      }

  }
