
<?php
$cncId = (int)($cncData['cnc_id'] ?? 0);
?>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <h1>
            <i class="fa fa-clock-o"></i>
            Hourly Production Record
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

                    <div class="col-md-3 col-sm-6">
                        <b>Material Grade:</b><br>
                        <?= html_escape($cncData['material_grade'] ?? '') ?>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <b>Job Date:</b><br>
                        <?= !empty($cncData['job_date'])
                            ? date('d-m-Y', strtotime($cncData['job_date']))
                            : '' ?>
                    </div>

                </div>

            </div>
        </div>


        <!-- HOURLY PRODUCTION LIST -->
        <div class="box box-info">

            <div class="box-header with-border">

                <h3 class="box-title">
                    <i class="fa fa-list"></i>
                    Production Record List
                </h3>

                <div class="box-tools pull-right">

                   <a href="<?= ADMIN_PATH ?>addHourlyProductionRecord/<?= $cncId ?>"
                    class="btn btn-primary btn-sm">

                        <i class="fa fa-plus"></i> Add New Report

                    </a>

                </div>

            </div>


            <div class="box-body">

                <!-- SEARCH -->
                <div class="row" style="margin-bottom:15px;">

                    <div class="col-md-4">

                        <input type="text"
                               id="searchHourlyReport"
                               class="form-control"
                               placeholder="Search Production Record...">

                    </div>

                    <div class="col-md-8 text-right">

                        <span id="hourlyReportCount" class="text-muted"></span>

                    </div>

                </div>


                <!-- TABLE -->
                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover">

                        <thead>

                            <tr>
                                <th width="60">Sr. No.</th>
                                <th>Report Date</th>
                                <th>Job No.</th>
                                <th>Part No.</th>
                                <th>Operator</th>
                                <th>Operation</th>
                                <th>Machine No.</th>
                                <th>Shift</th>
                                <th>Document No.</th>
                                <th width="130">Action</th>
                            </tr>

                        </thead>

                        <tbody id="hourlyReportList">

                            <tr>
                                <td colspan="10" class="text-center">
                                    <i class="fa fa-spinner fa-spin"></i>
                                    Loading records...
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


    // =====================================
    // HTML ESCAPE
    // =====================================

    function escapeHtml(value) {

        return $('<div>')
            .text(value == null ? '' : value)
            .html();

    }


    // =====================================
    // LOAD HOURLY PRODUCTION LIST
    // =====================================

    function loadHourlyReportList(search) {

        search = search || '';

        if (request !== null) {
            request.abort();
        }

        request = $.ajax({

            url: "<?= ADMIN_PATH ?>fetchHourlyProductionRecord",

            type: "POST",

            dataType: "json",

            data: {
                cnc_id: cnc_id,
                search: search
            },

            beforeSend: function () {

                $('#hourlyReportList').html(
                    '<tr><td colspan="10" class="text-center">' +
                    '<i class="fa fa-spinner fa-spin"></i> Loading records...' +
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

                        html += '<tr id="hourlyReportRow' + reportId + '">';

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
                            escapeHtml(row.setup_name) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.machine_no) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.shift) +
                            '</td>';

                        html += '<td>' +
                            escapeHtml(row.document_no) +
                            '</td>';


                        // ACTION BUTTONS
                        html += '<td>';

                        html += '<a href="<?= ADMIN_PATH ?>editHourlyProductionRecord/' +
                            reportId + '/' + rowCncId +
                            '" class="btn btn-info btn-xs" title="Edit Record">';

                        html += '<i class="fa fa-pencil"></i>';

                        html += '</a> ';


                        html += '<button type="button" ' +
                            'class="btn btn-danger btn-xs deleteHourlyReport" ' +
                            'data-id="' + reportId + '" ' +
                            'data-cnc="' + rowCncId + '" ' +
                            'title="Permanent Delete">';

                        html += '<i class="fa fa-trash"></i>';

                        html += '</button>';

                        html += '</td>';

                        html += '</tr>';

                    });

                    $('#hourlyReportCount').text(
                        'Total Records: ' + response.data.length
                    );

                } else {

                    html =
                        '<tr>' +
                        '<td colspan="10" class="text-center">' +
                        'No Production Records Found' +
                        '</td>' +
                        '</tr>';

                    $('#hourlyReportCount').text('Total Records: 0');

                }

                $('#hourlyReportList').html(html);

            },

            error: function (xhr, status, error) {

                if (status === 'abort') {
                    return;
                }

                console.log('AJAX Status:', status);

                console.log('AJAX Error:', error);

                console.log('Server Response:', xhr.responseText);

                $('#hourlyReportCount').text('');

                $('#hourlyReportList').html(
                    '<tr>' +
                    '<td colspan="10" class="text-center text-danger">' +
                    'Unable to load production records.' +
                    '</td>' +
                    '</tr>'
                );

            },

            complete: function () {
                request = null;
            }

        });

    }


    // =====================================
    // INITIAL LOAD
    // =====================================

    loadHourlyReportList();


    // =====================================
    // AJAX SEARCH
    // =====================================

    $('#searchHourlyReport').on('keyup', function () {

        clearTimeout(searchTimer);

        var search = $(this).val();

        searchTimer = setTimeout(function () {

            loadHourlyReportList(search);

        }, 300);

    });


    // =====================================
    // PERMANENT DELETE
    // OLD SWEETALERT VERSION
    // =====================================

    $(document).off('click', '.deleteHourlyReport');

    $(document).on('click', '.deleteHourlyReport', function(e) {

        e.preventDefault();

        var elemF = $(this);

        swal({

            title: "Are you sure?",

            text: "This Hourly Production Record and all details will be permanently deleted!",

            type: "warning",

            showCancelButton: true,

            closeOnClickOutside: false,

            confirmButtonClass: "btn-sm btn-danger",

            confirmButtonText: "Yes, delete it!",

            cancelButtonText: "No, cancel plz!",

            closeOnConfirm: false,

            closeOnCancel: true

        }, function(isConfirm) {

            if (isConfirm) {

                $.ajax({

                    url: "<?= ADMIN_PATH ?>deleteHourlyProductionRecord",

                    type: "POST",

                    data: {
                        id: elemF.attr('data-id'),
                        cnc_id: elemF.attr('data-cnc')
                    },

                    dataType: "json",

                    success: function(response) {

                        if (
                            response.status == true ||
                            response.status == 'success'
                        ) {

                            swal({

                                title: "Deleted!",

                                text: "Hourly Production Record Deleted Permanently!",

                                type: "success",

                                confirmButtonText: "Ok",

                                closeOnConfirm: true

                            }, function() {

                                swal.close();

                                loadHourlyReportList(
                                    $('#searchHourlyReport').val()
                                );

                            });

                        } else {

                            swal(
                                "Error",
                                response.message || "Record could not be deleted!",
                                "error"
                            );

                        }

                    },

                    error: function(xhr) {

                        console.log(xhr.responseText);

                        swal(
                            "Error",
                            "Something went wrong!",
                            "error"
                        );

                    }

                });

            } else {

                swal.close();

            }

        });

    });

});

</script>
