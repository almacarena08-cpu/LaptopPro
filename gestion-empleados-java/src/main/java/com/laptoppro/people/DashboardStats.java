package com.laptoppro.people;

import java.util.List;

public record DashboardStats(
        int total,
        int active,
        int onLeave,
        int newHires,
        int departmentCount,
        List<DepartmentCount> departments
) {
}
