
<?php
$cncId = (int)($cncData['cnc_id'] ?? 0);
$reportId = (int)($report['id'] ?? 0);
$isEdit = ($reportId > 0);
$selectedShift = $report['shift'] ?? '';

$details = !empty($details) ? $details : array();

$timeColumns = array(
    'time_8_9'     => '8:00 AM - 9:00 AM',
    'time_9_10'    => '9:00 AM - 10:00 AM',
    'time_10_11'   => '10:00 AM - 11:00 AM',
    'time_11_12'   => '11:00 AM - 12:00 PM',
    'time_12_1'    => '12:00 PM - 1:00 PM',
    'time_130_230' => '1:30 PM - 2:30 PM',
    'time_230_330' => '2:30 PM - 3:30 PM',
    'time_330_430' => '3:30 PM - 4:30 PM',
    'time_430_530' => '4:30 PM - 5:30 PM',
    'time_530_630' => '5:30 PM - 6:30 PM',
    'time_630_730' => '6:30 PM - 7:30 PM',
    'time_730_830' => '7:30 PM - 8:30 PM'
);

for ($i = count($details); $i < 12; $i++) {
    $details[] = array();
}
?>

<style>
.idr-wrapper {
    padding: 15px;
}

.idr-title {
    text-align: center;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: 1px;
    padding: 15px;
    border: 2px solid #333;
    margin-bottom: 20px;
    background: #f5f7fa;
}

.idr-section {
    background: #fff;
    border: 1px solid #d5dce5;
    border-radius: 5px;
    margin-bottom: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,.05);
}

.idr-section-title {
    background: #eaf2f8;
    padding: 12px 15px;
    font-size: 16px;
    font-weight: 700;
    border-bottom: 1px solid #d5dce5;
}

.idr-section-body {
    padding: 20px;
}

.idr-form label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
}

.idr-form .form-group {
    margin-bottom: 18px;
}

.idr-form .form-control {
    height: 38px;
    border-radius: 4px;
}

.idr-table {
    min-width: 1500px;
}

.idr-table th {
    background: #eaf2f8;
    text-align: center;
    vertical-align: middle !important;
    white-space: nowrap;
    padding: 10px !important;
}

.idr-table td {
    vertical-align: middle !important;
    padding: 5px !important;
}

.idr-table input {
    min-width: 85px;
    text-align: center;
}

.idr-table .parameter-input {
    min-width: 160px;
    text-align: left;
}

.idr-table .lunch-header,
.idr-table .lunch-cell {
    background: #fff0c2 !important;
    color: #8a5700;
    font-weight: 700;
    text-align: center;
    min-width: 110px;
    white-space: normal;
}

.idr-table .lunch-cell {
    font-size: 12px;
}

.idr-actions {
    padding: 15px;
    background: #f9fafb;
    border-top: 1px solid #ddd;
}

.idr-required {
    color: #dd4b39;
}

@media(max-width:767px) {
    .idr-wrapper {
        padding: 5px;
    }

    .idr-section-body {
        padding: 12px;
    }

    .idr-title {
        font-size: 18px;
    }
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <h1>
            <i class="fa fa-file-text-o"></i>
            <?= $isEdit ? 'Edit' : 'Add' ?> Inprocess Dimensional Report
        </h1>
    </section>

    <section class="content idr-wrapper">

        <form id="dimensionalReportForm">

            <input type="hidden" name="cnc_id" value="<?= $cncId ?>">
            <input type="hidden" name="report_id" value="<?= $reportId ?>">

            <div class="idr-title">
                INPROCESS DIMENSIONAL REPORT
            </div>

            <!-- REPORT INFORMATION -->

            <div class="idr-section">

                <div class="idr-section-title">
                    <i class="fa fa-info-circle"></i>
                    Report Information
                </div>

                <div class="idr-section-body">

                    <div class="row">

                        <!-- OPERATOR -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>
                                    Operator Name
                                    <span class="idr-required">*</span>
                                </label>

                                <select name="operator_id"
                                        class="form-control"
                                        required>

                                    <option value="">Select Operator</option>

                                    <?php if (!empty($operatorList)) {
                                        foreach ($operatorList as $operator) { ?>

                                            <option value="<?= $operator['operator_id'] ?>"
                                                <?= (($report['operator_id'] ?? '') == $operator['operator_id']) ? 'selected' : '' ?>>

                                                <?= html_escape($operator['operator_name']) ?>

                                            </option>

                                    <?php }
                                    } ?>

                                </select>
                            </div>
                        </div>

                        <!-- JOB NO -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Job No.</label>

                                <input type="text"
                                       name="job_no"
                                       class="form-control"
                                       value="<?= html_escape($report['job_no'] ?? $cncData['job_no'] ?? '') ?>"
                                       readonly>
                            </div>
                        </div>

                        <!-- OPERATION -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label> Operation</label>

                                <select name="parameter_id" id="parameter_id" class="form-control">

                                    <option value="">Select Operation</option>

                                    <?php if (!empty($operationList)) {
                                        foreach ($operationList as $operation) { ?>

                                            <option value="<?= $operation['parameter_id'] ?>"
                                                <?= (($report['parameter_id'] ?? '') == $operation['parameter_id']) ? 'selected' : '' ?>>

                                                <?= html_escape($operation['setup_name']) ?>

                                            </option>

                                    <?php }
                                    } ?>

                                </select>
                            </div>
                        </div>

                        <!-- MACHINE NO -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Machine No.</label>

                                <select name="machine_id" class="form-control">

                                    <option value="">Select Machine</option>

                                    <?php if (!empty($machinmasterList)) {
                                        foreach ($machinmasterList as $machine) { ?>

                                            <option value="<?= $machine['machine_id'] ?>"
                                                <?= (($report['machine_id'] ?? '') == $machine['machine_id']) ? 'selected' : '' ?>>

                                                <?= html_escape($machine['machine_no']) ?>

                                            </option>

                                    <?php }
                                    } ?>

                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <!-- DOCUMENT NO -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Document No.</label>

                                <input type="text"
                                       name="document_no"
                                       class="form-control"
                                       value="<?= html_escape($report['document_no'] ?? 'SQ/IDR/45 rev.01') ?>">
                            </div>
                        </div>

                        <!-- PART NO -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Part No.</label>

                                <input type="text"
                                       name="part_no"
                                       class="form-control"
                                       value="<?= html_escape($report['part_no'] ?? $cncData['part_number'] ?? '') ?>"
                                       readonly>
                            </div>
                        </div>

                        <!-- FG -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>F.G</label>

                                <input type="text"
                                       name="fg"
                                       class="form-control"
                                       value="<?= html_escape($report['fg'] ?? $cncData['part_description'] ?? '') ?>"
                                       placeholder="Enter F.G">
                            </div>
                        </div>

                        <!-- MATERIAL GRADE -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <!-- <label>Material Grade</label> -->

                                <input type="hidden"
                                       name="material_grade"
                                       class="form-control"
                                       value="<?= html_escape($report['material_grade'] ?? $cncData['material_grade'] ?? '') ?>">

                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <!-- SHIFT -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Shift</label>

                                <select name="shift" id="shift" class="form-control">

                                    <option value="">Select Shift</option>

                                    <option value="Shift 1"
                                        <?= (($report['shift'] ?? '') == 'Shift 1') ? 'selected' : '' ?>>
                                        Shift 1
                                    </option>

                                    <option value="Shift 2"
                                        <?= (($report['shift'] ?? '') == 'Shift 2') ? 'selected' : '' ?>>
                                        Shift 2
                                    </option>

                                </select>
                            </div>
                        </div>

                        <!-- DATE -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Date</label>

                                <input type="date"
                                       name="report_date"
                                       class="form-control"
                                       value="<?= html_escape($report['report_date'] ?? date('Y-m-d')) ?>">
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- DIMENSIONAL MEASUREMENT -->

            <div class="idr-section">

                <div class="idr-section-title">
                    <i class="fa fa-table"></i>
                    Dimensional Measurement Details
                </div>

                <div class="idr-section-body">

                    <p class="text-muted">
                        Enter parameter and hourly measurement values.
                    </p>

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped idr-table">

                            <thead>
                                <tr>

                                    <th width="60">Sr. No.</th>
                                    <th>Parameter</th>

                                    <?php foreach ($timeColumns as $column => $label) { ?>

                                        <th class="time-heading" data-slot="<?= array_search($column, array_keys($timeColumns), true) + 1 ?>"><?= $label ?></th>

                                        <?php if ($column === 'time_12_1') { ?>

                                            <th class="lunch-header break-heading">
                                                1:00 PM - 1:30 PM
                                                <br>
                                                LUNCH BREAK
                                            </th>

                                        <?php } ?>

                                    <?php } ?>

                                </tr>
                            </thead>

                            <tbody>

                            <?php for ($i = 0; $i < 12; $i++) {
                                $detail = $details[$i] ?? array();
                            ?>

                                <tr>

                                    <td class="text-center">
                                        <strong><?= $i + 1 ?></strong>

                                        <input type="hidden"
                                               name="details[<?= $i ?>][sr_no]"
                                               value="<?= $i + 1 ?>">
                                    </td>

                                    <td>
                                        <input type="text"
                                               name="details[<?= $i ?>][parameter]"
                                               class="form-control parameter-input setup-parameter"
                                               data-row="<?= $i ?>"
                                               value="<?= html_escape($detail['parameter'] ?? '') ?>">
                                    </td>

                                    <?php foreach ($timeColumns as $column => $label) { ?>

                                        <td class="time-cell" data-slot="<?= array_search($column, array_keys($timeColumns), true) + 1 ?>">
                                            <input type="text"
                                                   name="details[<?= $i ?>][<?= $column ?>]"
                                                   class="form-control measurement-input"
                                                   value="<?= html_escape($detail[$column] ?? '') ?>">
                                        </td>

                                        <?php if ($column === 'time_12_1') { ?>

                                            <td class="lunch-cell break-cell">
                                                LUNCH<br>BREAK
                                            </td>

                                        <?php } ?>

                                    <?php } ?>

                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

            <!-- INSPECTION DETAILS -->

            <div class="idr-section">

                <div class="idr-section-title">
                    <i class="fa fa-check-square-o"></i>
                    Inspection Details
                </div>

                <div class="idr-section-body">

                    <div class="row">

                        <!-- INSPECTED BY -->
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Inspected By</label>

                                <input type="text"
                                       name="inspected_by"
                                       class="form-control"
                                       value="<?= html_escape($report['inspected_by'] ?? '') ?>"
                                       placeholder="Enter inspected by">
                            </div>
                        </div>

                        <!-- OPERATOR SIGN -->
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label>Operator Sign</label>

                                <input type="text"
                                       name="operator_sign"
                                       class="form-control"
                                       value="<?= html_escape($report['operator_sign'] ?? '') ?>"
                                       placeholder="Enter operator sign">
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- SAVE / BACK -->

            <div class="idr-section">

                <div class="idr-actions">

                    <button type="submit"
                            id="saveReportBtn"
                            class="btn btn-success">

                        <i class="fa fa-save"></i>
                        <?= $isEdit ? 'Update Report' : 'Save Report' ?>

                    </button>

                    <a href="<?= ADMIN_PATH ?>inprocessdaimensionalreport/<?= $cncId ?>"
                       class="btn btn-default">

                        <i class="fa fa-arrow-left"></i>
                        Back

                    </a>

                </div>

            </div>

        </form>

    </section>
</div>

<!-- AJAX SAVE / UPDATE -->

<script>
$(document).ready(function () {

    // Shift-wise timing configuration. Same 12 database columns are reused.
    var shift1Times = [
        '8:00 AM - 9:00 AM',
        '9:00 AM - 10:00 AM',
        '10:00 AM - 11:00 AM',
        '11:00 AM - 12:00 PM',
        '12:00 PM - 1:00 PM',
        '1:30 PM - 2:30 PM',
        '2:30 PM - 3:30 PM',
        '3:30 PM - 4:30 PM',
        '4:30 PM - 5:30 PM',
        '5:30 PM - 6:30 PM',
        '6:30 PM - 7:30 PM',
        '7:30 PM - 8:30 PM'
    ];

    var shift2Times = [
        '3:30 PM - 4:30 PM',
        '4:30 PM - 5:30 PM',
        '5:30 PM - 6:30 PM',
        '6:30 PM - 7:30 PM',
        '7:30 PM - 8:30 PM',
        '9:00 PM - 10:00 PM',
        '10:00 PM - 11:00 PM',
        '11:00 PM - 12:00 AM'
    ];

    function changeShiftTiming(clearUnused) {
        var shift = $('#shift').val();
        var times = shift === 'Shift 2' ? shift2Times : shift1Times;
        var visibleCount = shift === 'Shift 2' ? 8 : 12;

        $('.time-heading, .time-cell').each(function () {
            var slot = parseInt($(this).attr('data-slot'), 10);
            if (slot <= visibleCount) {
                $(this).show();
                if ($(this).hasClass('time-heading')) {
                    $(this).text(times[slot - 1] || '');
                }
            } else {
                $(this).hide();
                if (clearUnused) {
                    $(this).find('input').val('');
                }
            }
        });

        if (shift === 'Shift 2') {
            $('.break-heading').html('8:30 PM - 9:00 PM<br>DINNER BREAK');
            $('.break-cell').html('DINNER<br>BREAK');
        } else {
            $('.break-heading').html('1:00 PM - 1:30 PM<br>LUNCH BREAK');
            $('.break-cell').html('LUNCH<br>BREAK');
        }
    }

    $('#shift').on('change', function () {
        changeShiftTiming(true);
    });

    // Correct timing is also applied when opening an existing report.
    changeShiftTiming(false);

    // // Setup select karte hi Parameter Master se parameters load honge.
    // $('#parameter_id').on('change', function () {

    //     var setupId = $(this).val();

    //     if (!setupId) {
    //         $('.setup-parameter').val('');
    //         return;
    //     }

    //     $.ajax({
    //         url: "<?= ADMIN_PATH ?>getSetupParameters",
    //         type: "POST",
    //         data: {
    //             parameter_id: setupId
    //         },
    //         dataType: "json",

    //         beforeSend: function () {
    //             $('.setup-parameter').prop('disabled', true).val('');
    //         },

    //         success: function (response) {

    //             $('.setup-parameter').val('');

    //             if (response.status && Array.isArray(response.parameters)) {

    //                 $.each(response.parameters, function (index, item) {

    //                     if (index < 12) {
    //                         var parameterName = item.parameter_name || item.parameter || '';

    //                         $('.setup-parameter[data-row="' + index + '"]')
    //                             .val(parameterName);
    //                     }

    //                 });

    //                 if (response.parameters.length === 0) {
    //                     Swal.fire(
    //                         'No Parameters Found',
    //                         'No parameters are configured for this setup.',
    //                         'warning'
    //                     );
    //                 }

    //             } else {
    //                 Swal.fire(
    //                     'No Parameters Found',
    //                     response.message || 'No parameters are configured for this setup.',
    //                     'warning'
    //                 );
    //             }
    //         },

    //         error: function (xhr) {
    //             console.log(xhr.responseText);

    //             Swal.fire(
    //                 'Error!',
    //                 'Unable to load setup parameters.',
    //                 'error'
    //             );
    //         },

    //         complete: function () {
    //             $('.setup-parameter').prop('disabled', false);
    //         }
    //     });

    // });

    // $('#dimensionalReportForm').on('submit', function (e) {

    //     e.preventDefault();

    //     var form = $(this);
    //     var saveBtn = $('#saveReportBtn');

    //     if (!form[0].checkValidity()) {
    //         form[0].reportValidity();
    //         return false;
    //     }

    //     $.ajax({

    //         url: "<?= ADMIN_PATH ?>saveInprocessDimensionalReport",
    //         type: "POST",
    //         data: form.serialize(),
    //         dataType: "json",

    //         beforeSend: function () {

    //             saveBtn.prop('disabled', true);

    //             saveBtn.html(
    //                 '<i class="fa fa-spinner fa-spin"></i> Saving...'
    //             );
    //         },

    //       success: function (response) {

    //             console.log('Save Response:', response);

    //             if (response.status === true) {

    //                 Swal.fire({
    //                     icon: 'success',
    //                     title: 'Success!',
    //                     text: response.message,
    //                     timer: 1200,
    //                     showConfirmButton: false
    //                 }).then(function () {

    //                     window.location.href = response.redirect;

    //                 });

    //             } else {

    //                 Swal.fire('Error', response.message || 'Unable to save report', 'error');

    //             }
    //         },

    //         error: function (xhr) {

    //             console.log(xhr.responseText);

    //             Swal.fire(
    //                 'Error!',
    //                 'Something went wrong while saving the report.',
    //                 'error'
    //             );

    //             saveBtn.prop('disabled', false);

    //             saveBtn.html(
    //                 '<?= $isEdit ? 'Update Report' : 'Save Report' ?>'
    //             );
    //         }

    //     });

    //     return false;
    // });

});
</script>



<script>
$(document).ready(function () {

    // =====================================
    // LOAD SETUP PARAMETERS
    // =====================================

    $('#parameter_id').on('change', function () {

        var setupId = $(this).val();

        if (!setupId) {
            $('.setup-parameter').val('');
            return;
        }

        $.ajax({
            url: "<?= ADMIN_PATH ?>getSetupParameters",
            type: "POST",
            data: {
                parameter_id: setupId
            },
            dataType: "json",

            beforeSend: function () {
                $('.setup-parameter').prop('disabled', true).val('');
            },

            success: function (response) {

                $('.setup-parameter').val('');

                if (response.status && Array.isArray(response.parameters)) {

                    $.each(response.parameters, function (index, item) {

                        if (index < 12) {

                            var parameterName =
                                item.parameter_name || item.parameter || '';

                            $('.setup-parameter[data-row="' + index + '"]')
                                .val(parameterName);
                        }
                    });

                    if (response.parameters.length === 0) {
                        Swal.fire(
                            'No Parameters Found',
                            'No parameters are configured for this setup.',
                            'warning'
                        );
                    }

                } else {

                    Swal.fire(
                        'No Parameters Found',
                        response.message || 'No parameters are configured for this setup.',
                        'warning'
                    );
                }
            },

            error: function (xhr) {
                console.log('Parameter Error:', xhr.responseText);

                Swal.fire(
                    'Error!',
                    'Unable to load setup parameters.',
                    'error'
                );
            },

            complete: function () {
                $('.setup-parameter').prop('disabled', false);
            }
        });

    });


    // =====================================
    // SAVE / UPDATE DIMENSIONAL REPORT
    // =====================================

    $('#dimensionalReportForm').on('submit', function (e) {

        e.preventDefault();

        var form = $(this);
        var saveBtn = $('#saveReportBtn');

        var originalButtonText =
            <?= json_encode($isEdit ? 'Update Report' : 'Save Report') ?>;

        if (!form[0].checkValidity()) {
            form[0].reportValidity();
            return false;
        }

        $.ajax({

            url: "<?= ADMIN_PATH ?>saveInprocessDimensionalReport",

            type: "POST",

            data: form.serialize(),

            dataType: "json",

            beforeSend: function () {

                saveBtn.prop('disabled', true);

                saveBtn.html(
                    '<i class="fa fa-spinner fa-spin"></i> Saving...'
                );
            },

            success: function (response) {

                console.log('Save Response:', response);

                if (response.status === true || response.status == 1) {

                    var redirectUrl = response.redirect;

                    // Fallback URL if controller redirect is missing.
                    if (!redirectUrl) {
                        redirectUrl =
                            <?= json_encode(ADMIN_PATH . 'inprocessdaimensionalreport/' . $cncId) ?>;
                    }

                    // Redirect independently of SweetAlert.
                    setTimeout(function () {
                        window.location.replace(redirectUrl);
                    }, 1200);

                    // Success notification.
                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            title: 'Success!',
                            text: response.message || 'Report saved successfully.',
                            icon: 'success',
                            timer: 1000,
                            showConfirmButton: false
                        });
                    }

                } else {

                    saveBtn.prop('disabled', false);
                    saveBtn.html(originalButtonText);

                    Swal.fire(
                        'Error!',
                        response.message || 'Unable to save report.',
                        'error'
                    );
                }
            },

            error: function (xhr, status, error) {

                console.log('AJAX Status:', status);
                console.log('AJAX Error:', error);
                console.log('Server Response:', xhr.responseText);

                saveBtn.prop('disabled', false);
                saveBtn.html(originalButtonText);

                Swal.fire(
                    'Error!',
                    'Something went wrong while saving the report.',
                    'error'
                );
            }

        });

        return false;
    });

});
</script>

