<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department List - HR CRUD</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/img/logo_warna.png'); ?>">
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

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-check-circle mr-1"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm border-0">
                    <div class="card-header  bg-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="card-title mb-0 text-primary font-weight-bold">
                            Department Management
                        </h5>
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                            data-target="#addDepartmentModal">
                            <i class="fas fa-plus mr-1"></i> Add Department
                        </button>
                    </div>
                    <div class="card-body p-0">

                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="pl-4" style="width: 10%">No</th>
                                        <th style="width: 60%">Department Name</th>
                                        <th class="text-center" style="width: 30%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($departments)): ?>
                                        <?php $no = 1;
                                        foreach ($departments as $dept): ?>
                                            <tr>
                                                <td class="pl-4 align-middle">
                                                    <?php echo $no++; ?>
                                                </td>
                                                <td class="align-middle font-weight-bold">
                                                    <?php echo $dept['dept_name']; ?>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-outline-info mr-1 btn-edit-dept"
                                                        data-id="<?php echo $dept['id']; ?>"
                                                        data-name="<?php echo $dept['dept_name']; ?>" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <a href="<?php echo base_url('department/delete/' . $dept['id']); ?>"
                                                        class="btn btn-sm btn-outline-danger" title="Delete"
                                                        onclick="return confirm('Are you sure to delete this department \'<?php echo $dept['dept_name']; ?>\'?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-5 text-muted">
                                                No Data.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="addDepartmentModal" tabindex="-1" role="dialog"
        aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addDepartmentModalLabel">
                        <i class="fas fa-plus-circle mr-1"></i> Add New Department
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php echo base_url('department/store'); ?>" method="POST">
                    <div class="modal-body p-4">
                        <div class="form-group mb-0">
                            <label for="dept_name" class="font-weight-bold">Department Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="dept_name" id="dept_name" class="form-control"
                                placeholder="e.g., Human Resource, IT Department" maxlength="50" required>
                            <small class="form-text text-muted">Maximum 50 characters allowed.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary px-4">Save Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editDepartmentModal" tabindex="-1" role="dialog"
        aria-labelledby="editDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editDepartmentModalLabel">
                        <i class="fas fa-edit mr-1"></i> Edit Department
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formEditDepartment" action="" method="POST">
                    <div class="modal-body p-4">
                        <div class="form-group mb-0">
                            <label for="edit_dept_name" class="font-weight-bold">Department Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="dept_name" id="edit_dept_name" class="form-control"
                                placeholder="e.g., Human Resource, IT Department" maxlength="50" required>
                            <small class="form-text text-muted">Maximum 50 characters allowed.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-info text-white px-4">Update Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.btn-edit-dept').on('click', function () {
                var id = $(this).data('id');
                var name = $(this).data('name');

                $('#edit_dept_name').val(name);
                $('#formEditDepartment').attr('action', '<?php echo base_url("department/update/"); ?>' + id);
                $('#editDepartmentModal').modal('show');
            });
        });
    </script>
</body>

</html>