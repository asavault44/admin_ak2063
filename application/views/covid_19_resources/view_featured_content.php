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
      <div style='float:right;font-size: 18px;float: right;font-weight: bold;color: #ffffff;background: #489e48;padding: 3px 15px;'><?= $elements->category_label; ?></div>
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
              <div style="color: grey;font-size: 17px;margin-bottom:30px;">
                <span><i class="fa fa-calendar"></i> <?= date('F j, Y',strtotime($elements->publication_date)); ?></span>
              </div>
          </div>
          <div class="row">
            <?= $elements->content_en; ?>
          </div>
        </div>
        <div id="tab_fr" class="tab-pane fade" style="padding: 20px 20px 20px 35px;">
          <div class="row">
              <h2 style="color: #3690c5;font-weight: bold;font-size: 20px;">
                <?= $elements->title_fr; ?>
              </h2>
          </div>
          <div class="row">
              <div style="color: grey;font-size: 17px;margin-bottom:30px;">
                <span><i class="fa fa-calendar"></i>
                  <?php setlocale(LC_TIME, "frc"); echo strftime("%d %B %G", strtotime($elements->publication_date)); ?></span>
              </div>
          </div>
          <div class="row">
            <?= $elements->content_fr; ?>
          </div>
        </div>
      </div>
      <div class="row" style="padding-left:25px;">
        <label class="col-md-1">Illustration</label>
        <span class="col-md-11"><a href="/aka/uploads/<?= $elements->illustration_filename ?>" target="_blank"><?= $elements->illustration_filename ?></a></span>
      </div>
      </div>
    </div>
  </div>
</div>
</div>
