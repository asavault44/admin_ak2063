<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs" style="font-size:16px;" >
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>

<style>
iframe{
  width:650px;
  height:450px;
}
th{
  color:#24709e;
}
</style>

<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">
  <div class="x_panel" style="min-height:600px;">
    <table>
      <tr>
        <th>Title (en)</th>
        <th><label style="color: #24709e;">Date:</label></th>
      </tr>
      <tr>
        <td><?= $elements->title_en; ?></td>
        <td><?= $elements->date_webinar; ?></td>
      </tr>
      <tr>
        <th style="padding-top:20px;">Title (fr)</th>
        <td style="padding-top:20px;"><label style="color: #24709e;">Publication date:&nbsp;&nbsp;</label><?= date('F j, Y H:i:s',strtotime($elements->creation_date)); ?></td>
      </tr>
      <tr>
        <td style="padding-top:5px;"><?= $elements->title_fr; ?></td>
        <td style="padding-top:5px;"><label style="color: #24709e;">Last updated on:&nbsp;&nbsp;</label><?= date('F j, Y H:i:s',strtotime($elements->last_update_date)); ?></td>
      </tr>
      <tr><th style="padding-top:20px;">Description (en)</th><th style="padding-top:20px;">Description (fr)</th></tr>
      <tr>
        <td><p style="width:100%;padding-right:20px;padding-top:5px;" rows="6"><?= $elements->description_en; ?></p></td>
        <td><p style="width:100%;padding-top:5px;" rows="6"><?= $elements->description_fr; ?></p></td>
      </tr>
    </table>
    <div style="margin-top:30px;margin-bottom:30px;text-align:center;">
      <?= $elements->url_embed; ?>
    </div>
  </div>
  </div>
</div>
</div>
