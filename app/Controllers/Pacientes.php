<?php
namespace App\Controllers;
use App\Models\PacienteModel;

class Pacientes extends BaseController
{
    public function index(){
        $model = new PacienteModel();
        $data['paciente']=$model->findAll();
        return view('pacientes/index',$data);
    }
    public function create(){
        return view('pacientes/create');
    }
    public function store(){
        $model = new PacienteModel();
        $model->save([
            'nombre_completo'=>$this->request->getPost('nombre_completo'),
            'diagnostico'=>$this->request->getPost('diagnostico'),
            'fecha_ingreso'=>$this->request->getPost('fecha_ingreso')
        ]);
        return redirect()->to('/pacientes');
    }
    public function edit($id)
    {
        $model = new PacienteModel();
        $data['paciente']=$model->find($id);
        return view('pacientes/edit',$data);
    }
    public function update($id)
    {
        $model= new PacienteModel();
        $model->update($id, [
            'nombre_completo'=>$this->request->getPost('nombre_completo'),
            'diagnostico'=>$this->request->getPost('diagnostico'),
            'fecha_ingreso'=>$this->request->getPost('fecha_ingreso')
        ]);
        return redirect()->to('/pacientes');
    }
    public function delete($id)
    {
        $model=new PacienteModel();
        $model->delete($id);
        return redirect()->to('/pacientes');
    }
}
?>