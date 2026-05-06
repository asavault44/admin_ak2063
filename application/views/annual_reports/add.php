<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources"
            class="btn btn-success btn-xs" style="font-size:16px;">
        <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 ">


        <div class="x_panel">
            <div class="x_content">

                <?php echo form_open_multipart('annual_reports/save', array('class' => 'form-horizontal', 'id' => 'form_save_annual_reports')); ?>
                <div class="form-group">
                    <label class="control-label col-md-2">Title (en)<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="title_en" id="title_en" class="form-control" type="text" maxlength="150" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Title (fr)</label>
                    <div class="col-md-10">
                        <input name="title_fr" class="form-control" maxlength="150" type="text">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Link<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="link" class="form-control" type="text" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Image banner<span
                                class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="image_banner" class="form-control" type="file" required>
                    </div>
                </div>
                <!--<div class="form-group">
                    <label class="control-label col-md-2">Content (en)</label>
                    <div class="col-md-10">
                        <textarea name="content_en" class="form-control tinyeditor"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Content (fr)</label>
                    <div class="col-md-10">
                        <textarea name="content_fr" class="form-control tinyeditor"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Summary (en)</label>
                    <div class="col-md-10">
                        <textarea name="summary_en" maxlength="250" class="form-control"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Summary (fr)</label>
                    <div class="col-md-10">
                        <textarea name="summary_fr" maxlength="250" class="form-control"></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Author(s) </label>
                    <div class="col-md-10">
                        <small>Please separate the authors with ;</small>
                        <input name="author" id="author" class="form-control" type="text"
                               placeholder="Please separate the authors with ;">
                    </div>
                </div>-->
            </div>

            <br/>

            <div class="form-group" style="float:right;padding-right:40px;">
                <input type="submit" class="btn btn-primary" value="Save"/>
                <a href="<?php echo base_url('annual_reports/'); ?>" class="btn btn-default">Close</a>
            </div>
            </form>
        </div>
    </div>


</div>

