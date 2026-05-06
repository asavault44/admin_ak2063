<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources" class="btn btn-success btn-xs" style="font-size:16px;" >
      <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>

<style>
th{
  color:#24709e;
}
tr{
  vertical-align: top;
}
td{
  color:#314456;
}
th, .message_lab{
  color:#458bcc;
  font-weight: bold;
}
</style>

<div class="clearfix"></div>

<div class="row">
<div class="col-md-12 col-sm-12 ">
  <div class="x_panel" style="background: #c8cdd2;">
    <table style="width:60%;">
      <tr>
        <th style="width:23%;">Name  </th>
        <th style="width:43%;">Email</th>
        <th style="width:34%;">Country</th>
      </tr>
      <tr>
        <td><?= $elements->name; ?></td>
        <td><?= $elements->email; ?></td>
        <td><?= $elements->country; ?></td>
      </tr>
      <tr style="margin-top:20px;">
        <th style="width:23%;padding-top: 15px;">Outlet  </th>
        <th style="width:43%;padding-top: 15px;">Added on</th>
        <th style="width:34%;padding-top: 15px;"></th>
      </tr>
      <tr>
        <td><?= $elements->outlet; ?></td>
        <td><?= date('F j, Y H:i:s',strtotime($elements->added_on)); ?></td>
        <td></td>
      </tr>
    </table>

      <div style="margin-top:20px;" class="message_lab"> Message </div>
      <?= nl2br($elements->message); ?>
  </div>
  </div>
</div>
</div>
