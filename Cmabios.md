Realice un cambio en el coreconfig en las lines 24 y 25 cambiando y agregando el puerto 81 que utiliza mi xamp
tambien en la linea 65 cambie el nombre en DB_Engine a mysql que es nombre de mi base de datos

Los cambios al codigo ya existentes fueron agregar divs para los botones en todolist, en editTodo un div con botones de borrar, modificar y agregar ademas un listado de los seguimientos asociados a la tarea que fue elegida para modificar, se modifico todoController para traer la información de los seguimientos a la edición 

Contenido agregado, se agrego el seguimientoController para controlar el crud, se agrego SeguimientoModel para poder llamar a la tabla y sus datos ademas de las view para la edición, listado y la carga de los seguimientos 