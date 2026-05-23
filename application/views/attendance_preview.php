<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Import Attendance - HR CRUD</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/favicon.png'); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-light">
    <?php $this->load->view('templates/_navbar'); ?>
    <div class="container mb-5">
        <div class="row">
            <div class="col-md-12">

                <!-- Card Container Utama -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3">
                        <h5 class="card-title mb-0 text-primary font-weight-bold">
                            Preview Import Attendance
                        </h5>
                        <div class="d-flex align-items-center mt-2 mt-sm-0">
                            <a href="<?php echo base_url('attendance'); ?>" class="btn btn-secondary btn-sm mr-2">
                                <i class="fas fa-arrow-left mr-1"></i> Cancel
                            </a>
                            <?php if ($valid_rows > 0): ?>
                                <form action="<?php echo base_url('attendance/submit_import'); ?>" method="POST"
                                    class="d-inline" id="formSubmitImport">
                                    <button type="submit" class="btn btn-primary btn-sm"
                                        onclick="return confirm('Are you sure you want to save <?php echo $valid_rows; ?> attendance records to the database?')">
                                        <i class="fas fa-database mr-1"></i> Submit to Database
                                        (<?php echo $valid_rows; ?> data)
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body p-4">

                        <!-- Summary Info -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card border-0 bg-primary text-white shadow-sm">
                                    <div class="card-body py-3 text-center">
                                        <h3 class="mb-0 font-weight-bold"><?php echo $total_rows; ?></h3>
                                        <small>Total Rows</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 bg-success text-white shadow-sm">
                                    <div class="card-body py-3 text-center">
                                        <h3 class="mb-0 font-weight-bold"><?php echo $valid_rows; ?></h3>
                                        <small>Valid Rows</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-0 bg-danger text-white shadow-sm">
                                    <div class="card-body py-3 text-center">
                                        <h3 class="mb-0 font-weight-bold"><?php echo ($total_rows - $valid_rows); ?>
                                        </h3>
                                        <small>Invalid Rows</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Error Messages -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
                                <h6 class="alert-heading font-weight-bold mb-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i> Import Warning:
                                </h6>
                                <ul class="mb-0 pl-3" style="font-size: 0.875rem;">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?php echo $err; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <hr class="my-2">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Invalid rows will be skipped when submitting to the database.
                                </small>
                            </div>
                        <?php endif; ?>

                        <!-- Preview Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 5%">Row</th>
                                        <th style="width: 5%">Status</th>
                                        <th style="width: 15%">NIK (employee_id)</th>
                                        <th style="width: 25%">Employee Name</th>
                                        <th style="width: 25%">Time In</th>
                                        <th style="width: 25%">Time Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($preview_data as $row): ?>
                                        <tr class="<?php echo $row['is_valid'] ? '' : 'table-danger'; ?>">
                                            <td class="align-middle">
                                                <?php echo $row['row_num']; ?>
                                            </td>
                                            <td class="align-middle text-center">
                                                <?php if ($row['is_valid']): ?>
                                                    <span class="badge badge-success p-1">
                                                        <i class="fas fa-check"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger p-1">
                                                        <i class="fas fa-times"></i>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle font-weight-bold text-secondary">
                                                <?php echo $row['nik']; ?>
                                            </td>
                                            <td class="align-middle font-weight-bold text-dark">
                                                <?php if ($row['is_valid']): ?>
                                                    <?php echo $row['employee_name']; ?>
                                                <?php else: ?>
                                                    <span class="text-danger">
                                                        <i class="fas fa-exclamation-circle mr-1"></i>Not Found
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle">
                                                <?php if (!empty($row['time_in'])): ?>
                                                    <span class="badge badge-pill badge-success px-2 py-1">
                                                        <i class="fas fa-sign-in-alt mr-1"></i>
                                                        <?php echo $row['time_in']; ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle">
                                                <?php if (!empty($row['time_out'])): ?>
                                                    <span class="badge badge-pill badge-warning px-2 py-1 text-dark">
                                                        <i class="fas fa-sign-out-alt mr-1"></i>
                                                        <?php echo $row['time_out']; ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>