<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menú</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <div class="container p-3 mb-2 bg-body-secondary">
      <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
          <a class="navbar-brand">Bienvenido al sistema RENAP --></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Sistema de Consultas</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
              <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                <li class="nav-item">
                  <a class="nav-link active" aria-current="page" href="<?php base_url('/') ?>">Inicio</a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('ver_ciudadanos') ?>" class="nav-link">Ciudadanos</a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('cargar_deptos') ?>" class="nav-link">Departamentos</a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('ver_regiones') ?>" class="nav-link">Regiones</a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('ver_municipios') ?>" class="nav-link">Municipios</a>
                </li>
                <li class="nav-item">
                  <a href="<?= base_url('ver_nivelesAcademicos') ?>" class="nav-link">Niveles Académicos</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </nav><br><br><br>
      <h1>Registro Nacional de las Personas</h1><br><br><br>
    </div>
  </div>
  <div class="d-flex justify-content-center align-items-center" style="min-height: 50vh;">
    <div id="carouselExampleIndicators" class="carousel slide" style="width: 500px;">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="<?= base_url('imgs/DataBase.jpg') ?>" class="d-block mx-auto" style="max-width:100%; height:300px; object-fit:cover;" alt="...">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('imgs/people.jpg') ?>" class="d-block mx-auto" style="max-width:100%; height:300px; object-fit:cover;" alt="...">
          </div>
          <div class="carousel-item">
            <img src="<?= base_url('imgs/registro.jpg') ?>" class="d-block mx-auto" style="max-width:100%; height:300px; object-fit:cover;" alt="...">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>

</html>