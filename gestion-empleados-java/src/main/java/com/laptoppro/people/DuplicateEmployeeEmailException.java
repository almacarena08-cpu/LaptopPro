package com.laptoppro.people;

public class DuplicateEmployeeEmailException extends RuntimeException {
    public DuplicateEmployeeEmailException() {
        super("Ya existe un empleado con ese correo electrónico.");
    }
}
