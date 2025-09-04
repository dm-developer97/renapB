<!doctype html>
<html lang="en">

<head>
  <style>
    div.dataTables_filter {
      display: flex;
      justify-content: flex-end;
      width: 1000px;
      margin-left: auto;
      margin-right: 0;
    }
  </style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ciudadanos</title>
  <link rel="stylesheet" href="<?= base_url('css/jquery.dataTables.min.css') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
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
          <a href="<?= base_url('ver_regiones') ?>" class="nav-link active" aria-current="page">Regiones</a>
          <a href="<?= base_url('cargar_deptos') ?>" class="nav-link">Departamentos</a>
          <a href="<?= base_url('ver_municipios') ?>" class="nav-link">Municipios</a>
          <a href="<?= base_url('ver_nivelesAcademicos') ?>" class="nav-link">Niveles Académicos</a>
        </div>
      </div>
    </div>
  </nav>
  <h1>Ciudadanos</h1><br>
  <!-- Button trigger modal para agregar registros-->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#regionModal">
      Registrar
    </button>

  <!-- Modal -->
  <div class="modal fade" id="regionModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Registrar Ciudadano</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="<?= base_url('guardar_ciudadano') ?>" method="post">
            <div class="mb-3">
              <label for="txt_codigo" class="form-label">DPI</label>
              <input type="text" class="form-control" id="txt_codigo" name="txt_codigo" placeholder="DPI here">
            </div>
            <div class="mb-3">
              <label for="txt_apellido" class="form-label">Apellido</label>
              <input type="text" class="form-control" id="txt_apellido" name="txt_apellido" placeholder="Last Name">
            </div>
            <div class="mb-3">
              <label for="txt_nombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" placeholder="Name">
            </div>
            <div class="mb-3">
              <label for="txt_direccion" class="form-label">Dirección</label>
              <input type="text" class="form-control" id="txt_direccion" name="txt_direccion" placeholder="Address">
            </div>
            <div class="mb-3">
              <label for="txt_tel_casa" class="form-label">Teléfono de Casa</label>
              <input type="text" class="form-control" id="txt_tel_casa" name="txt_tel_casa" placeholder="Telephone">
            </div>
            <div class="mb-3">
              <label for="txt_tel_movil" class="form-label">Celular</label>
              <input type="text" class="form-control" id="txt_tel_movil" name="txt_tel_movil" placeholder="Celphone">
            </div>
            <div class="mb-3">
              <label for="txt_email" class="form-label">Correo Electrónico</label>
              <input type="email" class="form-control" id="txt_email" name="txt_email" placeholder="@Email">
            </div>
            <div class="mb-3">
              <label for="txt_fechanac" class="form-label">Fecha de nacimiento</label>
              <input type="text" class="form-control" id="txt_fechanac" name="txt_fechanac" placeholder="AAA-MM-DD">
            </div>
            <div class="mb-3">
              <label for="txt_cod_nivel_acad" class="form-label">Nivel Académico</label>
              <input type="text" class="form-control" id="txt_cod_nivel_acad" name="txt_cod_nivel_acad" placeholder="Academic Level">
            </div>
            <div class="mb-3">
              <label for="txt_cod_muni" class="form-label">Municipio</label>
              <input type="text" class="form-control" id="txt_cod_muni" name="txt_cod_muni" placeholder="Municipality">
            </div>
            <div class="mb-3">
              <label for="txt_contra" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="txt_contra" name="txt_contra" placeholder="Password">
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
  <div style="min-height: 60vh;">
    <div style="width: 1000px;">
      <table class="table table-dark table-striped-columns pt-3 tb-3" id="dataTable" style="width: 1000px; font-size: 0.85rem;">
    <thead>
      <tr>
        <th>DPI</th>
        <th>Apellido</th>
        <th>Nombre</th>
        <th>Dirección</th>
        <th>Teléfono de Casa</th>
        <th>Teléfono móvil</th>
        <th>Email</th>
        <th>Fecha de Nacimiento</th>
        <th>Nivel Académico</th>
        <th>Municipio</th>
  <!-- <th>Contraseña</th> -->
        <th>Procesos</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($datosBD as $registros) :
      ?>
        <tr>
          <td><?php echo $registros['dpi'] ?></td>
          <td><?php echo $registros['apellido'] ?></td>
          <td><?php echo $registros['nombre'] ?></td>
          <td><?php echo $registros['direccion'] ?></td>
          <td><?php echo $registros['tel_casa'] ?></td>
          <td><?php echo $registros['tel_movil'] ?></td>
          <td><?php echo $registros['email'] ?></td>
          <td><?php echo $registros['fechanac'] ?></td>
          <td><?php echo isset($registros['nombre_nivel_acad']) ? $registros['nombre_nivel_acad'] : '' ?></td>
            <td><?php echo isset($registros['nombre_municipio']) ? $registros['nombre_municipio'] : '' ?></td>
          <!-- <td><?php echo $registros['contra'] ?></td> -->
          <td><a href="<?=base_url('localizar_ciudadano/'.$registros['dpi']) ?>">Actualizar</a>
            /
            <a href="<?=base_url('eliminar_ciudadano/'.$registros['dpi']) ?>">Eliminar</a></td>
        </tr>
      <?php
      endforeach;
      ?>
    </tbody>
    </table>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
  <script src="<?= base_url('js/jquery-3.5.1.js') ?>"></script>
  <script src="<?= base_url('js/jquery.dataTables.min.js') ?>"></script>
  <script src="<?= base_url('js/configuracionDataTables.js') ?>"></script>
</body>

</html>