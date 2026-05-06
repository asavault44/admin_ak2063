<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs" style="font-size:16px;" >
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">


  <?php
  if($elements)
  {
   ?>
  <div class="x_panel">
  <div class="x_content">
    <form id="form_edit_press_release" method="POST" class="form-horizontal" enctype="multipart/form-data">
    <ul class="nav nav-tabs">
      <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
      <li><a data-toggle="tab" href="#tab_fr">French</a></li>
    </ul>
    <div class="tab-content">
      <div id="tab_en" class="tab-pane fade in active" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-2">Title<span class="text-danger">*</span></label>
          <div class="col-md-10">
            <input type="hidden" name="publication_date"  value="<?= $elements->publication_date ?>" />
            <input type="hidden" name="id"  value="<?= $elements->id ?>" />
            <input id="title_en" name="title_en" value="<?= $elements->title_en ?>" class="form-control" type="text" required >
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-2"> Press release (PDF)<span class="text-danger">*</span></label>
          <span class="col-md-10"><a href="/press_releases/<?= $elements->pdf_press_rel_en ?>" target="_blank"><?= $elements->pdf_press_rel_en ?></a></span>
          <div class="col-md-8">
            <input type="file" id="pdf_press_rel_en" name="pdf_press_rel_en" size="33" />
            <input type="hidden" id="pdf_press_rel_en_old" name="pdf_press_rel_en_old" value="<?= $elements->pdf_press_rel_en ?>" size="33" />
          </div>
        </div>
        <br/>
      </div>
      <div id="tab_fr" class="tab-pane fade in" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-2">Title<span class="text-danger">*</span></label>
          <div class="col-md-10">
            <input type="hidden" name="publication_date"  value="<?= $elements->publication_date ?>" />
            <input type="hidden" name="id"  value="<?= $elements->id ?>" />
            <input id="title_en" name="title_fr" value="<?= $elements->title_fr ?>" class="form-control" type="text" required >
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-2"> Press release (PDF)<span class="text-danger">*</span></label>
          <span class="col-md-10"><a href="/press_releases/<?= $elements->pdf_press_rel_fr ?>" target="_blank"><?= $elements->pdf_press_rel_fr ?></a></span>
          <div class="col-md-8">
            <input type="file" id="pdf_press_rel_fr" name="pdf_press_rel_fr" size="33" />
            <input type="hidden" id="pdf_press_rel_fr_old" name="pdf_press_rel_fr_old" value="<?= $elements->pdf_press_rel_fr ?>" size="33" />
          </div>
        </div>
        <br/>
      </div>
    </div>

    <div class="form-group" style="text-align:left !important;">
      <label class="control-label col-md-2" style="text-align:left !important;">Program <span class="text-danger">*</span></label>
      <div class="col-md-10">
        <select name="category" required>
        <option value="resakss" <?php if ($elements->category	=="resakss") { echo "selected" ;}?>>ReSAKSS</option>
        <option value="agrodep" <?php if ($elements->category	=="agrodep") { echo "selected" ;}?>>AGRODEP</option>
        <option value="mamo_panel" <?php if ($elements->category	=="mamo_panel") { echo "selected" ;}?>>MaMo Panel</option>
        <option value="general" <?php if ($elements->category	=="general") { echo "selected" ;}?>>General</option>
      </select>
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

  </div>
</div>
</div>
