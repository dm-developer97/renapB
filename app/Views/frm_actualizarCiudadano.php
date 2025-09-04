<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Actualizar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
</head>

<body>

    <div class="container">
    <h1>Actualización de Ciudadano</h1>

    <form action="<?= base_url('modificar_ciudadano') ?>" method="post">
            <div class="mb-3">
              <label for="txt_codigo" class="form-label">DPI</label>
              <input type="text" class="form-control" id="txt_codigo" name="txt_codigo" placeholder="DPI here" value="<?=$datosCiudadano['dpi']?>">
            </div>
            <div class="mb-3">
              <label for="txt_apellido" class="form-label">Apellido</label>
              <input type="text" class="form-control" id="txt_apellido" name="txt_apellido" placeholder="Last Name" value="<?=$datosCiudadano['apellido']?>">
            </div>
            <div class="mb-3">
              <label for="txt_nombre" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" placeholder="Name" value="<?=$datosCiudadano['nombre']?>">
            </div>
            <div class="mb-3">
              <label for="txt_direccion" class="form-label">Dirección</label>
              <input type="text" class="form-control" id="txt_direccion" name="txt_direccion" placeholder="Address" value="<?=$datosCiudadano['direccion']?>">
            </div>
            <div class="mb-3">
              <label for="txt_tel_casa" class="form-label">Teléfono de Casa</label>
              <input type="text" class="form-control" id="txt_tel_casa" name="txt_tel_casa" placeholder="Telephone" value="<?=$datosCiudadano['tel_casa']?>">
            </div>
            <div class="mb-3">
              <label for="txt_tel_movil" class="form-label">Celular</label>
              <input type="text" class="form-control" id="txt_tel_movil" name="txt_tel_movil" placeholder="Celphone" value="<?=$datosCiudadano['tel_movil']?>">
            </div>
            <div class="mb-3">
              <label for="txt_email" class="form-label">Correo Electrónico</label>
              <input type="email" class="form-control" id="txt_email" name="txt_email" placeholder="@Email" value="<?=$datosCiudadano['email']?>">
            </div>
            <div class="mb-3">
              <label for="txt_fechanac" class="form-label">Fecha de nacimiento</label>
              <input type="text" class="form-control" id="txt_fechanac" name="txt_fechanac" placeholder="AAA-MM-DD" value="<?=$datosCiudadano['fechanac']?>">
            </div>
            <div class="mb-3">
              <label for="txt_cod_nivel_acad" class="form-label">Nivel Académico</label>
              <input type="text" class="form-control" id="txt_cod_nivel_acad" name="txt_cod_nivel_acad" placeholder="Academic Level" value="<?=$datosCiudadano['cod_nivel_acad']?>">
            </div>
            <div class="mb-3">
              <label for="txt_cod_muni" class="form-label">Municipio</label>
              <input type="text" class="form-control" id="txt_cod_muni" name="txt_cod_muni" placeholder="Municipality" value="<?=$datosCiudadano['cod_muni']?>">
            </div>
            <div class="mb-3">
              <label for="txt_contra" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="txt_contra" name="txt_contra" placeholder="Password" value="<?=$datosCiudadano['contra']?>">
            </div>
            <div class="mb-3">
              <input type="submit" class="form-control btn btn-primary" id="btn_guardar" name="btn_guardar" value="Guardar">
            </div>
          </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
</body>

</html>