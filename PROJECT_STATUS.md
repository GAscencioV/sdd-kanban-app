# Estado del Proyecto: Kanban Hexagonal

## Arquitectura
- [x] Configurar estructura de carpetas (src/Domain, src/Application, src/Infrastructure)
- [x] Configurar Autoload en composer.json para la carpeta src/

## Módulo: Tableros (Boards)
- [x] Domain: Entidad Board y Value Objects
- [x] Domain: Puerto (Interface) BoardRepository
- [x] Application: Caso de Uso CreateBoard
- [x] Application: Caso de Uso ListBoards
- [x] Application: Caso de Uso GetBoard
- [x] Infra: Implementación EloquentBoardRepository
- [x] UI: Controlador y Vistas (Index, Show)

## Módulo: Columnas
- [x] Domain: Entidad Column y Value Objects
- [x] Domain: Actualizar Board para soportar columnas
- [x] Infra: Migración y Modelo Eloquent (ColumnModel)
- [x] Infra: Actualizar BoardMapper y Repositorio
- [x] UI: Visualización de columnas en Board/Show

## Módulo: Tareas (Tasks)
- [x] Domain: Entidad Task y Value Objects
- [x] Infra: Migración y Modelo Eloquent
- [x] Application: Caso de Uso AddTask
- [x] UI: Componente React para Tarjeta y Drag & Drop
- [x] UI: Drag & Drop con persistencia (React + @hello-pangea/dnd)

## Mejoras Pendientes
- [ ] Feature: Editar contenido de la tarea
- [ ] Feature: Eliminar tarea
- [ ] Feature: Reordenar Columnas (Drag & Drop de columnas)

## Reglas Actuales
1. NUNCA usar Eloquent Models dentro de `src/Domain`.
2. `src/Application` solo orquesta, no decide persistencia.
3. Los Controladores solo hablan con `src/Application`.