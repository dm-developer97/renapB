<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\VwDepartamentos;
use App\Models\Departamento;
use App\Models\Region;

class ControladorDepartamentos extends Controller{
    public function cargarDepartamentos(){
    $deptos = new VwDepartamentos();
        $resultadoDepto = $deptos->orderBy('cod_depto')->findAll();

        $region= new Region();
        $resultadoRegion = $region->orderBy('cod_region')->findAll();

        $resultado = array('resultadoDepto'=>$resultadoDepto,
                            'resultadoRegion'=>$resultadoRegion
        );

        return view('vista_departamentos',$resultado);
    }

    public function guardarDepartamento(){
        $codigo = $this->request->getVar('txt_codigo');
        $nombre = $this->request->getVar('txt_nombre');
        $region = $this->request->getVar('lst_region');

        $departamento = new Departamento();
        $datos=['cod_depto'=>$codigo,
                'nombre_depto'=>$nombre,
                'cod_region'=>$region
                ];
        $departamento->insert($datos);
        return $this->cargarDepartamentos();
    }

    public function eliminarDepto($codigo=null){
        $depto = new Departamento();
        $depto->delete($codigo);
        return $this->cargarDepartamentos();
    }

    public function localizarDepto($codigo=null){  
        $depto = new Departamento();
        $datosDepto['datosDepto']=$depto->where('cod_depto',$codigo)->first();
        return view('frm_actualizarDepartamento',$datosDepto);  
    }

    public function modificarDepto(){
        $codigo = $this->request->getVar('txt_codigo');
        $nombre = $this->request->getVar('txt_nombre');
        $nombreRegion = $this->request->getVar('lst_region');

        $depto = new Departamento();
        $datos=[
                'nombre_depto'=>$nombre,
                'cod_region'=>$nombreRegion];


        $depto->update($codigo,$datos);
        return $this->cargarDepartamentos();
    }
}