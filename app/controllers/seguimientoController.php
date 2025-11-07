<?php

class seguimientoController extends Controller {
    
    /**
     * 
     * @param int 
     * @return object|false 
     */
    private function checkTodo(int $todoId) {

        if (!$todo = todoModel::find($todoId)) {
            $this->redirectWithMessage('todo', 'La tarea asociada no existe.', 'danger');
            return false;
        }
        return $todo;
    }

    function list() {
        $todoId = $_GET['id'] ?? 0;
        
        if (!$todo = todoModel::find($todoId)) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido o no encontrado.', 'danger');
            return;
        }

        $seguimientos = seguimientoModel::getByTodoId($todoId); 

        if (empty($seguimientos)) {
            $url_destino = URL . "seguimiento/addSeguimiento?todo_id={$todoId}";
            
            header("Location: " . $url_destino);
            exit; 
        }

        $data = [
            'todo' => $todo,
            'seguimientos' => $seguimientos,
            'page_title' => 'Seguimientos de: ' . $todo['task']
        ];
        
        $this->render('listSeguimiento', $data); 
    }
    
    function addSeguimiento() {
        $todoId = $_GET['todo_id'] ?? 0; 
        if (!$todo = $this->checkTodo($todoId)) return;
    
        $this->render('addSeguimiento', [ 
            'todo' => $todo,
            'seguimiento' => null,
            'page_title' => 'Agregar Seguimiento a: ' . $todo['task']
        ]);
    }
    
   function edit() {

    if (!isset($_GET['id']) || !$seguimiento = seguimientoModel::find($_GET['id'])) {

        $this->redirectWithMessage('todo', 'Seguimiento no encontrado para editar.', 'danger');
        return; 
    }

    $todoId = $seguimiento['todo_id'];
    if (!$todo = $this->checkTodo($todoId)) return; 

    $seguimiento['formatted_date_input'] = date('Y-m-d\TH:i', strtotime($seguimiento['Seguimiento_date']));

    $this->render('editSeguimiento', [
        'todo' => $todo,
        'seguimiento' => $seguimiento,
        'page_title' => 'Editar Seguimiento de: ' . $todo['task']
    ]);
}

    function store() {
        if (!$this->validatePost(['todo_id', 'description', 'Seguimiento_date'])) {
            $this->redirectWithMessage('todo', 'Datos incompletos para el seguimiento.', 'warning');
            return;
        }

        $todoId = $_POST['todo_id'];
        if (!$this->checkTodo($todoId)) return;
        
        $data = [
            'todo_id' => $todoId,
            'description' => trim($_POST['description']),
            'Seguimiento_date' => $_POST['Seguimiento_date'] 
        ];
        
        seguimientoModel::create($data);
        $this->redirectWithMessage("seguimiento/list?id={$todoId}", 'Seguimiento agregado exitosamente.', 'success');
    }

    function update() {
        if (!$this->validatePost(['id', 'todo_id', 'description', 'Seguimiento_date'])) {
            $this->redirectWithMessage('todo', 'Datos incompletos para la actualización del seguimiento.', 'warning');
            return;
        }

        $seguimientoId = $_POST['id'];
        $todoId = $_POST['todo_id'];
        
        if (!$seguimiento = seguimientoModel::find($seguimientoId)) {
            $this->redirectWithMessage('todo', 'Seguimiento no encontrado para actualizar.', 'danger');
            return;
        }
        
        if (!$this->checkTodo($todoId)) return;

        $data = [
            'description' => trim($_POST['description']),
            'Seguimiento_date' => $_POST['Seguimiento_date']
        ];
        
        seguimientoModel::update($seguimientoId, $data);
        $this->redirectWithMessage("seguimiento/list?id={$todoId}", 'Seguimiento actualizado exitosamente.', 'success');
    }

    function delete() {
        if (!isset($_GET['id']) || !$seguimiento = seguimientoModel::find($_GET['id'])) {
            $this->redirectWithMessage('todo', 'Seguimiento no encontrado.', 'danger');
            return;
        }
        
        $todoId = $seguimiento['todo_id'];
        
        seguimientoModel::delete($_GET['id']);
        $this->redirectWithMessage("seguimiento/list?id={$todoId}", 'Seguimiento eliminado.', 'info');
    }
}