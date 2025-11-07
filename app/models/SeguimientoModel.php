<?php

class seguimientoModel extends Model { 
    protected $table = 'seguimientos'; 
    protected $fillable = ['todo_id', 'description', 'Seguimiento_date'];

    /**
     * @param int 
     * @return array
     */
    public static function getByTodoId(int $todoId) {
        $result = Db::query("
            SELECT * FROM seguimientos 
            WHERE todo_id = ? 
            ORDER BY Seguimiento_date DESC, created_at DESC
        ", [$todoId]);
        
        $seguimientos = $result->fetchAll();

        foreach ($seguimientos as &$fu) {
            $fu['formatted_date'] = date('d/m/Y H:i', strtotime($fu['Seguimiento_date']));
        }
        
        return $seguimientos;
    }
}
