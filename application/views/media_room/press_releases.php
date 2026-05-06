<div class="row" style="margin: 75px 0px 25px 0px;">
  <div class="col-md-9 col-sm-12">
    <h3 class="title_content">Press releases</h3>
  </div>
  <div class="col-md-3 col-sm-12">
    <button type="button" data-toggle="modal" data-target="#add_press_release" class="btn btn-info btn-md">Add a press release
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
            <table id="datatable-responsive2" class="table table-striped table-bordered dt-responsive" cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th style="width:45%;">Title</th>
                  <th style="width:20%;">Publication date</th>
                  <th style="width:20%;">Program</th>
                  <th style="width:15%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements as $value)
                {

                  switch($value->category)
                  {
                    case 'resakss';
                    $category='ReSAKSS';
                    break;

                    case 'agrodep';
                    $category='AGRODEP';
                    break;

                    case 'mamo_panel';
                    $category='MaMo Panel';
                    break;

                    case 'general';
                    $category='General';
                    break;

                  }

                ?>
                <tr>
                  <td><a href="../../press_releases/<?= $value->pdf_press_rel_en; ?>" target="_blank"><?= $value->title_en; ?></a></td>
                  <td><?= $value->publication_date; ?></td>
                  <td><?= $category; ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a title="View" class="btn btn-view btn_view_press_release" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a title="Edit" class="btn btn-edit btn_edit_press_release" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                      <a title="Delete" class="btn btn-delete btn_delete_press_release" id='<?php echo $value->id; ?>' pdf_press_rel_en="<?php echo $value->pdf_press_rel_en; ?>" pdf_press_rel_fr="<?php echo $value->pdf_press_rel_fr; ?>"><i class="fa fa-trash-o"></i>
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
  </div>
  <?php
  }
  ?>


  <!-- Modal: Add Press Release -->
  <div id="add_press_release" class="modal fade" role="dialog" aria-labelledby="modal_formLabel" aria-hidden="true">
    <form id="form_save_press_release" method="POST" class="form-horizontal" enctype="multipart/form-data">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h4 class="modal-title title_content_modal">Add a press release</h4>
        </div>
        <div class="modal-body">
          <div class="form-body">
            <div class="form-group">
              <label class="control-label col-md-3">Title (en) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="title_en" class="form-control" type="text" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Title (fr) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="title_fr" class="form-control" type="text" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Press release file (en)<span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="pdf_press_rel_en" class="form-control" type="file" required >
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Press release file (fr)<span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="pdf_press_rel_fr" class="form-control" type="file" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Program <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <select name="category" required>
                <option value="resakss">ReSAKSS</option>
                <option value="agrodep">AGRODEP</option>
                <option value="mamo_panel">MaMo Panel</option>
                <option value="general">General</option>
              </select>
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
