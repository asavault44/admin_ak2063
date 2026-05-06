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
                <form id="form_edit_job" method="POST" class="form-horizontal"
                      enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-md-2">Title (en)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input type="hidden" name="publication_date"
                                   value="<?= $elements->publication_date ?>"/>
                            <input type="hidden" name="id" value="<?= $elements->id ?>"/>
                            <input id="title_en" name="title_en" value="<?= $elements->title_en ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Title (fr)<span class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="title_en" name="title_fr" value="<?= $elements->title_fr ?>"
                                   class="form-control" type="text" required>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Location<span
                                    class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="location" name="location" value="<?= $elements->location ?>"
                                   class="form-control" type="text" required>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Deadline<span
                                    class="text-danger">*</span></label>
                        <div class="col-md-10">
                            <input id="deadline" name="deadline" value="<?= $elements->deadline ?>"
                                   class="form-control" type="date" required>

                        </div>
                    </div>
                    <br/>
                    <div class="form-group">
                        <label class="col-md-2">Document</label>
                        <span class="col-md-10"></span>
                        <div class="col-md-8">
                            <input type="file" id="job_desc" name="job_desc" size="33"/>
                            <input type="hidden" id="job_desc_old" name="job_desc_old"
                                   value="<?= $elements->job_desc ?>" size="33"/>
                        </div>
                    </div>
                    <br/>
            </div>

            <div class="form-group" style="text-align:left !important;">
                <label class="control-label col-md-2" style="text-align:left !important;">Event type <span
                            class="text-danger">*</span></label>
                <div class="col-md-10">
                    <select name="type" required>
                        <option value="Vacancy" <?php if ($elements->type == "Vacancy") {
                            echo "selected";
                        } ?> >Vacancy
                        </option>
                        <option value="Consultancy" <?php if ($elements->type == "Consultancy") {
                            echo "selected";
                        } ?>>Consultancies
                        </option>
                        <option value="RFP" <?php if ($elements->type == "RFP") {
                            echo "selected";
                        } ?>>Request for Proposal
                        </option>
                        <option value="RFQ" <?php if ($elements->type == "RFQ") {
                            echo "selected";
                        } ?>>Request for Quotation
                        </option>
                        <option value="Internship" <?php if ($elements->type == "Internship") {
                            echo "selected";
                        } ?>>Internship
                        </option>
                        <option value="Other" <?php if ($elements->type == "Other") {
                            echo "selected";
                        } ?>>Other
                        </option>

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
