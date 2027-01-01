
<?php
$cncId = (int)($cncData['cnc_id'] ?? 0);

$report = $report ?? array();

$isEdit = !empty($isEdit);

$shift = $report['shift'] ?? 'Shift 1';

$timeSlots = array(

    'Shift 1' => array(
        // '7:00 TO 8:00 a.m.',
        '8:00 TO 9:00 a.m.',
        '9:00 TO 10:00 a.m.',
        '10:00 TO 11:00 a.m.',
        '11:00 TO 12:00 p.m.',
        '12:00 TO 1:00 p.m.',
        '1:00 TO 1:30 p.m.',
        '1:30 TO 2:30 p.m.',
        '2:30 TO 3:30 p.m.',
        '3:30 TO 4:30 p.m.',
        '4:30 TO 5:30 p.m.',
        '5:30 TO 6:30 p.m.',
        '6:30 TO 7:30 p.m.',
        '7:30 TO 8:30 p.m.'
    ),

    'Shift 2' => array(
        '3:30 TO 4:30 p.m.',
        '4:30 TO 5:30 p.m.',
        '5:30 TO 6:30 p.m.',
        '6:30 TO 7:30 p.m.',
        '7:30 TO 8:30 p.m.',
        '8:30 TO 9:00 p.m.',
        '9:00 TO 10:00 p.m.',
        '10:00 TO 11:00 p.m.',
        '11:00 TO 12:00 a.m.'
    )

);

$details = $details ?? array();
?>

<style>

.hourly-form .form-control {
    height: 38px;
    border-radius: 3px;
}

.hourly-form .form-group {
    margin-bottom: 15px;
}

.hourly-form label {
    font-weight: 600;
    margin-bottom: 7px;
}

.hourly-form .section-heading {
    background: #eaf3f9;
    padding: 13px 16px;
    font-size: 16px;
    font-weight: 600;
    border-bottom: 1px solid #d4e0e8;
}

.hourly-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.hourly-table {
    min-width: 1600px;
    margin-bottom: 0;
}

.hourly-table th {
    background: #eaf3f9;
    text-align: center;
    vertical-align: middle !important;
    white-space: normal;
    font-size: 12px;
    padding: 10px 5px !important;
}

.hourly-table td {
    padding: 5px !important;
    vertical-align: middle !important;
}

.hourly-table .time-cell {
    min-width: 145px;
    font-weight: 600;
    text-align: center;
    white-space: nowrap;
}

.hourly-table input {
    min-width: 90px;
    text-align: center;
}

.hourly-table .break-row td {
    background: #fff3cd;
    text-align: center;
    font-weight: 700;
    color: #8a6d3b;
    padding: 10px !important;
}

.hourly-table .sr-cell {
    width: 45px;
    text-align: center;
}

@media print {

    @page {
        size: A3 landscape;
        margin: 8mm;
    }

    .no-print,
    .main-header,
    .main-sidebar,
    .content-header,
    footer {
        display: none !important;
    }

    .content-wrapper {
        margin-left: 0 !important;
    }

    .hourly-table-wrap {
        overflow: visible;
    }

    .hourly-table {
        min-width: 100%;
        font-size: 9px;
    }

    .hourly-table th,
    .hourly-table td {
        padding: 3px !important;
    }

    .hourly-table input {
        min-width: 35px;
        border: none;
        background: transparent;
        height: 24px;
    }

}

</style>


<div class="content-wrapper hourly-form">

    <section class="content-header no-print">

        <h1>
            <?= $isEdit ? 'Edit' : 'Add New' ?>
            Hourly Production Record
        </h1>

    </section>


    <section class="content">

        <form id="hourlyProductionForm">

            <input type="hidden"
                   name="cnc_id"
                   value="<?= $cncId ?>">

            <input type="hidden"
                   name="id"
                   value="<?= (int)($report['id'] ?? 0) ?>">


            <!-- REPORT INFORMATION -->

            <div class="box box-primary">

                <div class="section-heading">

                    <i class="fa fa-info-circle"></i>
                    Report Information

                </div>


                <div class="box-body">


                    <!-- ROW 1 -->

                    <div class="row">

                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Operator Name <span class="text-danger">*</span></label>

                                <select name="operator_id"
                                        class="form-control"
                                        required>

                                    <option value="">Select Operator</option>

                                    <?php foreach (($operatorList ?? array()) as $operator) { ?>

                                        <option value="<?= $operator['operator_id'] ?>"
                                            <?= ((int)($report['operator_id'] ?? 0) == (int)$operator['operator_id']) ? 'selected' : '' ?>>

                                            <?= html_escape($operator['operator_name']) ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </div>

                        </div>


                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Part Count of Previous Day</label>

                                <input type="number"
                                       name="previous_day_count"
                                       class="form-control"
                                       value="<?= html_escape($report['previous_day_count'] ?? '') ?>">

                            </div>

                        </div>


                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Job No.</label>

                                <input type="text"
                                       name="job_no"
                                       class="form-control"
                                       readonly
                                       value="<?= html_escape($cncData['job_no'] ?? '') ?>">

                            </div>

                        </div>


                       <div class="col-md-3">
                            <div class="form-group">
                                <label>Setup</label>

                                <?php
                                $selectedSetup = trim((string)($report['count_setup'] ?? ''));
                                ?>

                                <select name="count_setup"
                                        id="count_setup"
                                        class="form-control">

                                    <option value="">Select Setup</option>

                                    <?php
                                    if (!empty($countMasterData)) {

                                        for ($i = 1; $i <= 4; $i++) {

                                            $setupKey = 'setup_' . $i;
                                            $setupValue = trim((string)($countMasterData[$setupKey] ?? ''));

                                            if ($setupValue !== '') {
                                    ?>

                                        <option value="<?= html_escape($setupValue) ?>"
                                            <?= ($selectedSetup === $setupValue) ? 'selected="selected"' : '' ?>>

                                            Setup <?= $i ?> (<?= html_escape($setupValue) ?>)

                                        </option>

                                    <?php
                                            }
                                        }
                                    }
                                    ?>

                                </select>
                            </div>
                        </div>

                    </div>


                    <!-- ROW 2 -->

                    <div class="row">


                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Description</label>

                                <input type="text"
                                       name="description"
                                       class="form-control"
                                       value="<?= html_escape($report['description'] ?? ($cncData['part_description'] ?? '')) ?>">

                            </div>

                        </div>


                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Machine No.</label>

                                <select name="machine_id"
                                        id="machine_id"
                                        class="form-control">

                                    <option value="">Select Machine</option>

                                    <?php foreach (($machinmasterList ?? array()) as $machine) { ?>

                                        <option value="<?= $machine['machine_id'] ?>"
                                            <?= ((int)($report['machine_id'] ?? 0) == (int)$machine['machine_id']) ? 'selected' : '' ?>>

                                            <?= html_escape($machine['machine_no']) ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </div>

                        </div>


                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Part No.</label>

                                <input type="text"
                                       name="part_no"
                                       class="form-control"
                                       readonly
                                       value="<?= html_escape($report['part_no'] ?? ($cncData['part_number'] ?? '')) ?>">

                            </div>

                        </div>


                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Material Grade</label>

                                <input type="text"
                                       name="material_grade"
                                       class="form-control"
                                       value="<?= html_escape($report['material_grade'] ?? ($cncData['material_grade'] ?? '')) ?>">

                            </div>

                        </div>

                    </div>


                    <!-- ROW 3 -->

                   
                    <!-- ROW 3 : VENDOR PO INFORMATION -->

                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Vendor Name</label>

                                <input type="text"
                                    name="vendor_name"
                                    id="vendor_name"
                                    class="form-control"
                                    readonly
                                    value="<?= html_escape($report['vendor_name'] ?? ($vendorPoData['vendor_name'] ?? '')) ?>">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Vendor P.O. No.</label>

                                <input type="text"
                                    name="po_no"
                                    id="po_no"
                                    class="form-control"
                                    readonly
                                    value="<?= html_escape($report['po_no'] ?? ($vendorPoData['po_no'] ?? '')) ?>">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Order Qty.</label>

                                <input type="number"
                                    name="order_qty"
                                    id="order_qty"
                                    class="form-control"
                                    readonly
                                    value="<?= html_escape($report['order_qty'] ?? ($vendorPoData['order_qty'] ?? '')) ?>">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Document No.</label>

                                <input type="text"
                                    name="document_no"
                                    class="form-control"
                                    value="<?= html_escape($report['document_no'] ?? 'SQ/HPR/44 Rev.01-16/1/26') ?>">
                            </div>
                        </div>

                    </div>



                    <!-- ROW 4 -->

                    <div class="row">

                        <div class="col-md-3">

                            <div class="form-group">

                                <label>Shift <span class="text-danger">*</span></label>

                                <select name="shift"
                                        id="shift"
                                        class="form-control"
                                        required>

                                    <option value="Shift 1"
                                        <?= $shift == 'Shift 1' ? 'selected' : '' ?>>
                                        Shift 1
                                    </option>

                                    <option value="Shift 2"
                                        <?= $shift == 'Shift 2' ? 'selected' : '' ?>>
                                        Shift 2
                                    </option>

                                </select>

                            </div>

                        </div>


                        <div class="col-md-3">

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


            <!-- HOURLY PRODUCTION DETAILS -->

            <div class="box box-info">

                <div class="section-heading">

                    <i class="fa fa-clock-o"></i>
                    Hourly Production Details

                </div>


                <div class="box-body">

                    <div class="table-responsive hourly-table-wrap">

                        <table class="table table-bordered table-hover hourly-table">

                            <thead>

                                <tr>

                                    <th>Sr. No.</th>

                                    <th>Working Time</th>

                                    <th>Cycle Time in Minutes</th>

                                    <th>Actual Qty.</th>

                                    <th>Production Qty.</th>

                                    <th>Lot No.</th>

                                    <th>Lot Qty.</th>

                                    <th>Lotwise Bal. Qty.</th>

                                    <th>Total Comp. Qty.</th>

                                    <th>Rework Qty.</th>

                                    <th>Rejection Qty.</th>

                                    <th>M/C Down Time</th>

                                </tr>

                            </thead>


                            <tbody id="hourlyTableBody"></tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- OPERATOR SIGN -->

            <div class="box box-primary">

                <div class="box-body">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Operator Sign 1</label>

                                <input type="text"
                                       name="operator_sign_1"
                                       class="form-control"
                                       value="<?= html_escape($report['operator_sign_1'] ?? '') ?>">

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Operator Sign 2</label>

                                <input type="text"
                                       name="operator_sign_2"
                                       class="form-control"
                                       value="<?= html_escape($report['operator_sign_2'] ?? '') ?>">

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="box box-default no-print">

                <div class="box-body">

                    <button type="submit"
                            id="saveHourlyReportBtn"
                            class="btn btn-success">

                        <i class="fa fa-save"></i>

                        <?= $isEdit ? 'Update Report' : 'Save Report' ?>

                    </button>


                    <button type="button"
                            onclick="window.print();"
                            class="btn btn-info">

                        <i class="fa fa-print"></i>
                        Print

                    </button>


                    <a href="<?= ADMIN_PATH ?>hourlyProductionRecord/<?= $cncId ?>"
                       class="btn btn-default">

                        <i class="fa fa-arrow-left"></i>
                        Back

                    </a>

                </div>

            </div>

        </form>

    </section>

</div>


<script>

$(document).ready(function () {

    var timeSlots = <?= json_encode($timeSlots) ?>;

    var existingDetails = <?= json_encode($details) ?>;


    // =====================================
    // ESCAPE HTML
    // =====================================

    function escapeHtml(value) {

        return $('<div>')
            .text(value == null ? '' : value)
            .html();

    }


    // =====================================
    // RENDER SHIFT TABLE
    // =====================================

    function renderHourlyTable(shift) {

        var slots = timeSlots[shift];

        var html = '';

        var sr = 1;

        $.each(slots, function(index, time) {

            // LUNCH BREAK
            if (
                shift === 'Shift 1' &&
                time === '1:00 TO 1:30 p.m.'
            ) {

                html += '<tr class="break-row">';
                html += '<td>' + sr + '</td>';
                html += '<td>' + time + '</td>';
                html += '<td colspan="10">LUNCH TIME</td>';
                html += '</tr>';

                sr++;

                return;

            }


            // DINNER BREAK
            if (
                shift === 'Shift 2' &&
                time === '8:30 TO 9:00 p.m.'
            ) {

                html += '<tr class="break-row">';
                html += '<td>' + sr + '</td>';
                html += '<td>' + time + '</td>';
                html += '<td colspan="10">DINNER</td>';
                html += '</tr>';

                sr++;

                return;

            }


            var d = existingDetails[time] || {};

            html += '<tr>';


            html += '<td class="sr-cell">';
            html += sr;
            html += '<input type="hidden" name="details[' + sr + '][sr_no]" value="' + sr + '">';
            html += '</td>';


            html += '<td class="time-cell">';
            html += escapeHtml(time);
            html += '<input type="hidden" name="details[' + sr + '][working_time]" value="' + escapeHtml(time) + '">';
            html += '</td>';


            var fields = [
                'cycle_time',
                'actual_qty',
                'production_qty',
                'lot_no',
                'lot_qty',
                'lotwise_balance_qty',
                'total_comp_qty',
                'rework_qty',
                'rejection_qty',
                'mc_down_time'
            ];


           $.each(fields, function(i, field) {

                var fieldValue = d[field] || '';

                // ONLY CYCLE TIME GETS SETUP VALUE
                if (field === 'cycle_time') {
                    fieldValue = $('#count_setup').val() || fieldValue;
                }

                var type = (
                    field === 'lot_no' ||
                    field === 'mc_down_time'
                ) ? 'text' : 'number';

                var step = type === 'number' ? 'step="any"' : '';

                html += '<td>';

                html += '<input type="' + type + '" ' + step;

                html += ' name="details[' + sr + '][' + field + ']"';

                html += ' class="form-control ' +
                    (field === 'cycle_time' ? 'cycle-time-input' : '') + '"';

                html += ' value="' + escapeHtml(fieldValue) + '">';

                html += '</td>';

            });

            html += '</tr>';

            sr++;

        });


        $('#hourlyTableBody').html(html);

    }


    // =====================================
    // INITIAL TABLE
    // =====================================

    renderHourlyTable($('#shift').val());


    // =====================================
    // SHIFT CHANGE
    // =====================================

    $('#shift').on('change', function() {

        existingDetails = {};

        renderHourlyTable($(this).val());

    });


    // Save AJAX will be connected after Controller/Model setup.

});

$('#count_setup').on('change', function() {
    $('#hourlyTableBody .cycle-time-input').val($(this).val());
});


$('#hourlyProductionForm').on('submit', function(e) {

    e.preventDefault();

    var btn = $('#saveHourlyReportBtn');

    $.ajax({

        url: "<?= ADMIN_PATH ?>saveHourlyProductionRecord",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",

        beforeSend: function() {

            btn.prop('disabled', true);
            btn.html('<i class="fa fa-spinner fa-spin"></i> Saving...');

        },

        success: function(response) {

            if (response.status) {

                swal({

                    title: "Success!",
                    text: response.message,
                    type: "success",
                    confirmButtonText: "Ok",
                    closeOnConfirm: true

                }, function() {

                    window.location.href = response.redirect;

                });

            } else {

                swal(
                    "Error",
                    response.message,
                    "error"
                );

            }

        },

        error: function(xhr) {

            console.log(xhr.responseText);

            swal(
                "Error",
                "Something went wrong while saving.",
                "error"
            );

        },

        complete: function() {

            btn.prop('disabled', false);

            btn.html('<i class="fa fa-save"></i> Save Report');

        }

    });

});

</script>


