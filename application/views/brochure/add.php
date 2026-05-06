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
                <!-- <?php $redirect= site_url("brochure/"); ?> -->
                <?php echo form_open_multipart('brochure/save', array('class' => 'form-horizontal submit-add-form', 'id' => 'form_save_brochure','name'=>'form_save_brochure','data-redirect' => site_url("brochure/"))); ?>
                <div class="form-group">
                    <label class="control-label col-md-2">Title<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="title" id="title" class="form-control" type="text" maxlength="150" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Ranking (last rank <?= $max_ranking ?>)<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input name="position" id="position" class="form-control" type="number" min="1" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Year</label>
                    <div class="col-md-10">
                        <input name="year" id="year" class="form-control" type="number" min="1900" max="2063">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Language</label>
                    <div class="col-md-10">
                        <select id="language" name="language">
                            <option value="english">English</option>
                            <option value="french">French</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Link<span class="text-danger">*</span></label>
                    <div class="col-md-10">
                        <input id="link" name="link" class="form-control" type="text" required>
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
                <a href="<?php echo base_url('brochure/'); ?>" class="btn btn-default">Close</a>
            </div>
            </form>
        </div>
    </div>


</div>

