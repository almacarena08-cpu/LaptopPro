# Nexo People

Aplicación local para gestionar empleados, departamentos y estados del equipo. Incluye una interfaz web responsive, backend Java con Spring Boot y almacenamiento SQLite.

## Requisitos

- Java 21
- Maven 3.9 o superior

## Ejecutar

Desde esta carpeta:

```powershell
mvn spring-boot:run
```

Abrí `http://127.0.0.1:8090`. Los datos se guardan en `data/employees.db`; al iniciar por primera vez se carga un equipo de ejemplo. La aplicación escucha solo en la computadora local.
