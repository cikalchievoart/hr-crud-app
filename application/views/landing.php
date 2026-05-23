<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR CRUD - Human Resource Management System</title>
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

    <div class="container mt-5">
        <!-- Welcome Header -->
        <div class="text-center mb-5">
            <h1 class="font-weight-bold text-dark">Welcome to <span class="text-primary">HR CRUD</span></h1>
            <p class="text-muted">Human Resource Management System</p>
        </div>

        <!-- Cards -->
        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-user-tie fa-2x text-primary"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark">Employee</h5>
                    <p class="text-muted small mb-0">Manage employee</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-building fa-2x" style="color: #6c5ce7;"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark">Department</h5>
                    <p class="text-muted small mb-0">Manage department</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-calendar-check fa-2x text-success"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark">Attendance</h5>
                    <p class="text-muted small mb-0">Manage attendance</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>