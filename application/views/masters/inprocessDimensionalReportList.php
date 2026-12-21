
<?php
$cncId = (int)($cncData['cnc_id'] ?? 0);
?>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <h1>
            <i class="fa fa-file-text-o"></i>
            Inprocess Dimensional Report
        </h1>
    </section>

    <section class="content">

        <!-- CNC JOB DETAILS -->
        <div class="box box-primary">

            <div class="box-header with-border">
                <h3 class="box-title">
                    <i class="fa fa-cogs"></i>
                    CNC Job Details
                </h3>
            </div>

            <div class="box-body">

                <div class="row">

                    <div class="col-md-3 col-sm-6">
                        <b>Job No:</b><br>
                        <?= html_escape($cncData['job_no'] ?? '') ?>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <b>Part No:</b><br>
                        <?= html_escape($cncData['part_number'] ?? '') ?>
                    </div>
<!-- 
                    <div class="col-md-3 col-sm-6">
                        <b>Material Grade:</b><br>
                        <?= html_escape($cncData['material_grade'] ?? '') ?>
                    </div> -->

                    <div class="col-md-3 col-sm-6">
                        <b>Job Date:</b><br>
                        <?= !empty($cncData['job_date'])
                            ? date('d-m-Y', strtotime($cncData['job_date']))
                            : '' ?>
                    </div>

                </div>

            </div>
        </div>


        <!-- REPORT LIST -->
        <div class="box box-info">

            <div class="box-header with-border">

                <h3 class="box-title">
                    <i class="fa fa-list"></i>
                    Report List
                </h3>

                <div class="box-tools pull-right">

                    <a href="<?= ADMIN_PATH ?>addnewInprocessDimensionalReport/<?= $cncId ?>"
                       class="btn btn-primary btn-sm">

                        <i class="fa fa-plus"></i>
                        Add New Report

                    </a>

                </div>

            </div>


            <div class="box-body">

                <!-- SEARCH -->
                <div class="row" style="margin-bottom:15px;">

                    <div class="col-md-4">

                        <input type="text"
                               id="searchReport"
                               class="form-control"
                               placeholder="Search Report...">

                    </div>

                    <div class="col-md-8 text-right">

                        <span id="reportCount" class="text-muted"></span>

                    </div>

                </div>


                <!-- TABLE -->
                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover">

                        <thead>

                            <tr style="background-color:#3c8dbc !important;color:#fff">
                                <th width="60">Sr.No.</th>
                                <th>Report Date</th>
                                <th>Job No.</th>
                                <th>Part No.</th>
                                <th>Operator</th>
                                <th>Document No.</th>
                                <th width="150">Action</th>
                            </tr>

                        </thead>

                        <tbody id="reportList">

                            <tr>
                                <td colspan="7" class="text-center">
                                    <i class="fa fa-spinner fa-spin"></i>
                                    Loading reports...
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>


<script>

$(document).ready(function () {

    var cnc_id = <?= $cncId ?>;

    var searchTimer;

    var request = null;


    // =========================================
    // HTML ESCAPE
    // =========================================

    function escapeHtml(value) {

        return $('<div>')
            .text(value == null ? '' : value)
            .html();

    }


    // =========================================
    // LOAD REPORT LIST
    // =========================================

    function loadReportList(search) {

        search = search || '';

        if (request !== null) {
            request.abort();
        }

        request = $.ajax({

            url: "<?= ADMIN_PATH ?>fetchInprocessDimensionalReport",

            type: "POST",

            dataType: "json",

            data: {
                cnc_id: cnc_id,
                search: search
            },

            beforeSend: function () {

                $('#reportList').html(
                    '<tr><td colspan="7" class="text-center">' +
                    '<i class="fa fa-spinner fa-spin"></i> Loading reports...' +
                    '</td></tr>'
                );

            },

            success: function (response) {

                var html = '';

                if (
                    response.status &&
                    Array.isArray(response.data) &&
                    response.data.length > 0
                ) {

                    $.each(response.data, function (index, row) {

                        var reportId = parseInt(row.id, 10);

                        var rowCncId = parseInt(row.cnc_id, 10);

                        html += '<tr id="reportRow' + reportId + '">';

                        html += '<td>' + (index + 1) + '</td>';

                        html += '<td>' +
                            escapeHtml(row.report_date) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.job_no) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.part_no) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.operator_name) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.document_no) +
                            '</td>';


                        // ACTION BUTTONS
                        html += '<td>';

                        html += '<a href="<?= ADMIN_PATH ?>editInprocessDimensionalReport/' +
                            reportId + '/' + rowCncId +
                            '" class="btn btn-info btn-xs" title="Edit Report">';

                        html += '<i class="fa fa-pencil"></i>';

                        html += '</a> ';


                        html += '<button type="button" ' +
                            'class="btn btn-danger btn-xs deleteReport" ' +
                            'data-id="' + reportId + '" ' +
                            'data-cnc="' + rowCncId + '" ' +
                            'title="Permanent Delete">';

                        html += '<i class="fa fa-trash"></i>';

                        html += '</button>';

                        html += '</td>';

                        html += '</tr>';

                    });

                    $('#reportCount').text(
                        'Total Reports: ' + response.data.length
                    );

                } else {

                    html =
                        '<tr>' +
                        '<td colspan="7" class="text-center">' +
                        'No Reports Found' +
                        '</td>' +
                        '</tr>';

                    $('#reportCount').text('Total Reports: 0');

                }

                $('#reportList').html(html);

            },

            error: function (xhr, status, error) {

                if (status === 'abort') {
                    return;
                }

                console.log('AJAX Status:', status);

                console.log('AJAX Error:', error);

                console.log('Server Response:', xhr.responseText);

                $('#reportCount').text('');

                $('#reportList').html(
                    '<tr>' +
                    '<td colspan="7" class="text-center text-danger">' +
                    'Unable to load reports. Please check Console.' +
                    '</td>' +
                    '</tr>'
                );

            },

            complete: function () {
                request = null;
            }

        });

    }


    // =========================================
    // INITIAL LOAD
    // =========================================

    loadReportList();


    // =========================================
    // AJAX SEARCH
    // =========================================

    $('#searchReport').on('keyup', function () {

        clearTimeout(searchTimer);

        var search = $(this).val();

        searchTimer = setTimeout(function () {

            loadReportList(search);

        }, 300);

    });


    // =========================================
    // PERMANENT DELETE
    // =========================================

    $(document).on('click', '.deleteReport', function () {

        var id = $(this).data('id');

        var cnc = $(this).data('cnc');

        var button = $(this);


        Swal.fire({

            title: 'Are you sure?',

            text: 'This report and all its measurement details will be permanently deleted!',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d33',

            cancelButtonColor: '#3085d6',

            confirmButtonText: 'Yes, Delete',

            cancelButtonText: 'Cancel'

        }).then(function (result) {

            if (result.isConfirmed) {

                $.ajax({

                    url: "<?= ADMIN_PATH ?>deleteInprocessDimensionalReport",

                    type: "POST",

                    dataType: "json",

                    data: {
                        id: id,
                        cnc_id: cnc
                    },

                    beforeSend: function () {

                        button.prop('disabled', true);

                        button.html(
                            '<i class="fa fa-spinner fa-spin"></i>'
                        );

                    },

                    success: function (response) {

                        if (response.status) {

                            Swal.fire({

                                title: 'Deleted!',

                                text: response.message || 'Report deleted successfully.',

                                icon: 'success',

                                timer: 1200,

                                showConfirmButton: false

                            });

                            // Refresh listing
                            loadReportList($('#searchReport').val());

                        } else {

                            button.prop('disabled', false);

                            button.html('<i class="fa fa-trash"></i>');

                            Swal.fire(
                                'Error!',
                                response.message || 'Unable to delete report.',
                                'error'
                            );

                        }

                    },

                    error: function (xhr, status, error) {

                        console.log('Delete Error:', error);

                        console.log('Response:', xhr.responseText);

                        button.prop('disabled', false);

                        button.html('<i class="fa fa-trash"></i>');

                        Swal.fire(
                            'Error!',
                            'Server error while deleting report.',
                            'error'
                        );

                    }

                });

            }

        });

    });

});




// =============================================
// DELETE INPROCESS DIMENSIONAL REPORT
// OLD SWEETALERT VERSION
// =============================================

$(document).off('click', '.deleteReport');

$(document).on('click', '.deleteReport', function(e) {

    e.preventDefault();

    var elemF = $(this);

    var reportId = elemF.attr('data-id');

    var cncId = elemF.attr('data-cnc');


    // CONFIRMATION POPUP
    swal({

        title: "Are you sure?",

        text: "This report and all measurement details will be permanently deleted!",

        type: "warning",

        showCancelButton: true,

        closeOnClickOutside: false,

        confirmButtonClass: "btn-sm btn-danger",

        confirmButtonText: "Yes, delete it!",

        cancelButtonText: "No, cancel plz!",

        closeOnConfirm: false,

        closeOnCancel: true

    }, function(isConfirm) {

        // =====================================
        // YES - PERMANENT DELETE
        // =====================================

        if (isConfirm) {

            $.ajax({

                url: "<?= ADMIN_PATH ?>deleteInprocessDimensionalReport",

                type: "POST",

                data: {

                    id: reportId,

                    cnc_id: cncId

                },

                dataType: "json",

                success: function(response) {

                    if (
                        response.status == true ||
                        response.status == 'success'
                    ) {

                        // SUCCESS POPUP
                        swal({

                            title: "Deleted!",

                            text: "Report Deleted Permanently!",

                            type: "success",

                            confirmButtonText: "Ok",

                            closeOnConfirm: true

                        }, function(isConfirm) {

                            // OK CLICK
                            if (isConfirm) {

                                swal.close();

                                // RELOAD LIST
                                loadReportList(
                                    $('#searchReport').val()
                                );

                            }

                        });

                    } else {

                        swal({

                            title: "Error!",

                            text: response.message ||
                                "Report could not be deleted!",

                            type: "error",

                            confirmButtonText: "Ok"

                        });

                    }

                },

                error: function(xhr) {

                    console.log("Delete Error:", xhr.responseText);

                    swal({

                        title: "Error!",

                        text: "Something went wrong while deleting report!",

                        type: "error",

                        confirmButtonText: "Ok"

                    });

                }

            });

        }

        // =====================================
        // NO - CANCEL DELETE
        // =====================================

        else {

            swal.close();

        }

    });

});


</script>
