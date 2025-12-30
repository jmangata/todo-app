<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Nette\Utils\Json;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class TaskController extends Controller
{
    //
    public function index(){

        // lecture de la liste de tache
        $tasks = Task::all() ;

        // debug model
       // dd($tasks) ;

        return Task::all()->toResourceCollection() ;
    }
    //creer un nouveau poste
    public function store(Request $request){

    }
}
