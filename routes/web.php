<?php

use Illuminate\Support\Facades\Route;
use App\Models\Task;

Route::get('/tareas', function () {
    $tareas = Task::all();

    $html = '<h1>Lista de Tareas</h1><ul>';
    foreach ($tareas as $tarea) {
        $html .= '<li>' . $tarea->task . '</li>';
    }
    $html .= '</ul>';

    return $html;
});
