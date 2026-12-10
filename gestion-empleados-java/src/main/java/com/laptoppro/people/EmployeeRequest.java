package com.laptoppro.people;

import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

public record EmployeeRequest(
        @NotBlank(message = "Ingresá el nombre completo.")
        @Size(max = 100, message = "El nombre admite hasta 100 caracteres.")
        String name,

        @NotBlank(message = "Ingresá un correo electrónico.")
        @Email(message = "Ingresá un correo electrónico válido.")
        @Size(max = 160, message = "El correo admite hasta 160 caracteres.")
        String email,

        @NotBlank(message = "Ingresá un teléfono.")
        @Size(max = 32, message = "El teléfono admite hasta 32 caracteres.")
        String phone,

        @NotBlank(message = "Ingresá el puesto.")
        @Size(max = 100, message = "El puesto admite hasta 100 caracteres.")
        String role,

        @NotBlank(message = "Elegí un departamento.")
        @Size(max = 80, message = "El departamento admite hasta 80 caracteres.")
        String department,

        @NotBlank(message = "Ingresá la ubicación.")
        @Size(max = 80, message = "La ubicación admite hasta 80 caracteres.")
        String location,

        @NotBlank(message = "Elegí un estado.")
        @Pattern(regexp = "ACTIVE|ON_LEAVE|INACTIVE", message = "El estado elegido no es válido.")
        String status,

        @NotBlank(message = "Ingresá la fecha de ingreso.")
        @Pattern(regexp = "\\d{4}-\\d{2}-\\d{2}", message = "La fecha debe usar el formato AAAA-MM-DD.")
        String hireDate
) {
}
