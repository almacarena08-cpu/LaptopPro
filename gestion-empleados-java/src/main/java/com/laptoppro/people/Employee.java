package com.laptoppro.people;

public record Employee(
        long id,
        String name,
        String email,
        String phone,
        String role,
        String department,
        String location,
        String status,
        String hireDate
) {
}
