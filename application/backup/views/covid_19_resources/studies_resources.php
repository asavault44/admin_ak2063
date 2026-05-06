<div class="row">
  <div class="col-md-10 col-sm-12">
    <h3 class="title_content"><?= $title ?></h3>
  </div>
  <div class="col-md-2 col-sm-12">
    <button type="button" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs">New Content
      <span lass="m-l-5"><i class="fa fa-plus-square"></i></span>
    </button>
  </div>
</div>

<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">
  <?php if (!empty($elements))
  {
  ?>
  <div class="x_panel">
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
                <?php foreach ($elements as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?= $value->authors_en; ?></td>
                  <td><?= date('F j, Y H:j:s',strtotime($value->publication_date)); ?></td>
                  <td><?= date('F j, Y H:j:s',strtotime($value->last_update_date)); ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_resource" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a class="btn btn-edit btn_edit_resource" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                      <a class="btn btn-delete btn_delete_resource" id='<?php echo $value->id; ?>'><i class="fa fa-trash-o"></i></a>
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
  </div>
  <?php
  }
  ?>



  <!-- Modal: Add Covid studies -->
  <div id="add_covid_resources" class="modal fade" role="dialog" aria-labelledby="modal_formLabel" aria-hidden="true">
    <form id="form_save_covid_resources" method="POST" class="form-horizontal">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h4 class="modal-title title_content_modal"><?= $title ?></h4>
        </div>
        <div class="modal-body">
          <div class="form-body">
            <ul class="nav nav-tabs">
              <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
              <li><a data-toggle="tab" href="#tab_fr">French</a></li>
            </ul>
            <div class="tab-content">
              <div id="tab_en" class="tab-pane fade in active">
                <div class="form-group">
                  <label class="control-label col-md-2">Title <span class="text-danger">*</span></label>
                  <div class="col-md-10">
                    <input type="hidden" id="id_category" name="id_category"  value="<?php echo $id_category; ?>" />
                    <input id="title_en" name="title_en" class="form-control" type="text" >
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-2">Authors<span class="text-danger">*</span></label>
                  <div class="col-md-10">
                    <input id="authors_en" name="authors_en" class="form-control" type="text" >
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-2">Content<span class="text-danger">*</span></label>
                  <div class="col-md-10">
                    <textarea id="content_en" name="content_en">
                    </textarea>
                  </div>
                </div>
              </div>
              <div id="tab_fr" class="tab-pane fade">
                <div class="form-group">
                  <label class="control-label col-md-2">Title <span class="text-danger">*</span></label>
                  <div class="col-md-10">
                    <input id="title_fr" name="title_fr" class="form-control" type="text" >
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-2">Authors<span class="text-danger">*</span></label>
                  <div class="col-md-10">
                    <input id="authors_fr" name="authors_fr" class="form-control" type="text" >
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-md-2">Content <span class="text-danger">*</span></label>
                  <div class="col-md-10">
                    <textarea id="content_fr" name="content_fr">
                    </textarea>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <div class="modal-footer">
            <input type="submit" class="btn btn-primary" value="Save"/>
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
          </div>
        </div>
      </div>
    </form>
  </div>




</div>
</div>
