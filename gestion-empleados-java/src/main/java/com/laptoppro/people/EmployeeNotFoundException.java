package com.laptoppro.people;

public class EmployeeNotFoundException extends RuntimeException {
    public EmployeeNotFoundException(long id) {
        super("No encontramos al empleado con ID " + id + ".");
    }
}
