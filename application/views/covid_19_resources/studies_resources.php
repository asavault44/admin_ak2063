<div class="row" style="margin: 75px 0px 25px 0px;">
  <div class="col-md-10 col-sm-12">
    <h3 class="title_content"><?= $title ?></h3>
  </div>
</div>

<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">
  <div class="x_panel">
    <h3 class="title_content_covid">Introduction and Methodology
    </h3>

    <?php if (!empty($element_intro_methodology))
    {
    ?>
    <div class="x_content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-box table-responsive">
            <table class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th style="width:40%;">Title</th>
                  <th style="width:12.5%;">Last updated on</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($element_intro_methodology as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?php if($value->publication_date!='') echo date('F j, Y H:i:s',strtotime($value->last_update_date)); ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-edit btn_edit_resource" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                    </div>
                  </td>
                </tr>
                <?php
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php
    }
    ?>
  </div>

  <br/><br/>

  <div class="x_panel">
    <h3 class="title_content_covid">Bulletins
      <button type="button" class="btn btn-info btn-md btn_add_resource" category="<?= $category ?>" type2="Bulletin">
        <span lass="m-l-5"><i class="fa fa-plus-square"></i>  New bulletin</span>
      </button>
    </h3>

    <?php if (!empty($elements_bulletins))
    {
    ?>
    <div class="x_content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-box table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th style="width:40%;">Title</th>
                  <th style="width:25%;">Authors</th>
                  <th style="width:12.5%;">Publication date</th>
                  <th style="width:12.5%;">Last updated on</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements_bulletins as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?= $value->authors_en; ?></td>
                  <td><?= date('F j, Y H:i:s',strtotime($value->publication_date)); ?></td>
                  <td><?= date('F j, Y H:i:s',strtotime($value->last_update_date)); ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_resource" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a class="btn btn-edit btn_edit_resource" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
<a class="btn btn-delete btn_delete_resource" pdf_file_en="<?php echo $value->pdf_file_en; ?>" pdf_file_fr="<?php echo $value->pdf_file_fr; ?>" illustration_filename='<?php echo $value->illustration_filename; ?>'
  illustration_filename_fr='<?php echo $value->illustration_filename_fr; ?>' id='<?php echo $value->id; ?>'><i class="fa fa-trash-o"></i>
</a>
                    </div>
                  </td>
                </tr>
                <?php
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php
    }
    ?>
  </div>
  <br/><br/>

  <div class="x_panel">
    <h3 class="title_content_covid">Briefs
      <button type="button" class="btn btn-info btn-md btn_add_resource" category="<?= $category ?>" type2="Newsletter">
        <span lass="m-l-5"><i class="fa fa-plus-square"></i>  New brief</span>
      </button>
    </h3>

    <?php if (!empty($elements_newsletters))
    {
    ?>
    <div class="x_content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-box table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th style="width:40%;">Title</th>
                  <th style="width:25%;">Authors</th>
                  <th style="width:12.5%;">Publication date</th>
                  <th style="width:12.5%;">Last updated on</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements_newsletters as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?= $value->authors_en; ?></td>
                  <td><?= date('F j, Y H:i:s',strtotime($value->publication_date)); ?></td>
                  <td><?= date('F j, Y H:i:s',strtotime($value->last_update_date)); ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_resource" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a class="btn btn-edit btn_edit_resource" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                      <a class="btn btn-delete btn_delete_resource" pdf_file_en="<?php echo $value->pdf_file_en; ?>" pdf_file_fr="<?php echo $value->pdf_file_fr; ?>" illustration_filename='<?php echo $value->illustration_filename; ?>' illustration_filename_fr='<?php echo $value->illustration_filename_fr; ?>' id='<?php echo $value->id; ?>'><i class="fa fa-trash-o"></i></a>
                    </div>
                  </td>
                </tr>
                <?php
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php
    }
    ?>
  </div>
  <br/><br/>

  <div class="x_panel">
    <h3 class="title_content_covid">Data, Charts and Maps
      <button type="button" class="btn btn-info btn-md btn_add_resource" category="<?= $category ?>" type2="Data_chart_map">
        <span lass="m-l-5"><i class="fa fa-plus-square"></i>  New Data, Chart or Map</span>
      </button>
    </h3>

    <?php if (!empty($elements_data_charts_maps))
    {
    ?>
    <div class="x_content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-box table-responsive">
            <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th style="width:40%;">Title</th>
                  <th style="width:25%;">Authors</th>
                  <th style="width:12.5%;">Publication date</th>
                  <th style="width:12.5%;">Last updated on</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements_data_charts_maps as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?= $value->authors_en; ?></td>
                  <td><?= date('F j, Y H:i:s',strtotime($value->publication_date)); ?></td>
                  <td><?= date('F j, Y H:i:s',strtotime($value->last_update_date)); ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_resource" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a class="btn btn-edit btn_edit_resource" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                      <a class="btn btn-delete btn_delete_resource" mytype="data" illustration_filename='<?php echo $value->illustration_filename; ?>' illustration_filename_fr='<?php echo $value->illustration_filename_fr; ?>' id='<?php echo $value->id; ?>' illustration_filename_thumb='<?php echo $value->illustration_filename_thumb; ?>' illustration_filename_thumb_fr='<?php echo $value->illustration_filename_thumb_fr; ?>'><i class="fa fa-trash-o"></i></a>
                    </div>
                  </td>
                </tr>
                <?php
                  }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php
    }
    ?>
  </div>




</div>
</div>
