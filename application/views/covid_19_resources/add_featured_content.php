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
      <form id="form_save_featured_content" method="POST" class="form-horizontal" enctype="multipart/form-data">
      <div class="tab-content">
        <div class="form-body">
          <div class="form-group">
            <label class="control-label col-md-1">Category <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <select name="category_label">
                <option value="News">News</option>
                <option value="Highlights">Highlights</option>
                <option value="Stories">Stories</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Title (en) <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input name="title_en" class="form-control" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Title (fr) <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <input name="title_fr" class="form-control" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Content (en)<span class="text-danger">*</span></label>
            <div class="col-md-11">
              <textarea id="content_en" name="content_en" ></textarea>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-md-1">Content (fr) <span class="text-danger">*</span></label>
            <div class="col-md-11">
              <textarea id="content_en" name="content_fr" ></textarea>
            </div>
          </div>
        </div>
        </div>
        <br/>
      <div class="form-group">
        <label class="col-md-1">Illustration<span class="text-danger">*</span></label>
        <div class="col-md-11" style="padding-left:30px;">
          <input type="file" id="illustration" name="illustration" size="33" required/>
        </div>
      </div>
      <div class="form-group" style="float:right;padding-right:40px;">
        <input type="submit" class="btn btn-primary" value="Save"/>
      </div>
      </form>
      </div>
    </div>
  </div>
</div>
</div>
