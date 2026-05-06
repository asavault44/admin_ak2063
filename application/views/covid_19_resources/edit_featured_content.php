<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs" style="font-size:16px;" >
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">
  <div class="x_panel">
    <div class="x_content">
      <form id="form_edit_featured_content" method="POST" class="form-horizontal" enctype="multipart/form-data">
      <div class="tab-content">
        <div class="form-body">
          <div class="form-group">
            <label class="control-label col-md-1">Category <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <select name="category_label">
                <option value="News" <?php if($elements->category_label=="News"){ echo "selected";} ?>>News</option>
                <option value="Highlights"  <?php if($elements->category_label=="Highlights"){ echo "selected";} ?>>Highlights</option>
                <option value="Stories"  <?php if($elements->category_label=="Stories"){ echo "selected";} ?>>Stories</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Title (en) <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input name="id" class="form-control" type="hidden" value="<?= $elements->id ?>">
              <input name="title_en" class="form-control" type="text" value="<?= $elements->title_en ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Title (fr) <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input name="title_fr" class="form-control" type="text"  value="<?= $elements->title_fr ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Content (en)<span class="text-danger">*</span></label>
            <div class="col-md-11">
              <textarea id="content_en" name="content_en" >
                <?= $elements->content_en ?>
              </textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Content (fr) <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <textarea id="content_fr" name="content_fr" >
                <?= $elements->content_fr ?>
              </textarea>
            </div>
          </div>
        </div>
        </div>
      <div class="form-group" style="padding-left:40px;">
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
  </div>
</div>
</div>
