<?php
namespace App\Controllers;
use App\Controllers\BaseController;

class WebSocketController extends BaseController{
  public function index(){
    return view('websocket/chat');
  }
  //api para obtener la información del servidor(ONLINE-OFFLInE)
  public function serverStatus(){
    return $this->response->setJSON([
      'status'=>'active',
      'server'=>'ws://localhost:8080',
      'timestamp'=>time()
    ]);
  }
}