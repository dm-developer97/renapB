<?php
    namespace App\Controllers;
    use CodeIgniter\Controller;
    use App\Models\Region;

    class ControladorRegion extends BaseController{
        public function verRegiones(){
            $region = new Region();
            $datosBD['datosBD'] = $region->findAll();
            return view('regiones',$datosBD);
        }

        public function guardarRegion(){
            $codigo = $this->request->getVar('txt_codigo');
            $nombre = $this->request->getVar('txt_nombre');
            $descripcion = $this->request->getVar('txt_descripcion');

            $region = new Region();
            $datos=['cod_region'=>$codigo,
                    'nombre'=>$nombre,
                    'descripcion'=>$descripcion];
            $region->insert($datos);
            return $this->verRegiones();
        }

        public function eliminarRegion($codigo=null){
            $region = new Region();
            $region->delete($codigo);
            return $this->verRegiones();
        }

        public function localizarRegion($codigo=null){  
            $region = new Region();
            $datosRegion['datosRegion']=$region->where('cod_region',$codigo)->first();
            return view('frm_actualizarRegion',$datosRegion);  
        }

        public function modificarRegion(){
            $codigo = $this->request->getVar('txt_codigo');
            $nombre = $this->request->getVar('txt_nombre');
            $descripcion = $this->request->getVar('txt_descripcion');

            $region = new Region();
            $datos=[
                    'nombre'=>$nombre,
                    'descripcion'=>$descripcion];


            $region->update($codigo,$datos);
            return $this->verRegiones();
        }
    }
