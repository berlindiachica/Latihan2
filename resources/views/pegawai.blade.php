<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel App</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .navbar {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .hero-section {
            background-color: #3187e9;
            color: white;
            padding: 50px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3rem;
        }

        .card {
            margin-top: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .footer {
            margin-top: 50px;
            padding: 20px 0;
            background-color: #f8f9fa;
            text-align: center;
        }

        .footer p {
            margin: 0;
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">Data Mahasiswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Data</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>{{ $name }}</h1>
            <p>{{ $my_age }} years old</p>
            <p><strong>Future Goal:</strong> {{ $future_goal }}</p>
        </div>
    </section>

    <!-- Content Section -->
    <section id="content" class="container">
        <div class="row">
            <!-- Kiri -->
            <div class="col-md-6">
                {{-- Card Biodata --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Biodata</h5>
                        <p><strong>Nama:</strong> {{ $name }}</p>
                        <p><strong>Umur:</strong> {{ $my_age }} tahun</p>
                        <p><strong>Tanggal Harus Wisuda:</strong> {{ $tgl_harus_wisuda }}</p>
                        <p><strong>Sisa Waktu Kuliah:</strong> {{ $time_to_study_left }}</p>
                        <p><strong>Semester Saat Ini:</strong> {{ $current_semester }}</p>
                        <div class="alert alert-info">{{ $message }}</div>
                    </div>
                </div>

                {{-- Card Hobi --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Hobi</h5>
                        <ul class="list-group">
                            @foreach ($hobbies as $hobi)
                                <li class="list-group-item">{{ $hobi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Kanan -->
            <div class="col-md-6">
                {{-- Alerts --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="h5 mb-3">Alerts</h3>
                        <div class="alert alert-primary mb-2">Informational alert</div>
                        <div class="alert alert-success mb-2">Success alert</div>
                        <div class="alert alert-warning mb-2">Warning alert</div>
                        <div class="alert alert-danger mb-0">Danger alert</div>
                    </div>
                </div>

                {{-- Table Mahasiswa Dummy --}}
                <div class="card">
                    <div class="card-body">
                        <h3 class="h5 mb-3">Data Mahasiswa</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Semester</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>{{ $name }}</td>
                                        <td>{{ $current_semester }}</td>
                                        <td><span class="badge text-bg-success">Active</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small mb-0">Contoh tabel mahasiswa dengan data dynamic di baris pertama.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} My Laravel App. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>