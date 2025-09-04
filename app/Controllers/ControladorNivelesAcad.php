<?php
    namespace App\Controllers;

use App\Models\NivelAcad;
use CodeIgniter\Controller;

    class ControladorNivelesAcad extends BaseController{
        
        public function verNiveles(){
            $nivel = new NivelAcad();
            $datosBD['datosBD'] = $nivel->findAll();
            return view('nivelesAcad',$datosBD);
        }

        public function guardarNivel(){
            $codigo = $this->request->getVar('txt_codigo');
            $nombre = $this->request->getVar('txt_nombre');
            $descripcion = $this->request->getVar('txt_descripcion');

            $nivelAcad = new NivelAcad();
            $datos=['cod_nivel_acad'=>$codigo,
                    'nombre'=>$nombre,
                    'descripcion'=>$descripcion];
            $nivelAcad->insert($datos);
            return $this->verNiveles();
        }

        public function eliminarNivelAcad($codigo=null){
            $nivelAcademico = new NivelAcad();
            $nivelAcademico->delete($codigo);
            return $this->verNiveles();
        }

        public function localizarNivelAcad($codigo=null){  
            $nivelAcademico = new NivelAcad();
            $datosNivel['datosNivel']=$nivelAcademico->where('cod_nivel_acad',$codigo)->first();
            return view('frm_actualizarNivel',$datosNivel);  
        }

        public function modificarNivel(){
            $codigo = $this->request->getVar('txt_codigo');
            $nombre = $this->request->getVar('txt_nombre');
            $descripcion = $this->request->getVar('txt_descripcion');

            $nivelAcad = new NivelAcad();
            $datos=[
                    'nombre'=>$nombre,
                    'descripcion'=>$descripcion];


            $nivelAcad->update($codigo,$datos);
            return $this->verNiveles();
        }
    }
