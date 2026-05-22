<?php

namespace App\Controllers;

use App\Models\UsuariosModel;

class Usuarios extends BaseController
{
    private function regresar()
    {
        return redirect()->to(base_url('usuarios'));
    }

    private function verificarSesion()
    {
        if (!session()->get('usuario_logueado')) {
            return redirect()->to(base_url('login'));
        }

        return null;
    }

    private function verificarAdmin()
    {
        $validacion = $this->verificarSesion();

        if ($validacion !== null) {
            return $validacion;
        }

        if (session()->get('usuario_tipo') !== 'admin') {
            return redirect()->to(base_url('imagenes'));
        }

        return null;
    }

    public function login()
    {
        echo view('encabezado');
        echo view('Usuarios/Login');
        echo view('pie');
    }

    public function validarLogin()
    {
        $modelo = new UsuariosModel();

        $login = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        $usuario = $modelo
            ->where('login', $login)
            ->where('password', $password)
            ->first();

        if ($usuario) {
            session()->set([
                'usuario_id'       => $usuario['id'],
                'usuario_nombre'   => $usuario['nombre'],
                'usuario_login'    => $usuario['login'],
                'usuario_tipo'     => $usuario['tipo'],
                'usuario_logueado' => true
            ]);

            setcookie('ultimo_login', $login, time() + 3600, '/');

            if ($usuario['tipo'] === 'admin') {
                return redirect()->to(base_url('usuarios'));
            }

            return redirect()->to(base_url('imagenes'));
        }

        session()->setFlashdata('error', 'Usuario o contraseña incorrectos.');

        return redirect()->to(base_url('login'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'));
    }

    public function index()
    {
        $validacion = $this->verificarAdmin();

        if ($validacion !== null) {
            return $validacion;
        }

        $modelo = new UsuariosModel();

        $data['usuarios'] = $modelo->findAll();

        echo view('encabezado');
        echo view('Usuarios/Todos', $data);
        echo view('pie');
    }

    public function add()
    {
        $validacion = $this->verificarAdmin();

        if ($validacion !== null) {
            return $validacion;
        }

        $modelo = new UsuariosModel();

        if ($this->request->getMethod() === 'POST') {
            $modelo->save([
                'nombre'   => $this->request->getPost('nombre'),
                'login'    => $this->request->getPost('login'),
                'password' => $this->request->getPost('password'),
                'tipo'     => 'usuario'
            ]);
        }

        return $this->regresar();
    }

    public function edit($id = null)
    {
        $validacion = $this->verificarAdmin();

        if ($validacion !== null) {
            return $validacion;
        }

        $modelo = new UsuariosModel();

        if ($this->request->getMethod() === 'POST') {
            $modelo->save([
                'id'       => $this->request->getPost('id'),
                'nombre'   => $this->request->getPost('nombre'),
                'login'    => $this->request->getPost('login'),
                'password' => $this->request->getPost('password')
            ]);

            return $this->regresar();
        }

        $data['usuario'] = $modelo->find($id);

        echo view('encabezado');
        echo view('Usuarios/Editar', $data);
        echo view('pie');
    }

    public function delete($id = null)
    {
        $validacion = $this->verificarAdmin();

        if ($validacion !== null) {
            return $validacion;
        }

        $modelo = new UsuariosModel();

        $modelo->delete($id);

        return $this->regresar();
    }
}