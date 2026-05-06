<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs" style="font-size:16px;" >
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">

  <?php
  if($elements->type=="Intro_methodology")
  {
   ?>
  <div class="x_panel">
  <div class="x_content">
    <form id="form_edit_covid_resources" method="POST" class="form-horizontal" enctype="multipart/form-data">
    <ul class="nav nav-tabs">
      <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
      <li><a data-toggle="tab" href="#tab_fr">French</a></li>
    </ul>
    <div class="tab-content">
      <div id="tab_en" class="tab-pane fade in active" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-1">Title<span class="text-danger">*</span></label>
          <div class="col-md-11">
            <input type="hidden" id="id_category" name="id_category"  value="<?= $elements->id_category ?>" />
            <input type="hidden" name="publication_date"  value="<?= $elements->publication_date ?>" />
            <input type="hidden" name="id"  value="<?= $elements->id ?>" />
            <input type="hidden" id="type" name="type"  value="<?= $elements->type ?>" />
            <input id="title_en" name="title_en" value="<?= $elements->title_en ?>" class="form-control" type="text" required >
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-12">Content<span class="text-danger">*</span></label>
          <div class="col-md-12">
            <textarea id="content_en" name="content_en" >
              <?= $elements->content_en ?>
            </textarea>
          </div>
        </div>
      </div>

      <div id="tab_fr" class="tab-pane fade" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-1">Title<span class="text-danger">*</span></label>
          <div class="col-md-11">
            <input id="title_fr" name="title_fr" value="<?= $elements->title_fr ?>" class="form-control" type="text" required >
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-12">Content<span class="text-danger">*</span></label>
          <div class="col-md-12">
            <textarea id="content_fr" name="content_fr" >
              <?= $elements->content_fr ?>
            </textarea>
          </div>
        </div>
      </div>
    </div>
    <br/>
    <div class="form-group" style="display:none;">
      <label class="col-md-1">Illustration<span class="text-danger">*</span></label>
      <span class="col-md-11"><a href="/aka/uploads/<?= $elements->illustration_filename ?>" target="_blank"><?= $elements->illustration_filename ?></a></span>
      <div class="col-md-8">
        <input type="file" id="illustration" name="illustration" size="33" />
        <input type="hidden" id="illustration_old" name="illustration_old" value="<?= $elements->illustration_filename ?>" size="33" />
      </div>
    </div>
    <div class="form-group" style="float:right;padding-right:40px;">
      <input type="submit" class="btn btn-primary" value="Update"/>
    </div>
    </form>
    </div>
    </div>
    <?php
    }
     ?>

  <?php
  if($elements->type=="Bulletin" or $elements->type=="Newsletter")
  {
    $type_doc=($elements->type=="Bulletin")?"Bulletin":"Brief";
   ?>
  <div class="x_panel">
  <div class="x_content">
    <form id="form_edit_covid_resources" method="POST" class="form-horizontal" enctype="multipart/form-data">
    <ul class="nav nav-tabs">
      <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
      <li><a data-toggle="tab" href="#tab_fr">French</a></li>
    </ul>
    <div class="tab-content">
      <div id="tab_en" class="tab-pane fade in active" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-1">Title<span class="text-danger">*</span></label>
          <div class="col-md-11">
            <input type="hidden" id="id_category" name="id_category"  value="<?= $elements->id_category ?>" />
            <input type="hidden" name="publication_date"  value="<?= $elements->publication_date ?>" />
            <input type="hidden" name="id"  value="<?= $elements->id ?>" />
            <input type="hidden" id="type" name="type"  value="<?= $elements->type ?>" />
            <input id="title_en" name="title_en" value="<?= $elements->title_en ?>" class="form-control" type="text" required >
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-1">Authors<span class="text-danger">*</span></label>
          <div class="col-md-11">
            <input id="authors_en" name="authors_en" value="<?= $elements->authors_en ?>" class="form-control" type="text" required >
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-1"><?= $type_doc ?> (PDF)<span class="text-danger">*</span></label>
          <span class="col-md-11"><a href="/aka/uploads/<?= $elements->pdf_file_en ?>" target="_blank"><?= $elements->pdf_file_en ?></a></span>
          <div class="col-md-8">
            <input type="file" id="pdf_file_en" name="pdf_file_en" size="33" />
            <input type="hidden" id="pdf_file_en_old" name="pdf_file_en_old" value="<?= $elements->pdf_file_en ?>" size="33" />
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-1">Illustration<span class="text-danger">*</span></label>
          <span class="col-md-11" style="padding-left:20px;"><a href="/aka/uploads/<?= $elements->illustration_filename ?>" target="_blank"><?= $elements->illustration_filename ?></a></span>
          <div class="col-md-8">
            <input type="file" id="illustration" name="illustration" size="33" />
            <input type="hidden" id="illustration_old" name="illustration_old" value="<?= $elements->illustration_filename ?>" size="33" />
          </div>
        </div>
      </div>

      <div id="tab_fr" class="tab-pane fade" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-1">Title<span class="text-danger">*</span></label>
          <div class="col-md-11">
            <input id="title_fr" name="title_fr" value="<?= $elements->title_fr ?>" class="form-control" type="text" required >
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-1">Authors<span class="text-danger">*</span></label>
          <div class="col-md-11">
            <input id="authors_fr" name="authors_fr" value="<?= $elements->authors_fr ?>" class="form-control" type="text" required>
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-1"><?=  $type_doc ?> (PDF)<span class="text-danger">*</span></label>
          <span class="col-md-11"><a href="/aka/uploads/<?= $elements->pdf_file_fr ?>" target="_blank"><?= $elements->pdf_file_fr ?></a></span>
          <div class="col-md-8">
            <input type="file" id="pdf_file_fr" name="pdf_file_fr" size="33" />
            <input type="hidden" id="pdf_file_fr_old" name="pdf_file_fr_old" value="<?= $elements->pdf_file_fr ?>" size="33" />
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-1">Illustration<span class="text-danger">*</span></label>
          <span class="col-md-11" style="padding-left:20px;"><a href="/aka/uploads/<?= $elements->illustration_filename_fr ?>" target="_blank"><?= $elements->illustration_filename_fr ?></a></span>
          <div class="col-md-8">
            <input type="file" id="illustration_fr" name="illustration_fr" size="33" />
            <input type="hidden" id="illustration_old_fr" name="illustration_old_fr" value="<?= $elements->illustration_filename_fr ?>" size="33" />
          </div>
        </div>
      </div>
    </div>
    <br/>

    <div class="form-group" style="float:right;padding-right:40px;">
      <input type="submit" class="btn btn-primary" value="Update"/>
    </div>
    </form>
    </div>
    </div>
    <?php
    }
     ?>

  <?php
  if($elements->type=="Data_chart_map")
  {
   ?>
  <div class="x_panel">
    <div class="x_content">
      <form id="form_edit_covid_resources" method="POST" class="form-horizontal" enctype="multipart/form-data">
      <ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
        <li><a data-toggle="tab" href="#tab_fr">French</a></li>
      </ul>
      <div class="tab-content">
        <div id="tab_en" class="tab-pane fade in active" style="padding: 40px;">
          <div class="form-group">
            <label class="col-md-1">Title <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input type="hidden" id="id_category" name="id_category"  value="<?= $elements->id_category ?>" />
              <input type="hidden" name="id"  value="<?= $elements->id ?>" />
              <input type="hidden" id="type" name="type"  value="<?= $elements->type ?>" />
              <input type="hidden" name="publication_date"  value="<?= $elements->publication_date ?>" />
              <input id="title_en" name="title_en" class="form-control" value="<?= $elements->title_en ?>" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-1">Authors<span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input id="authors_en" name="authors_en" class="form-control" value="<?= $elements->authors_en ?>" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-12">Content<span class="text-danger">*</span></label>
            <div class="col-md-12">
              <textarea id="content_en" name="content_en" >
                <?= $elements->content_en ?>
              </textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-1">Image<span class="text-danger">*</span></label>
            <span class="col-md-11"><a href="/aka/uploads/<?= $elements->illustration_filename ?>" target="_blank"><?= $elements->illustration_filename ?></a></span>
            <div class="col-md-8">
              <input type="file" id="illustration" name="illustration" size="33" />
              <input type="hidden" id="illustration_old" name="illustration_old" value="<?= $elements->illustration_filename ?>" size="33" />
            </div>
          </div>
          <div class="form-group" style="margin-top:20px;">
            <label class="col-md-1">Thumbnail<span class="text-danger">*</span></label>
            <span class="col-md-11" style="padding-left:30px;"><a href="/aka/uploads/<?= $elements->illustration_filename_thumb ?>" target="_blank"><?= $elements->illustration_filename_thumb ?></a></span>
            <div class="col-md-8">
              <input type="file" id="illustration_filename_thumb" name="illustration_filename_thumb" size="33" />
              <input type="hidden" id="illustration_filename_thumb_old" name="illustration_filename_thumb_old" value="<?= $elements->illustration_filename_thumb ?>" size="33" />
            </div>
          </div>
        </div>
        <div id="tab_fr" class="tab-pane fade" style="padding: 40px;">
          <div class="form-group">
            <label class="col-md-1">Title <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input id="title_fr" name="title_fr" class="form-control" value="<?= $elements->title_fr ?>" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-1">Authors<span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input id="authors_fr" name="authors_fr" class="form-control" value="<?= $elements->authors_fr ?>" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-12">Content<span class="text-danger">*</span></label>
            <div class="col-md-12">
              <textarea id="content_fr" name="content_fr" >
                <?= $elements->content_fr ?>
              </textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-1">Image<span class="text-danger">*</span></label>
            <span class="col-md-11"><a href="/aka/uploads/<?= $elements->illustration_filename_fr ?>" target="_blank"><?= $elements->illustration_filename_fr ?></a></span>
            <div class="col-md-8">
              <input type="file" id="illustration_fr" name="illustration_fr" size="33" />
              <input type="hidden" id="illustration_old_fr" name="illustration_old_fr" value="<?= $elements->illustration_filename_fr ?>" size="33" />
            </div>
          </div>
          <div class="form-group" style="margin-top:20px;">
            <label class="col-md-1">Thumbnail<span class="text-danger">*</span></label>
            <span class="col-md-11" style="padding-left:30px;"><a href="/aka/uploads/<?= $elements->illustration_filename_thumb_fr	 ?>" target="_blank"><?= $elements->illustration_filename_thumb_fr ?></a></span>
            <div class="col-md-8">
              <input type="file" id="illustration_filename_thumb_fr" name="illustration_filename_thumb_fr" size="33" />
              <input type="hidden" id="illustration_filename_thumb_fr_old" name="illustration_filename_thumb_fr_old" value="<?= $elements->illustration_filename_thumb_fr ?>" size="33" />
            </div>
          </div>
        </div>
      </div>

      <div class="form-group" style="float:right;padding-right:40px;">
        <input type="submit" class="btn btn-primary" value="Update"/>
      </div>
      </form>
      </div>
    </div>
    <?php
    }
     ?>
  </div>
</div>
</div>
