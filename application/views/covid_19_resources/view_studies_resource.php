<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs" style="font-size:16px;" >
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>

<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">

  <?php
  if($elements->type=="Bulletin" or $elements->type=="Newsletter")
  {
    $type_doc=($elements->type=="Bulletin")?"Bulletin":"Brief";
   ?>
  <div class="x_panel">
  <div class="x_content">
    <form id="form_save_covid_resources" method="POST" class="form-horizontal" enctype="multipart/form-data">
    <ul class="nav nav-tabs">
      <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
      <li><a data-toggle="tab" href="#tab_fr">French</a></li>
    </ul>
    <div class="tab-content">
      <div id="tab_en" class="tab-pane fade in active" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-1">Title </label>
          <div class="col-md-11">
            <input id="title_en" name="title_en" readonly value="<?= $elements->title_en ?>" class="form-control" type="text" required >
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-1">Authors</label>
          <div class="col-md-11">
            <input id="authors_en" name="authors_en" readonly value="<?= $elements->authors_en ?>" class="form-control" type="text" required >
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-1"><?= $type_doc ?> (PDF)</label>
          <div class="col-md-11">
            <a href="/aka/uploads/<?= $elements->pdf_file_en ?>" target="_blank"><?= $elements->pdf_file_en ?></a>
          </div>
        </div>
        <div class="form-group" style="margin-top:15px;">
          <label class="col-md-1">Illustration</label>
          <div class="col-md-11">
            &nbsp;&nbsp;<a href="/aka/uploads/<?= $elements->illustration_filename ?>" target="_blank"><?= $elements->illustration_filename ?></a>
          </div>
        </div>
      </div>

      <div id="tab_fr" class="tab-pane fade" style="padding: 40px 0px 0px 0px;">
        <div class="form-group">
          <label class="col-md-1">Title</label>
          <div class="col-md-11">
            <input id="title_fr" name="title_fr" readonly value="<?= $elements->title_fr ?>" class="form-control" type="text" required >
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-1">Authors</label>
          <div class="col-md-11">
            <input id="authors_fr" name="authors_fr" readonly value="<?= $elements->authors_fr ?>" class="form-control" type="text" required>
          </div>
        </div>
        <br/>
        <div class="form-group">
          <label class="col-md-1"><?= $type_doc ?> (PDF)</label>
          <div class="col-md-11">
            <a href="/aka/uploads/<?= $elements->pdf_file_fr ?>" target="_blank"><?= $elements->pdf_file_fr ?></a>
          </div>
        </div>
        <div class="form-group" style="margin-top:15px;">
          <label class="col-md-1">Illustration</label>
          <div class="col-md-11">
            &nbsp;&nbsp;<a href="/aka/uploads/<?= $elements->illustration_filename_fr ?>" target="_blank"><?= $elements->illustration_filename_fr ?></a>
          </div>
        </div>
      </div>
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
      <ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
        <li><a data-toggle="tab" href="#tab_fr">French</a></li>
      </ul>
      <div class="tab-content">
        <div id="tab_en" class="tab-pane fade in active" style="padding:20px 20px 20px 35px;">
          <div class="row">
              <h2 style="color: #3690c5;font-weight: bold;font-size: 20px;">
                <?= $elements->title_en; ?>
              </h2>
          </div>
          <div class="row">
              <div style="color: grey;font-size: 17px;margin-bottom:10px;">
                By <?= $elements->authors_en; ?>
              </div>
          </div>
          <div class="row">
              <div style="color: grey;font-size: 17px;margin-bottom:30px;">
                <span><i class="fa fa-calendar"></i> <?= date('F j, Y',strtotime($elements->publication_date)); ?></span>
              </div>
          </div>
          <div class="row">
            <?= $elements->content_en; ?>
          </div>
          <div class="row">
            <label>Image</label>
            <span><a href="/aka/uploads/<?= $elements->illustration_filename ?>" target="_blank"><?= $elements->illustration_filename ?></a></span>
          </div>
          <div class="row">
            <label>Thumbnail</label>
            <span><a href="/aka/uploads/<?= $elements->illustration_filename_thumb ?>" target="_blank"><?= $elements->illustration_filename_thumb ?></a></span>
          </div>
        </div>
        <div id="tab_fr" class="tab-pane fade" style="padding: 20px 20px 20px 35px;">
          <div class="row">
              <h2 style="color: #3690c5;font-weight: bold;font-size: 20px;">
                <?= $elements->title_fr; ?>
              </h2>
          </div>
          <div class="row">
              <div style="color: grey;font-size: 17px;margin-bottom:10px;">
                Par <?= $elements->authors_fr; ?>
              </div>
          </div>
          <div class="row">
              <div style="color: grey;font-size: 17px;margin-bottom:30px;">
                <span><i class="fa fa-calendar"></i>
                  <?php setlocale(LC_TIME, "fr_FR"); echo utf8_encode(strftime("%d %B %G", strtotime($elements->publication_date))); ?></span>
              </div>
          </div>
          <div class="row">
            <?= $elements->content_fr; ?>
          </div>
          <div class="row">
            <label>Image</label>
            <span><a href="/aka/uploads/<?= $elements->illustration_filename_fr ?>" target="_blank"><?= $elements->illustration_filename_fr ?></a></span>
          </div>
          <div class="row">
            <label>Thumbnail</label>
            <span><a href="/aka/uploads/<?= $elements->illustration_filename_thumb_fr ?>" target="_blank"><?= $elements->illustration_filename_thumb_fr ?></a></span>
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
</div>
