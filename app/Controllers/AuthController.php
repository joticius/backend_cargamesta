<?php

namespace App\Controllers;

use Illuminate\Database\Capsule\Manager as DB;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController {
    
    public function login(Request $request, Response $response): Response {
        try {
            $data = $request->getParsedBody();
            
            if(empty($data['usuario']) || empty($data['contrasena'])) {
                return $response
                    ->withStatus(400)
                    ->write(json_encode([
                        'success' => false,
                        'message' => 'Usuario y contraseña requeridos'
                    ]));
            }
            
            // Buscar usuario
            $usuario = DB::table('usuarios')
                ->where('usuario', $data['usuario'])
                ->orWhere('correo', $data['usuario'])
                ->first();
            
            if(!$usuario || $usuario->contrasena !== $data['contrasena']) {
                return $response
                    ->withStatus(401)
                    ->write(json_encode([
                        'success' => false,
                        'message' => 'Usuario o contraseña incorrectos'
                    ]));
            }
            
            // Generar token simple
            $token = bin2hex(random_bytes(32));
            
            // Guardar token en BD
            DB::table('usuarios')
                ->where('id', $usuario->id)
                ->update([
                    'token' => $token,
                    'sesion_activa' => true,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            
            return $response
                ->withStatus(200)
                ->write(json_encode([
                    'success' => true,
                    'message' => 'Login exitoso',
                    'data' => [
                        'id' => $usuario->id,
                        'usuario' => $usuario->usuario,
                        'token' => $token
                    ]
                ]));
        } catch (\Exception $e) {
            return $response
                ->withStatus(500)
                ->write(json_encode([
                    'success' => false,
                    'message' => 'Error interno del servidor',
                    'error' => $e->getMessage()
                ]));
        }
    }
    
    public function logout(Request $request, Response $response): Response {
        try {
            $token = str_replace('Bearer ', '', $request->getHeaderLine('Authorization'));
            
            DB::table('usuarios')
                ->where('token', $token)
                ->update(['sesion_activa' => false]);
            
            return $response
                ->withStatus(200)
                ->write(json_encode([
                    'success' => true,
                    'message' => 'Logout exitoso'
                ]));
        } catch (\Exception $e) {
            return $response
                ->withStatus(500)
                ->write(json_encode(['success' => false, 'error' => $e->getMessage()]));
        }
    }
}