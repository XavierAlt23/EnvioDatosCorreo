<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Multiplicar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #cfe2ff 100%);
            min-height: 100vh;
        }
        .card {
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px rgba(13,110,253,0.10);
            animation: fadeIn 0.8s;
        }
        .icon-math {
            font-size: 3rem;
            color: #0d6efd;
            filter: drop-shadow(0 2px 6px #0d6efd33);
            animation: bounce 1.2s infinite alternate;
        }
        .table-mult {
            font-size: 1.15rem;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @keyframes bounce {
            from { transform: translateY(0);}
            to { transform: translateY(-8px);}
        }
        .list-group-item {
            background: rgba(255,255,255,0.95);
            border: none;
            border-radius: 0.5rem !important;
            margin-bottom: 0.4rem;
            transition: box-shadow 0.2s;
        }
        .list-group-item:hover {
            box-shadow: 0 2px 12px #0d6efd22;
            background: #e7f1ff;
        }
        .btn-outline-primary.btn-sm {
            border-radius: 2rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card p-4" style="width: 100%; max-width: 420px;">
            <div class="text-center mb-3">
                <span class="icon-math">✖️</span>
                <h3 class="mt-2 mb-0 fw-bold text-primary">Tabla de Multiplicar</h3>
               
            </div>
            <div class="table-mult">
                <?php
                if (isset($_POST['numero'])) {
                    $numero = intval($_POST['numero']);
                    echo "<h5 class='text-center mb-3'>Del <span class='text-danger fw-bold'>$numero</span></h5>";
                    echo "<ul class='list-group'>";
                    for ($i = 1; $i <= 12; $i++) {
                        $resultado = $numero * $i;
                        echo "<li class='list-group-item d-flex justify-content-between align-items-center shadow-sm'>";
                        echo "<span class='fw-semibold'>$numero × $i</span>";
                        echo "<span class='badge bg-gradient bg-primary text-light rounded-pill fs-6'>$resultado</span>";
                        echo "</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<div class='alert alert-warning text-center'>No se recibió ningún número.</div>";
                }
                ?>
            </div>
            <div class="mt-4 text-center">
                <a href="../index1.php" class="btn btn-outline-primary btn-sm shadow-sm">Volver</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
