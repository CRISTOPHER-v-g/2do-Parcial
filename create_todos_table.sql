DROP TABLE IF EXISTS `todos`;

-- Tabla para el sistema de tareas
CREATE TABLE `todos` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `task` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `completed` TINYINT(1) DEFAULT 0,
    `priority` ENUM('low', 'medium', 'high') DEFAULT 'medium',
    `favorito` TINYINT(1) DEFAULT 0, 
    `created_at` DATETIME NOT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de ejemplo
INSERT INTO `todos` (`task`, `description`, `priority`, `favorito`, `created_at`) VALUES
('Aprender el framework', 'Estudiar la estructura MVC del proyecto', 'high', 1, NOW()),
('Crear todo list', 'Implementar funcionalidad completa', 'medium', 0, NOW()),
('Documentar código', 'Crear README con flujo de aplicación', 'low', 1, NOW()),
('Refactorizar código', 'Optimizar las consultas a la base de datos', 'high', 1, NOW()),
('Integrar Bootstrap', 'Mejorar el diseño de las vistas', 'medium', 0, NOW()),
('Configurar Autoload', 'Asegurar que las clases se carguen automáticamente', 'low', 1, NOW());


DROP TABLE IF EXISTS `seguimientos`;
CREATE TABLE `seguimientos` (
    `id` BIGINT NOT NULL AUTO_INCREMENT,
    `todo_id` BIGINT NOT NULL, 
    `description` TEXT NOT NULL,
    `Seguimiento_date` DATETIME NOT NULL, 
    `created_at` DATETIME NOT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_seguimiento_todo`
        FOREIGN KEY (`todo_id`)
        REFERENCES `todos` (`id`)
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

