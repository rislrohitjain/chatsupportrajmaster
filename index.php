<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raj Masters | Govt. of Rajasthan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-blue: #003366;
            --accent-orange: #ff8c00;
            --bg-light: #f4f7f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #2d3436;
        }

        /* Hero Header */
        .hero-bg {
            background: linear-gradient(rgba(0, 51, 102, 0.9), rgba(0, 51, 102, 0.9)), 
                        url('https://images.unsplash.com/photo-1590050752117-23a9d7fc2140?auto=format&fit=crop&q=80&w=2000');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            border-bottom: 5px solid var(--accent-orange);
        }

        /* Search Bar Enhancement */
        .search-container {
            background: white;
            padding: 8px;
            border-radius: 50px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            max-width: 800px;
            margin: -40px auto 0;
            position: relative;
            z-index: 10;
        }

        .search-input {
            border: none;
            padding-left: 25px;
            font-size: 1.1rem;
        }

        .search-input:focus { box-shadow: none; }

        /* Master Category Cards */
        .category-card {
            background: white;
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.08);
            color: var(--primary-blue);
        }

        .icon-wrapper {
            width: 70px;
            height: 70px;
            background: #eef2f7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: var(--primary-blue);
            transition: 0.3s;
        }

        .category-card:hover .icon-wrapper {
            background: var(--primary-blue);
            color: white;
        }

        .navbar-brand img { height: 60px; }
        
        .footer-simple {
            background: #fff;
            padding: 20px 0;
            margin-top: 80px;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div class="border-start ps-3">
                    <h5 class="mb-0 fw-bold" style="letter-spacing: 1px; color: var(--primary-blue);">RAJ MASTERS</h5>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Central Master Data Portal</small>
                </div>
            </a>
            <div class="ms-auto d-none d-lg-block">
                <span class="badge bg-light text-dark border p-2 px-3 rounded-pill me-2">Jan Aadhaar Integrated</span>
                <button class="btn btn-primary rounded-pill px-4">Officer Login</button>
            </div>
        </div>
    </nav>

    <section class="hero-bg text-center text-white">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Rajasthan Master Data Hub</h1>
            <p class="lead opacity-75 mb-0">The single source of truth for administrative and geographical masters across Rajasthan.</p>
        </div>
    </section>

    <!-- <div class="container">
        <div class="search-container d-flex align-items-center">
            <i class="bi bi-search ms-4 text-muted fs-5"></i>
            <input type="text" class="form-control search-input" placeholder="Search for Districts, Tehsils, Census Codes, or Banks...">
            <button class="btn btn-warning rounded-pill px-5 py-2 fw-bold text-white shadow-sm">Search</button>
        </div>
    </div> -->

    <section class="container mt-5 pt-4">
        <div class="row g-4">
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-map"></i></div>
                    <h6 class="fw-bold mb-1">Geographical</h6>
                    <small class="text-muted">Districts, Blocks, Villages</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-bank"></i></div>
                    <h6 class="fw-bold mb-1">Financial</h6>
                    <small class="text-muted">Banks, Branches, IFSC</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-diagram-3"></i></div>
                    <h6 class="fw-bold mb-1">Administrative</h6>
                    <small class="text-muted">Police, Revenue, Election</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-people"></i></div>
                    <h6 class="fw-bold mb-1">Demographic</h6>
                    <small class="text-muted">Caste, Religion, Language</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-book"></i></div>
                    <h6 class="fw-bold mb-1">Educational</h6>
                    <small class="text-muted">Schools, Universities, Degrees</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-building-gear"></i></div>
                    <h6 class="fw-bold mb-1">Infrastructure</h6>
                    <small class="text-muted">Assets, Projects, Units</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-hospital"></i></div>
                    <h6 class="fw-bold mb-1">Healthcare</h6>
                    <small class="text-muted">Hospitals, PHCs, CHCs</small>
                </a>
            </div>
            <div class="col-md-4 col-lg-3">
                <a href="#" class="category-card">
                    <div class="icon-wrapper"><i class="bi bi-grid-3x3-gap"></i></div>
                    <h6 class="fw-bold mb-1">Miscellaneous</h6>
                    <small class="text-muted">Departments, Designations</small>
                </a>
            </div>
        </div>
    </section>

    <footer class="footer-simple">
        <div class="container text-center">
            <div class="mb-3">
                <img src="https://rajasthan.gov.in/assets/images/digital-india.png" height="40" class="mx-2 opacity-75">
                <img src="https://rajasthan.gov.in/assets/images/nic-logo.png" height="40" class="mx-2 opacity-75">
            </div>
            <p class="small text-muted mb-0">Designed & Maintained by <strong>National Informatics Centre (NIC)</strong></p>
            <p class="small text-muted">© 2024 Government of Rajasthan | Department of IT&C</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php require("chat_service.php"); ?>