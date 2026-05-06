<div class="row">
  <div class="col-md-10 col-sm-12">
  </div>
  <div class="col-md-2 col-sm-12">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs">
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
  </div>
</div>

<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">
  <div class="x_panel">
    <div class="x_content">
      <ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#tab_en">English</a></li>
        <li><a data-toggle="tab" href="#tab_fr">French</a></li>
      </ul>
      <div class="tab-content">
        <div id="tab_en" class="tab-pane fade in active" style="padding: 40px;">
          <div class="row">
              <h2 style="color: #1abb9c;font-weight: bold;font-size: 20px;">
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
        </div>
        <div id="tab_fr" class="tab-pane fade" style="padding: 40px;">
          <div class="row">
              <h2 style="color: #1abb9c;font-weight: bold;font-size: 20px;">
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
                  <?php setlocale(LC_TIME, "fr_FR"); echo strftime("%d %B %G", strtotime($elements->publication_date)); ?></span>
              </div>
          </div>
          <div class="row">
            <?= $elements->content_fr; ?>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>
</div>
</div>
