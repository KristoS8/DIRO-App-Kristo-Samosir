<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Diro-APP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .hero {
            padding: 80px 0;
        }

        .hero-title span {
            color: #20c997;
            font-weight: 700;
        }

        .hero-img {
            max-width: 100%;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid mx-5 my-2">
            <a class="navbar-brand fw-bold" href="#">Simple Pilates Reservation</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-medium">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/reservation">Make Reservation</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
        </div>
    @endif

    <main>

        <section class="hero bg-success text-dark bg-opacity-10">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                        <h1 class="hero-title fw-bold">
                            Reservasi Kelas Pilates dengan Mudah & Cepat untuk <span>Rawat Tubuhmu!</span>
                        </h1>
                        <p class="text-muted mt-3">
                            Pesan kelas pilates favoritmu kapan saja. Jadwal fleksibel, instruktur berpengalaman, dan
                            proses reservasi tanpa ribet.
                        </p>
                        <a href="/reservation" class="btn btn-success mt-3 px-4 py-2">
                            Buat Reservasi →
                        </a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('assets/heroImg.png') }}" alt="Hero Illustration" class="hero-img">
                    </div>

                </div>
            </div>
        </section>

        <section class="container text-center my-5">
            <div class="fw-bold fs-2 mb-4">Daftar Reservasi</div>
            <div class="row row-cols-4 gap-5 fw-semibold">
                @foreach ($reservation as $data)
                    <div class="card" style="width: 18rem;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $data->name }}</h5>
                            <p class="card-text">{{ $data->gender }}</p>
                            <p class="card-text">{{ $data->phone }}</p>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                {{ \Carbon\Carbon::parse($data->reservation_date)->translatedFormat('d F Y') }}
                            </li>
                            <li class="list-group-item">{{ $data->timeslot->start_time }} WIB -
                                {{ $data->timeslot->end_time }} WIB</li>
                            <li class="list-group-item">{{ $data->court->name }}</li>
                        </ul>
                    </div>
                @endforeach
            </div>

        </section>

    </main>

    <footer class="bg-success text-dark bg-opacity-10 text-center text-lg-start">

        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2026 Copyright:
            <a class="text-body" href="https://www.linkedin.com/in/kristo-samosir/">Kristo Samosir</a>
        </div>

    </footer>
</body>

</html>
