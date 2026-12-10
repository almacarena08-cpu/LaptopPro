package com.laptoppro.people;

import java.util.List;
import org.springframework.boot.CommandLineRunner;
import org.springframework.stereotype.Component;

@Component
public class DemoDataInitializer implements CommandLineRunner {
    private final EmployeeRepository repository;

    public DemoDataInitializer(EmployeeRepository repository) {
        this.repository = repository;
    }

    @Override
    public void run(String... args) {
        if (repository.count() > 0) {
            return;
        }

        List<EmployeeRequest> examples = List.of(
                employee("Camila Ríos", "camila.rios@example.test", "Product Designer", "Diseño", "Buenos Aires", "ACTIVE", "2022-05-16"),
                employee("Tomás Aguirre", "tomas.aguirre@example.test", "Frontend Developer", "Tecnología", "Córdoba", "ACTIVE", "2021-11-08"),
                employee("Sofía Benítez", "sofia.benitez@example.test", "People Partner", "Personas", "Buenos Aires", "ACTIVE", "2023-02-13"),
                employee("Mateo Suárez", "mateo.suarez@example.test", "Data Analyst", "Operaciones", "Rosario", "ON_LEAVE", "2020-09-21"),
                employee("Valentina Paz", "valentina.paz@example.test", "Account Executive", "Ventas", "Mendoza", "ACTIVE", "2024-01-10"),
                employee("Julián Ferrer", "julian.ferrer@example.test", "Backend Developer", "Tecnología", "Buenos Aires", "ACTIVE", "2023-07-03"),
                employee("Emilia Torres", "emilia.torres@example.test", "Content Strategist", "Marketing", "Córdoba", "INACTIVE", "2021-04-19"),
                employee("Franco Molina", "franco.molina@example.test", "UX Researcher", "Diseño", "Buenos Aires", "ACTIVE", "2024-08-05")
        );
        examples.forEach(repository::insert);
    }

    private static EmployeeRequest employee(
            String name, String email, String role, String department, String location, String status, String hireDate
    ) {
        return new EmployeeRequest(name, email, "+54 11 5555 0101", role, department, location, status, hireDate);
    }
}
