<div class="row" style="margin: 75px 0px 25px 0px;">
  <div class="col-md-10 col-sm-12">
    <h3 class="title_content">Media database</h3>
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
                  <th style="width:25%;">Name</th>
                  <th style="width:25%;">Email</th>
                  <th style="width:20%;">Country</th>
                  <th style="width:20%;">Added on</th>
                  <th style="width:10%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($elements as $value)
                {
                ?>
                <tr>
                  <td><?= $value->name; ?></td>
                  <td><?= $value->email; ?></td>
                  <td><?= $value->country; ?></td>
                  <td><?= $value->added_on; ?></td>
                  <td style="text-align:center;">
                    <div class="btn-group" role="group" aria-label="group-453">
                      <a class="btn btn-view btn_view_media_list" id='<?php echo $value->id; ?>'><i class="fa fa-eye"></i></a>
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
