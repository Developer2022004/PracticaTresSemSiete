<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'email' => 'required|email|unique:users', 
            //Nota cuando agregas unique:tabla es necesario 
            //que el campo validado tenga el mismo nombre en la base de datos
            'textPassword' => 'required|confirmed|min:3',
            'imgFile' => 'required|image', //Nota, image colo acepta imagenes PNG, JPG Y JPEG
        ]);

        $user = User::create([
            'name' => $request->textName,
            'email' => $request->email,
            'rol' => 'Usuario',
            'password' => Hash::make($request->textPassword),

        ]);

        $rutaCaperta = public_path("media/img_usuario/");

        if ($request->hasFile('imgFile')) {


            if (!file_exists($rutaCaperta)) { //Si no existe la rutaCarpeta
                mkdir($rutaCaperta, 0777, true); // Si no existe creamos la carpeta
            }

            //Extraemos la imagen del formulario
            $foto = $request->file('imgFile');
            $nombreImg = time() . "_" . $foto->getClientOriginalName(); 
            //getClientOriginalName() extrae el nombre original del archivo
            $foto->move($rutaCaperta, $nombreImg); //movemos la imagen de carpeta

            Image::create([
                // 'url' => $rutaCaperta . $nombreImg,
                'url' => "media/img_usuario/" . $nombreImg,
                'user_id' => $user->id,
            ]);
        }

        return redirect()->route('crear_cuenta')->with('creado', 'correctamente');
    }

    public function iniciarSesion(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ]);

        //Auth::attempt([]) valida los datos enviados desde un formulario y los compara con la base de datos

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $usuario_autentificado = Auth::user(); //para obtener el usuario autemtificado
            $imagen = Image::where('user_id',$usuario_autentificado->id)->get()->first();
            // dd($imagen);
            return view('inicio',compact('usuario_autentificado','imagen'));
            // return view('inicio');
        }
        return back()->with('error', 'Credenciales incorrectas');
    }

    //logout
    public function cerrarSesion(Request $request){
        //preguntamos por autentificacion del usuario
        Auth::logout(); //Cerramos sesion

        //Invalidamos los datos de la sesion
        $request->session()->invalidate();
        
        //Regeneramos el token para el proximo inicio de sesion del navegador
        $request->session()->regenerateToken();
        // return redirect()->route('index', ['parameterKey' => 'value']);
        return redirect()->route('index');
    }

    public function verificarInicioSesion(){
        $usuario_autentificado = Auth::user();
        $imagen = Image::where('user_id',$usuario_autentificado->id)->get()->first();
        return view('inicio',compact('usuario_autentificado','imagen'));
    }
}
