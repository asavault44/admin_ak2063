<div class="row" style="margin: 75px 0px 25px 0px;">
  <div class="col-md-10 col-sm-12">
    <h3 class="title_content">Webinars</h3>
  </div>
  <div class="col-md-2 col-sm-12">
    <button type="button" data-toggle="modal" data-target="#add_webinar" class="btn btn-info btn-md">Add a Webinar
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
                  <th style="width:25%;">Date</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements as $value)
                {
                ?>
                <tr>
                  <td><?= $value->title_en; ?></td>
                  <td><?= $value->date_webinar; ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_webinar" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
                      <a class="btn btn-edit" data-toggle="modal" data-target="#edit_webinar"
                      data-id='<?= $value->id; ?>' data-title_en='<?= $value->title_en; ?>'
                      data-title_fr='<?= $value->title_fr; ?>' data-date_webinar='<?= $value->date_webinar; ?>'
                      data-description_en='<?= $value->description_en; ?>'
                      data-description_fr='<?= $value->description_fr; ?>'
                      data-creation_date='<?= $value->creation_date; ?>'
                      data-id_category='<?= $value->id_category; ?>'
                      data-url_embed='<?= $value->url_embed; ?>'
                      data-url_embed_fr='<?= $value->url_embed_fr; ?>'>
                      <i class="fa fa-pencil"></i></a>
                      <a class="btn btn-delete btn_delete_webinar" id='<?php echo $value->id; ?>'>
                        <i class="fa fa-trash-o"></i>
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


  <!-- Modal: Add Webinar -->
  <div id="add_webinar" class="modal fade" role="dialog" aria-labelledby="modal_formLabel" aria-hidden="true">
    <form id="form_save_webinar" method="POST" class="form-horizontal">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h4 class="modal-title title_content_modal">Add a webinar</h4>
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
              <label class="control-label col-md-3">Workstreams <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <select name="id_category">
                  <option value="1">Production systems disruption</option>
                  <option value="2">Vulnerability hot spots</option>
                  <option value="3">Food price tracking</option>
                  <option value="4">Macro effects of trade disruption</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Date <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="date_webinar" class="form-control" type="date" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Description (en) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <textarea style="width:100%;" rows="6" name="description_en" required></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Description (fr) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <textarea style="width:100%;" rows="6" name="description_fr" ></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Video embed code (en)<span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="url_embed" class="form-control" type="text" >
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Video embed code (fr)<span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="url_embed_fr" class="form-control" type="text" required>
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

  <!-- Modal: Edit webinar -->
  <div id="edit_webinar" class="modal fade" role="dialog" aria-labelledby="modal_formLabel" aria-hidden="true">
    <form id="form_edit_webinar" method="POST" class="form-horizontal">
    <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h4 class="modal-title title_content_modal">Edit a webinar</h4>
        </div>
        <div class="modal-body">
          <div class="form-body">
            <div class="form-group">
              <label class="control-label col-md-3">Title (en) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="id" id="id" class="form-control" type="hidden" >
                <input name="creation_date" id="creation_date" class="form-control" type="hidden" >
                <input name="title_en" id="title_en" class="form-control" type="text" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Title (fr) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="title_fr" id="title_fr" class="form-control" type="text" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Workstreams <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <select name="id_category" id="id_category">
                  <option value="1">Production systems disruption</option>
                  <option value="2">Vulnerability hot spots</option>
                  <option value="3">Food price tracking</option>
                  <option value="4">Macro effects of trade disruption</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Date <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="date_webinar" id="date_webinar" class="form-control" type="date" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Description (en) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <textarea style="width:100%;" rows="6" name="description_en" id="description_en" ></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Description (fr) <span class="text-danger">*</span></label>
              <div class="col-md-9">
                <textarea style="width:100%;" rows="6" name="description_fr" id="description_fr" ></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Video embed code (en)<span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="url_embed" id="url_embed" class="form-control" type="text" required>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-3">Video embed code (fr)<span class="text-danger">*</span></label>
              <div class="col-md-9">
                <input name="url_embed_fr" id="url_embed_fr" class="form-control" type="text" required>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <input type="submit" class="btn btn-primary" value="Update"/>
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
          </div>
        </div>
      </div>
    </form>
  </div>


</div>
</div>
