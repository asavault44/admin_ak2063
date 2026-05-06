<div class="row" style="float: right;margin: 15px 10px 14px 0px;">
    <button type="button" onclick="window.history.back();" data-toggle="modal" data-target="#add_covid_resources"
            class="btn btn-success btn-xs" style="font-size:16px;">
        <span lass="m-l-5"><i class="fa fa-arrow-left"></i></span> Back
    </button>
</div>
<div class="clearfix"></div>

<div class="row">
    <div class="col-md-12 col-sm-12 ">


        <?php
        if ($elements) {
        ?>
        <div class="x_panel">
            <div class="x_content">
                <form id="form_edit_annual_reports" method="POST" class="form-horizontal"
                      enctype="multipart/form-data">

                    <input type="hidden" name="publication_date"
                           value="<?= $elements->publication_date ?>"/>
                    <input type="hidden" name="id" value="<?= $elements->id ?>"/>

                    <div class="form-group">
                        <label class="col-md-2">Title (en)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="title_en" name="title_en" maxlength="150" value="<?= $elements->title_en ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Title (fr)</label>
                        <div class="col-md-10">
                            <input id="title_en" name="title_fr" maxlength="150" value="<?= $elements->title_fr ?>"
                                   class="form-control" type="text">
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="control-label col-md-2">Link<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input name="link" class="form-control" type="text" value="<?= $elements->link ?>" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Image banner<span
                                    class="text-danger">*</span></label>
                        <span class="col-md-10"></span>
                        <div class="col-md-8">
                            <input type="file" id="image-banner" name="image_banner" size="33"/>
                            <input type="hidden" id="image_banner_old" name="image_banner_old"
                                   value="<?= $elements->image_banner ?>" size="33"/>
                        </div>
                    </div>
                    <!--<br/>
                    <div class="form-group">
                        <label class="col-md-2">Content (en)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <textarea name="content_en"
                                      class="form-control tinyeditor"><?= $elements->content_en ?></textarea>

                        </div>
                    </div>
                    <br/>

                    <div class="form-group">
                        <label class="col-md-2">Content (fr)</label>
                        <div class="col-md-10">
                            <textarea name="content_fr"
                                      class="form-control tinyeditor"><?= $elements->content_fr ?></textarea>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Summary (en)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <textarea name="summary_en" maxlength="250"
                                      class="form-control"><?= $elements->summary_en ?></textarea>

                        </div>
                    </div>
                    <br/>

                    <div class="form-group">
                        <label class="col-md-2">Summary (fr)</label>
                        <div class="col-md-10">
                            <textarea name="summary_fr" maxlength="250"
                                      class="form-control"><?= $elements->summary_fr ?></textarea>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Author(s)</label>
                        <div class="col-md-10">
                            <small>Please separate the authors with ;</small>
                            <input id="author" name="author" value="<?= $elements->author ?>" class="form-control"
                                   type="text">
                        </div>
                    </div>-->
                    <br/>

            </div>
            <br/>

            <div class="form-group" style="float:right;padding-right:40px;">
                <input type="submit" class="btn btn-primary" value="Update"/>
                <a href="<?php echo base_url('events/'); ?>" class="btn btn-default">Close</a>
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
