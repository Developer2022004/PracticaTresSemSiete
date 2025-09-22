<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ImageController extends Controller
{
    public function registrar()
    {
        return view('registro');
    }

    public function crear(Request $request)
    {
       // dd('hola');
        $request->validate([
            'textName' => 'required|max:25',
            'email' => 'required|email|unique:users', //Nota cuando agregas unique:tabla es necesario que el campo validado tenga el mismo nombre en la base de datos
            'textPassword' => 'required|confirmed|min:3',
            'imgName' => 'required|image',
        ]);

        $user = Users::create([
                'name' => $request->textName,
                'email' => $request->email,
                'rol' => 'Usuario',
                'password' => Hash::make($request->textPassword),
                
            ]);

        $rutaCaperta = public_path("media/img_usuario/");

        if ($request->hasFile('imgName')) {
            

            if (!file_exists($rutaCaperta)) { //Si no existe la rutaCarpeta
                mkdir($rutaCaperta, 0777, true); // Si no existe creamos la carpeta
            }

            //Extraemos la imagen del formulario
            $foto = $request->file('imgName');
            $nombreImg = time() . "_" . $foto->getClientOriginalName(); //getClientOriginalName() extrae el nombre original del archivo
            $foto->move($rutaCaperta, $nombreImg); //movemos la imagen de carpeta

            Image::create([
                'url' => $rutaCaperta . $nombreImg,
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('crear_cuenta')->with('creado', 'correctamente');
    }
}
