
<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-list"></i> Edit Parameter Master
            <small>Update Parameter Details</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">

            <div class="col-md-12">

                <div class="box box-primary">

                    <div class="box-header with-border">
                        <h3 class="box-title">Parameter Details</h3>
                    </div>

                    <form id="editParameterForm" method="post">

                        <input type="hidden"
                            name="parameter_id"
                            id="parameter_id"
                            value="<?php echo $parameterData['parameter_id']; ?>">

                        <div class="box-body">

                            <div class="row">

                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label>
                                            Part Number
                                            <span style="color:red">*</span>
                                        </label>

                                        <select name="fc_id"
                                            id="fc_id"
                                            class="form-control">

                                            <option value="">Select Part Number</option>

                                            <?php foreach($fcList as $fc) { ?>

                                                <option value="<?php echo $fc['fin_id']; ?>"
                                                    <?php echo ($parameterData['fc_id'] == $fc['fin_id']) ? 'selected' : ''; ?>>

                                                    <?php echo htmlspecialchars($fc['part_number'], ENT_QUOTES, 'UTF-8'); ?>

                                                </option>

                                            <?php } ?>

                                        </select>

                                        <span class="fc_id_error text-danger"></span>

                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label>
                                           Setup Name
                                            <span style="color:red">*</span>
                                        </label>

                                        <select name="setup_name"
                                            id="setup_name"
                                            class="form-control">
                                            <option value="">Select Setup Name</option>
                                            <option value="Setup 1" <?php  if($parameterData['setup_name'] == 'Setup 1') { echo 'selected'; } ?>>Setup 1</option>
                                            <option value="Setup 2" <?php  if($parameterData['setup_name'] == 'Setup 2') { echo 'selected'; } ?>>Setup 2</option>
                                            <option value="Setup 3" <?php  if($parameterData['setup_name'] == 'Setup 3') { echo 'selected'; } ?>>Setup 3</option>
                                            <option value="Setup 4" <?php  if($parameterData['setup_name'] == 'Setup 4') { echo 'selected'; } ?>>Setup 4</option>
                                        </select>
                                        <span class="setup_name_error text-danger"></span>

                                    </div>

                                </div>


                            </div>

                            <hr>

                            <div class="row">

                                <?php for($i=1; $i<=12; $i++) { ?>

                                    <div class="col-md-6">

                                        <div class="form-group">

                                            <label>
                                                Parameter <?php echo $i; ?>
                                            </label>

                                            <input type="text"
                                                name="parameter_<?php echo $i; ?>"
                                                id="parameter_<?php echo $i; ?>"
                                                class="form-control"
                                                value="<?php echo htmlspecialchars($parameterData['parameter_'.$i] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                placeholder="Enter Parameter <?php echo $i; ?>"
                                                maxlength="255">

                                        </div>

                                    </div>

                                <?php } ?>

                            </div>

                            <span class="parameters_error text-danger"></span>

                        </div>

                        <div class="box-footer">

                            <button type="button"
                                id="updateParameter"
                                class="btn btn-primary">

                                <i class="fa fa-save"></i> Update

                            </button>

                            <a href="<?php echo base_url(); ?>parametermaster"
                                class="btn btn-default">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

</div>
