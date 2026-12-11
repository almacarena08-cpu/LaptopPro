# Nexo People

Aplicación de escritorio para gestionar empleados, departamentos y estados del equipo. La ventana está construida con JavaFX y los datos se guardan localmente en SQLite.

## Requisitos

- Java 21
- Maven 3.9 o superior

## Ejecutar

Desde esta carpeta, ejecutá:

```powershell
mvn javafx:run
```

También podés abrir la clase `PeopleApplication` desde VS Code y elegir **Run Java**.

No hace falta abrir un navegador. Los datos se guardan en `data/employees.db`; al iniciar por primera vez se carga un equipo de ejemplo.
