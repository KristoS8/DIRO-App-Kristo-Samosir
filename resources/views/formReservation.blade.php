<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Diro-APP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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

    <main class="container py-5">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-2">Form Reservation</h4>
                        <p class="text-muted mb-4">
                            Silahkan isi form reservasi untuk memesan kelas pilates
                        </p>

                        <form method="POST" action="/confirmReservation">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" class="form-control" required id="name" name="name"
                                    autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jenis Kelamin</label>
                                <select class="form-select" required id="gender" name="gender">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Wanita">Wanita</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. Telp</label>
                                <input type="number" class="form-control" required placeholder="08" id="phone"
                                    name="phone" autocomplete="off">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Tanggal</label>
                                <input type="date" class="form-control" required id="reservationDate"
                                    name="reservationDate">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Waktu Yang Tersedia</label>
                                <select class="form-select" required id="timeSlot" name="timeSlot">
                                    <option selected disabled>pilih waktu</option>
                                    @foreach ($timeslots as $timeslot)
                                        <option value="{{ $timeslot->id }}">
                                            {{ $timeslot->start_time }} - {{ $timeslot->end_time }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Pilih Court Yang Tersedia</label>
                                <select class="form-select" required id="court" name="court">
                                    <option selected disabled>pilih court</option>
                                    @foreach ($courts as $court)
                                        <option value="{{ $court->id }}">
                                            {{ $court->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success py-2">
                                    Buat Reservasi
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <footer class="bg-success text-dark bg-opacity-10 text-center text-lg-start">

        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2026 Copyright:
            <a class="text-body" href="https://www.linkedin.com/in/kristo-samosir/">Kristo Samosir</a>
        </div>

    </footer>

</body>

</html>
