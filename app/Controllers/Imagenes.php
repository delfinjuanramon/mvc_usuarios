<?php

namespace App\Controllers;

use App\Models\ImagenesModel;

class Imagenes extends BaseController
{
    public function index()
    {
        $modelo = new ImagenesModel();

    if (session()->get('usuario_tipo') === 'admin') {
        $datos['imagenes'] = $modelo->findAll();
    } else {
        $datos['imagenes'] = $modelo
            ->where('usuario_id', session()->get('usuario_id'))
            ->findAll();
    }

        echo view('encabezado');
        echo view('Imagenes/Todos', $datos);
        echo view('pie');
    }

    public function crear()
    {
        echo view('encabezado');
        echo view('Imagenes/Crear');
        echo view('pie');
    }

    public function guardar()
    {
        $archivo = $this->request->getFile('archivo');

        if (!$archivo || !$archivo->isValid()) {
            return redirect()->back()->with(
                'error',
                'No se recibió una imagen válida.'
            );
        }

        if ($archivo->hasMoved()) {
            return redirect()->back()->with(
                'error',
                'El archivo ya fue movido anteriormente.'
            );
        }

        $extension = strtolower($archivo->getClientExtension());

        $permitidas = ['jpg', 'jpeg', 'png'];

        if (!in_array($extension, $permitidas, true)) {

            return redirect()->back()->with(
                'error',
                'Solo se permiten imágenes JPG, JPEG o PNG.'
            );
        }

        if ($archivo->getSize() > 5 * 1024 * 1024) {

            return redirect()->back()->with(
                'error',
                'La imagen no debe exceder 5 MB.'
            );
        }

        $carpetaDestino = ROOTPATH . 'public/uploads/imagenes';

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        $nuevoNombre = $archivo->getRandomName();

        if (!$archivo->move($carpetaDestino, $nuevoNombre)) {

            return redirect()->back()->with(
                'error',
                'No se pudo guardar el archivo en el servidor.'
            );
        }

        $modelo = new ImagenesModel();

        $titulo = trim($this->request->getPost('titulo'));

        $existe = $modelo
            ->where('titulo', $titulo)
            ->first();

        if ($existe) {

            unlink($carpetaDestino . '/' . $nuevoNombre);

            return redirect()->back()->with(
                'error',
                'Ya existe una imagen con ese título.'
            );
        }

        $modelo->save([
            'titulo' => $titulo,
            'descripcion' => $this->request->getPost('descripcion'),
            'archivo' => $nuevoNombre,
            'usuario_id' => session('usuario_id')
        ]);

        return redirect()->to(base_url('imagenes'))->with(
            'success',
            'Imagen guardada correctamente.'
        );
    }

    public function borrar($id = null)
    {
        $modelo = new ImagenesModel();

        $imagen = $modelo->find($id);

        if ($imagen) {

            $ruta = ROOTPATH . 'public/uploads/imagenes/' . $imagen['archivo'];

            if (file_exists($ruta)) {
                unlink($ruta);
            }

            $modelo->delete($id);
        }

        return redirect()->to(base_url('imagenes'))->with(
            'success',
            'Imagen eliminada correctamente.'
        );
    }
}