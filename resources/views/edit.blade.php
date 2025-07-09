<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
        crossorigin="anonymous">

    <!-- Custom CSS -->
    <style>
        input[type="file"]::file-selector-button {
            background-color: rgb(85, 89, 93);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body class="bg-dark text-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #343a40;">
        <div class="container-fluid">
            <a class="navbar-brand text-primary ms-5" href="/">Movie App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse ms-3" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item me-3">
                        <a class="nav-link active" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="/add">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-square me-1" viewBox="0 0 16 16">
                                <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z" />
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                            </svg>
                            Add Film</a>
                    </li>
                </ul>
                <p class="nav-item d-flex align-items-center me-5" style="margin: 0; cursor: default;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-bounding-box me-1" viewBox="0 0 16 16">
                        <path d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5M.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5m15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5" />
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                    </svg>
                    Admin
                </p>
            </div>
        </div>
    </nav>

    <!-- Edit Film Form -->
    <h1 class="text-center text-primary" style="margin: 1rem 0;">Edit Film</h1>
    <div class="container d-flex justify-content-center align-items-center mt-3">
        <div class="card p-3 text-light" style="width: 25rem; background-color: #343a40;">
            <form action="{{ url('/update/' . $film->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control bg-dark text-light" id="title" name="title" value="{{ $film->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="director" class="form-label">Director</label>
                    <input type="text" class="form-control bg-dark text-light" id="director" name="director" value="{{ $film->director }}" required>
                </div>
                <div class="mb-3">
                    <label for="release_year" class="form-label">Release Year</label>
                    <input type="number" class="form-control bg-dark text-light" id="release_year" name="release_year" value="{{ $film->release_year }}" required>
                </div>
                <div class="mb-3">
                    <label for="genre" class="form-label">Genre</label>
                    <select class="form-select bg-dark text-light" id="genre" name="genre" required>
                        <option value="" disabled selected>Select Genre</option>
                        <option value="Action" {{ $film->genre == 'Action' ? 'selected' : ''}}>Action</option>
                        <option value="Adventure" {{ $film->genre == 'Adventure' ? 'selected' : ''}}>Adventure</option>
                        <option value="Sci-Fi" {{ $film->genre == 'Sci-Fi' ? 'selected' : ''}}>Sci-Fi</option>
                        <option value="Romance" {{ $film->genre == 'Romance' ? 'selected' : ''}}>Romance</option>
                        <option value="Horror" {{ $film->genre == 'Horror' ? 'selected' : ''}}>Horror</option>
                        <option value="Thriller" {{ $film->genre == 'Thriller' ? 'selected' : ''}}>Thriller</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="poster" class="form-label">Poster <span class="text-danger">*jpg / png (Max: 2MB)</span></label>
                    <input type="file" class="form-control bg-dark text-light" id="poster" name="poster">

                    <!-- Show the current poster image -->
                    @if($film->poster)
                    <div class="mt-2">
                        <p class="mb-1">Current Poster:</p>
                        <img src="{{ asset('posters/' . $film->poster) }}" alt="Current Poster" width="150">
                    </div>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary col-12">Update</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous">
    </script>
</body>

</html>