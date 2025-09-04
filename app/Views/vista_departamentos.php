<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
  <link rel="stylesheet" href="<?= base_url('css/jquery.dataTables.min.css') ?>">  
  <title>Departamentos</title>
</head>

<body>
  <div class="container-fluid">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="<?= base_url('/') ?>">Inicio</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a href="<?= base_url('ver_ciudadanos') ?>" class="nav-link active" aria-current="page">Ciudadanos</a>
          <a href="<?= base_url('ver_regiones') ?>" class="nav-link">Regiones</a>
          <a href="<?= base_url('ver_municipios') ?>" class="nav-link">Municipios</a>
          <a href="<?= base_url('ver_nivelesAcademicos') ?>" class="nav-link">Niveles Académicos</a>
        </div>
      </div>
    </div>
  </nav>
  <h1>Departamentos</h1><br>
  <!-- Button trigger modal -->
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Registrar
  </button>

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Registro de Departamento</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="<?= base_url('guardar_departamento') ?>" method="post">
            <div class="mb-3">
              <label for="txt_codigo" class="form-label">Código</label>
              <input type="text" class="form-control" id="txt_codigo" name="txt_codigo" placeholder="Codigo departamento">
            </div>
            <div class="mb-3">
              <label for="txt_nombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" placeholder="Nombre">
            </div>
            <div class="mb-3">
              <label for="lst_region" class="form-label">Región</label>
              <select class="form-select" aria-label="Default select example" name="lst_region">
                <?php
                foreach ($resultadoRegion as $registros) {
                ?>
                  <option value="<?= $registros['cod_region'] ?>"><?= $registros['nombre'] ?></option>
                <?php  }
                ?>
                
              </select>
            </div>
            <div class="mb-3">
              <input type="submit" class="form-control btn btn-primary" id="btn_guardar" name="btn_guardar" value="Guardar">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
        </div>
      </div>
    </div>
  </div>

  <table class="table table-dark table-striped-columns pt-3 tb-3" id="dataTable">
    <thead>
      <tr>
        <th>Código Departamento</th>
        <th>Nombre Departamento</th>
        <th>Nombre Región</th>
        <th>Procesos</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($resultadoDepto as $registros) {


      ?>
        <tr>
          <td><?php echo $registros['cod_depto'] ?></td>
          <td><?php echo $registros['nombre_depto'] ?></td>
          <td><?php echo $registros['nombre_region'] ?></td>
          <td>
            <a href="<?=base_url('localizar_depto/'.$registros['cod_depto'])?>">Actualizar</a>
            /
            <a href="<?=base_url('eliminar_depto/'.$registros['cod_depto'])?>">Eliminar</a></td>
        </tr>
      <?php
      }
      ?>
    </tbody>
  </table></div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
  <script src="<?= base_url('js/jquery-3.5.1.js') ?>"></script>
  <script src="<?= base_url('js/jquery.dataTables.min.js') ?>"></script>
  <script src="<?= base_url('js/configuracionDataTables.js') ?>"></script>
</body>

</html>