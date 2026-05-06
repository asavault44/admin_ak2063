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
                <form id="form_edit_brochure" name="form_edit_brochure" method="POST" class="form-horizontal submit-edit-form"
                      enctype="multipart/form-data" action="<?php echo base_url('brochure/update'); ?>" data-redirect="<?= site_url("brochure/")?> ">

                    <input type="hidden" name="publication_date"
                           value="<?= $elements->publication_date ?>"/>
                    <input type="hidden" name="id" value="<?= $elements->id ?>"/>

                    <div class="form-group">
                        <label class="col-md-2">Title<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="title" name="title" maxlength="150" value="<?= $elements->title ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="control-label col-md-2">Ranking (last rank <?= $max_ranking ?>)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input name="position" id="position" class="form-control" type="number" value="<?= $elements->position ?>" min="1" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Year</label>
                        <div class="col-md-10">
                            <input id="year" name="year"  value="<?= $elements->year ?>"
                                   class="form-control" type="number" min="1900" max="2063">
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Language</label>
                        <div class="col-md-10">
                            <?php
                              //$selectedOption = $elements->language;
                              /*if(isset($_POST['btSubmit'])) {
                                $selectedOption = $_POST['s']; // Value of selected option … but how to use it below?
                              }*/

                              function injectSelectedAttribute($option_value){
                                return $elements->language === $option_value ? 'selected="selected"' : '';
                              }
                            ?>
                            <select id="language" name="language">
                                <option value="english" <?php echo $elements->language === 'english' ? 'selected="selected"' : ''; ?> >English</option>
                                <option value="french" <?php echo $elements->language === 'french'? 'selected="selected"' : ''; ?> >French</option>
                            </select>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="control-label col-md-2">Link<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="link" name="link" class="form-control" type="text" value="<?= $elements->link ?>" required>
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
