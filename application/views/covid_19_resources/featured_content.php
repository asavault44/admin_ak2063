<div class="row" style="margin: 75px 0px 25px 0px;">
  <div class="col-md-10 col-sm-12">
    <h3 class="title_content">Featured content</h3>
  </div>
  <div class="col-md-2 col-sm-12">
    <button type="button" class="btn btn-info btn-md btn_add_featured_content">New Content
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
                  <th style="width:25%;">Category</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?= $value->category_label; ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_featured_content" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a class="btn btn-edit btn_edit_featured_content" id='<?php echo $value->id; ?>'><i class="fa fa-pencil"></i></a>
                      <a class="btn btn-delete btn_delete_featured_content" illustration_filename='<?php echo $value->illustration_filename; ?>' id='<?php echo $value->id; ?>'><i class="fa fa-trash-o"></i></a>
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


</div>
</div>
