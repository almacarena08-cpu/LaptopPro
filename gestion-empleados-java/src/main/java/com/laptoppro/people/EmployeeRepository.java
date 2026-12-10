package com.laptoppro.people;

import java.sql.ResultSet;
import java.sql.SQLException;
import java.util.List;
import java.util.Optional;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.jdbc.core.RowMapper;
import org.springframework.stereotype.Repository;

@Repository
public class EmployeeRepository {
    private static final RowMapper<Employee> EMPLOYEE_MAPPER = EmployeeRepository::mapEmployee;

    private final JdbcTemplate jdbc;

    public EmployeeRepository(JdbcTemplate jdbc) {
        this.jdbc = jdbc;
    }

    public List<Employee> findAll(String query, String department, String status) {
        String search = "%" + query.trim().toLowerCase() + "%";
        return jdbc.query("""
                SELECT id, name, email, phone, role, department, location, status, hire_date
                FROM employees
                WHERE (? = '' OR lower(name) LIKE ? OR lower(email) LIKE ? OR lower(role) LIKE ?)
                  AND (? = '' OR department = ?)
                  AND (? = '' OR status = ?)
                ORDER BY CASE status WHEN 'ACTIVE' THEN 0 WHEN 'ON_LEAVE' THEN 1 ELSE 2 END, name COLLATE NOCASE
                """, EMPLOYEE_MAPPER,
                query.trim(), search, search, search,
                department, department,
                status, status);
    }

    public Optional<Employee> findById(long id) {
        return jdbc.query("""
                SELECT id, name, email, phone, role, department, location, status, hire_date
                FROM employees WHERE id = ?
                """, EMPLOYEE_MAPPER, id).stream().findFirst();
    }

    public boolean emailExists(String email, Long exceptId) {
        Integer matches = jdbc.queryForObject(
                "SELECT COUNT(*) FROM employees WHERE email = ? AND (? IS NULL OR id <> ?)",
                Integer.class, email, exceptId, exceptId
        );
        return matches != null && matches > 0;
    }

    public int count() {
        Integer count = jdbc.queryForObject("SELECT COUNT(*) FROM employees", Integer.class);
        return count == null ? 0 : count;
    }

    public Employee insert(EmployeeRequest employee) {
        Long id = jdbc.queryForObject("""
                INSERT INTO employees (name, email, phone, role, department, location, status, hire_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                RETURNING id
                """, Long.class,
                employee.name(), employee.email(), employee.phone(), employee.role(),
                employee.department(), employee.location(), employee.status(), employee.hireDate());
        return findById(id).orElseThrow();
    }

    public Optional<Employee> update(long id, EmployeeRequest employee) {
        int rows = jdbc.update("""
                UPDATE employees
                SET name = ?, email = ?, phone = ?, role = ?, department = ?, location = ?,
                    status = ?, hire_date = ?, updated_at = datetime('now')
                WHERE id = ?
                """, employee.name(), employee.email(), employee.phone(), employee.role(),
                employee.department(), employee.location(), employee.status(), employee.hireDate(), id);
        return rows == 0 ? Optional.empty() : findById(id);
    }

    public boolean delete(long id) {
        return jdbc.update("DELETE FROM employees WHERE id = ?", id) > 0;
    }

    public DashboardStats dashboardStats() {
        int[] totals = jdbc.queryForObject("""
                SELECT COUNT(*) AS total,
                       COALESCE(SUM(CASE WHEN status = 'ACTIVE' THEN 1 ELSE 0 END), 0) AS active,
                       COALESCE(SUM(CASE WHEN status = 'ON_LEAVE' THEN 1 ELSE 0 END), 0) AS on_leave,
                       COALESCE(SUM(CASE WHEN hire_date >= date('now', '-30 days') THEN 1 ELSE 0 END), 0) AS new_hires
                FROM employees
                """, (rs, rowNum) -> new int[] {
                rs.getInt("total"), rs.getInt("active"), rs.getInt("on_leave"), rs.getInt("new_hires")
        });
        List<DepartmentCount> departments = jdbc.query("""
                SELECT department, COUNT(*) AS employees
                FROM employees GROUP BY department ORDER BY employees DESC, department COLLATE NOCASE
                """, (rs, rowNum) -> new DepartmentCount(rs.getString("department"), rs.getInt("employees")));
        return new DashboardStats(totals[0], totals[1], totals[2], totals[3], departments.size(), departments);
    }

    private static Employee mapEmployee(ResultSet rs, int rowNum) throws SQLException {
        return new Employee(
                rs.getLong("id"),
                rs.getString("name"),
                rs.getString("email"),
                rs.getString("phone"),
                rs.getString("role"),
                rs.getString("department"),
                rs.getString("location"),
                rs.getString("status"),
                rs.getString("hire_date")
        );
    }
}
