<?php
  class M_Media_List extends  MY_Model{

      public $id;
      public $name;
      public $email;
      public $country;
      public $outlet;
      public $message;
      public $added_on;


      public function get_db_table()
      {
         return 'media_list';
      }

      public function get_db_table_pk()
      {
          return 'id';
      }


  }
