package com.laptoppro.people;

import java.util.List;
import java.util.Locale;
import org.springframework.stereotype.Service;

@Service
public class EmployeeService {
    private final EmployeeRepository repository;

    public EmployeeService(EmployeeRepository repository) {
        this.repository = repository;
    }

    public List<Employee> findAll(String query, String department, String status) {
        return repository.findAll(clean(query), clean(department), clean(status));
    }

    public Employee findById(long id) {
        return repository.findById(id).orElseThrow(() -> new EmployeeNotFoundException(id));
    }

    public Employee create(EmployeeRequest request) {
        EmployeeRequest normalized = normalize(request);
        ensureEmailIsAvailable(normalized.email(), null);
        return repository.insert(normalized);
    }

    public Employee update(long id, EmployeeRequest request) {
        findById(id);
        EmployeeRequest normalized = normalize(request);
        ensureEmailIsAvailable(normalized.email(), id);
        return repository.update(id, normalized).orElseThrow(() -> new EmployeeNotFoundException(id));
    }

    public void delete(long id) {
        if (!repository.delete(id)) {
            throw new EmployeeNotFoundException(id);
        }
    }

    public DashboardStats dashboardStats() {
        return repository.dashboardStats();
    }

    private void ensureEmailIsAvailable(String email, Long exceptId) {
        if (repository.emailExists(email, exceptId)) {
            throw new DuplicateEmployeeEmailException();
        }
    }

    private static EmployeeRequest normalize(EmployeeRequest request) {
        return new EmployeeRequest(
                request.name().trim(),
                request.email().trim().toLowerCase(Locale.ROOT),
                request.phone().trim(),
                request.role().trim(),
                request.department().trim(),
                request.location().trim(),
                request.status(),
                request.hireDate().trim()
        );
    }

    private static String clean(String value) {
        return value == null ? "" : value.trim();
    }
}
