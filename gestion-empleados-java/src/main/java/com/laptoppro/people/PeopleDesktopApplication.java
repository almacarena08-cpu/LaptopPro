package com.laptoppro.people;

import java.time.LocalDate;
import java.time.format.DateTimeFormatter;
import java.time.format.DateTimeParseException;
import java.util.Comparator;
import java.util.List;
import java.util.Locale;
import java.util.function.Function;
import javafx.application.Application;
import javafx.beans.property.ReadOnlyObjectWrapper;
import javafx.beans.property.ReadOnlyStringWrapper;
import javafx.collections.FXCollections;
import javafx.geometry.Insets;
import javafx.geometry.Pos;
import javafx.scene.Node;
import javafx.scene.Scene;
import javafx.scene.chart.BarChart;
import javafx.scene.chart.CategoryAxis;
import javafx.scene.chart.NumberAxis;
import javafx.scene.chart.PieChart;
import javafx.scene.chart.XYChart;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.control.ComboBox;
import javafx.scene.control.ContentDisplay;
import javafx.scene.control.DatePicker;
import javafx.scene.control.Label;
import javafx.scene.control.ScrollPane;
import javafx.scene.control.Separator;
import javafx.scene.control.TableCell;
import javafx.scene.control.TableColumn;
import javafx.scene.control.TableView;
import javafx.scene.control.TextField;
import javafx.scene.control.ToggleButton;
import javafx.scene.control.ToggleGroup;
import javafx.scene.layout.BorderPane;
import javafx.scene.layout.ColumnConstraints;
import javafx.scene.layout.GridPane;
import javafx.scene.layout.HBox;
import javafx.scene.layout.Priority;
import javafx.scene.layout.Region;
import javafx.scene.layout.StackPane;
import javafx.scene.layout.VBox;
import javafx.stage.Modality;
import javafx.stage.Stage;
import org.springframework.boot.WebApplicationType;
import org.springframework.boot.builder.SpringApplicationBuilder;
import org.springframework.context.ConfigurableApplicationContext;

public class PeopleDesktopApplication extends Application {
    private static final Locale SPANISH = Locale.forLanguageTag("es-AR");
    private static final DateTimeFormatter DISPLAY_DATE = DateTimeFormatter.ofPattern("dd MMM yyyy", SPANISH);

    private ConfigurableApplicationContext springContext;
    private EmployeeService employeeService;
    private Stage primaryStage;
    private StackPane contentArea;
    private Label pageTitle;
    private Label pageSubtitle;
    private Button newEmployeeButton;
    private final ToggleGroup navigationGroup = new ToggleGroup();
    private final java.util.Map<String, ToggleButton> navigationButtons = new java.util.LinkedHashMap<>();
    private String activeView = "dashboard";

    @Override
    public void init() {
        springContext = new SpringApplicationBuilder(PeopleApplication.class)
                .web(WebApplicationType.NONE)
                .headless(false)
                .run();
        employeeService = springContext.getBean(EmployeeService.class);
    }

    @Override
    public void start(Stage stage) {
        primaryStage = stage;

        BorderPane shell = new BorderPane();
        shell.getStyleClass().add("app-shell");
        shell.setLeft(createSidebar());
        shell.setTop(createTopbar());
        contentArea = new StackPane();
        contentArea.getStyleClass().add("content-area");
        shell.setCenter(contentArea);

        Scene scene = new Scene(shell, 1280, 820);
        scene.getStylesheets().add(getClass().getResource("/desktop.css").toExternalForm());
        stage.setTitle("Nexo People | Gestión de equipo");
        stage.setMinWidth(1080);
        stage.setMinHeight(700);
        stage.setScene(scene);
        showView("dashboard");
        stage.show();
    }

    @Override
    public void stop() {
        if (springContext != null) {
            springContext.close();
        }
    }

    public static void main(String[] args) {
        Application.launch(PeopleDesktopApplication.class, args);
    }

    private Node createSidebar() {
        VBox sidebar = new VBox(26);
        sidebar.getStyleClass().add("sidebar");
        sidebar.setPrefWidth(252);
        sidebar.setMinWidth(252);

        HBox brand = new HBox(12);
        brand.setAlignment(Pos.CENTER_LEFT);
        Label mark = new Label("N");
        mark.getStyleClass().add("brand-mark");
        Label brandName = new Label("NEXO PEOPLE");
        brandName.getStyleClass().add("brand-title");
        Label brandCaption = new Label("Gestión de equipo");
        brandCaption.getStyleClass().add("brand-caption");
        VBox brandCopy = new VBox(3, brandName, brandCaption);
        brandCopy.getStyleClass().add("brand-copy");
        brand.getChildren().addAll(mark, brandCopy);

        Label section = new Label("ESPACIO DE TRABAJO");
        section.getStyleClass().add("sidebar-section-label");

        VBox menu = new VBox(7);
        menu.getChildren().addAll(
                navigationButton("dashboard", "⌂", "Resumen"),
                navigationButton("employees", "▦", "Equipo"),
                navigationButton("reports", "▤", "Informes")
        );

        Region spacer = new Region();
        VBox.setVgrow(spacer, Priority.ALWAYS);
        VBox localStatus = new VBox(9);
        localStatus.getStyleClass().add("local-status");
        Separator separator = new Separator();
        Label localTitle = new Label("DATOS LOCALES");
        localTitle.getStyleClass().add("local-status-title");
        Label localCaption = new Label("Guardados en esta computadora");
        localCaption.getStyleClass().add("local-status-caption");
        localStatus.getChildren().addAll(separator, localTitle, localCaption);

        sidebar.getChildren().addAll(brand, section, menu, spacer, localStatus);
        return sidebar;
    }

    private ToggleButton navigationButton(String key, String iconText, String text) {
        Label icon = new Label(iconText);
        icon.getStyleClass().add("nav-icon");
        ToggleButton button = new ToggleButton(text, icon);
        button.setToggleGroup(navigationGroup);
        button.setMaxWidth(Double.MAX_VALUE);
        button.setAlignment(Pos.CENTER_LEFT);
        button.getStyleClass().add("nav-item");
        button.setOnAction(event -> showView(key));
        navigationButtons.put(key, button);
        return button;
    }

    private Node createTopbar() {
        HBox topbar = new HBox(14);
        topbar.getStyleClass().add("topbar");
        topbar.setAlignment(Pos.CENTER_LEFT);

        VBox heading = new VBox(3);
        pageTitle = new Label();
        pageTitle.getStyleClass().add("topbar-title");
        pageSubtitle = new Label();
        pageSubtitle.getStyleClass().add("topbar-subtitle");
        heading.getChildren().addAll(pageTitle, pageSubtitle);

        Region spacer = new Region();
        HBox.setHgrow(spacer, Priority.ALWAYS);
        Label localBadge = new Label("●  APLICACIÓN DE ESCRITORIO");
        localBadge.getStyleClass().add("local-badge");
        newEmployeeButton = new Button("＋  Nueva persona");
        newEmployeeButton.getStyleClass().add("primary-button");
        newEmployeeButton.setOnAction(event -> openEmployeeForm(null));
        topbar.getChildren().addAll(heading, spacer, localBadge, newEmployeeButton);
        return topbar;
    }

    private void showView(String view) {
        activeView = view;
        ToggleButton selected = navigationButtons.get(view);
        if (selected != null) {
            selected.setSelected(true);
        }

        Node page;
        switch (view) {
            case "employees" -> {
                pageTitle.setText("Equipo");
                pageSubtitle.setText("Personas, roles y datos de contacto");
                page = employeesView();
            }
            case "reports" -> {
                pageTitle.setText("Informes");
                pageSubtitle.setText("Una mirada al estado actual del equipo");
                page = reportsView();
            }
            default -> {
                pageTitle.setText("Resumen");
                pageSubtitle.setText("Así está compuesto tu equipo");
                page = dashboardView();
            }
        }

        ScrollPane scroll = new ScrollPane(page);
        scroll.setFitToWidth(true);
        scroll.getStyleClass().add("page-scroll");
        scroll.setHbarPolicy(ScrollPane.ScrollBarPolicy.NEVER);
        contentArea.getChildren().setAll(scroll);
    }

    private Node dashboardView() {
        DashboardStats stats = employeeService.dashboardStats();
        VBox page = pageContent();
        page.getChildren().addAll(
                sectionHeading("Tu equipo, de un vistazo", "Indicadores principales y movimientos recientes."),
                metricCards(stats),
                dashboardPanels(stats)
        );
        return page;
    }

    private Node metricCards(DashboardStats stats) {
        HBox cards = new HBox(14,
                metricCard("PERSONAS", String.valueOf(stats.total()), "Registradas en el equipo", "metric-blue"),
                metricCard("ACTIVAS", String.valueOf(stats.active()), "Disponibles actualmente", "metric-green"),
                metricCard("DE LICENCIA", String.valueOf(stats.onLeave()), "Con licencia cargada", "metric-amber"),
                metricCard("DEPARTAMENTOS", String.valueOf(stats.departmentCount()), "Áreas con personas", "metric-violet")
        );
        for (Node card : cards.getChildren()) {
            HBox.setHgrow(card, Priority.ALWAYS);
        }
        return cards;
    }

    private Node dashboardPanels(DashboardStats stats) {
        HBox panels = new HBox(16);
        VBox departments = panel("Personas por departamento", "Distribución de las áreas", departmentChart(stats.departments()));
        VBox recent = panel("Ingresos recientes", "Personas incorporadas al equipo", recentEmployees());
        HBox.setHgrow(departments, Priority.ALWAYS);
        HBox.setHgrow(recent, Priority.ALWAYS);
        departments.setPrefWidth(620);
        recent.setPrefWidth(400);
        panels.getChildren().addAll(departments, recent);
        return panels;
    }

    private Node recentEmployees() {
        List<Employee> recent = employeeService.findAll("", "", "").stream()
                .sorted(Comparator.comparing(Employee::hireDate).reversed())
                .limit(5)
                .toList();
        VBox list = new VBox(12);
        list.getStyleClass().add("recent-list");
        if (recent.isEmpty()) {
            list.getChildren().add(new Label("Todavía no hay personas registradas."));
        }
        for (Employee employee : recent) {
            HBox row = new HBox(10);
            row.setAlignment(Pos.CENTER_LEFT);
            Label initials = new Label(initials(employee.name()));
            initials.getStyleClass().add("avatar");
            Label name = new Label(employee.name());
            name.getStyleClass().add("recent-person-name");
            Label role = new Label(employee.role());
            role.getStyleClass().add("recent-person-role");
            VBox person = new VBox(3, name, role);
            person.getStyleClass().add("recent-person");
            Region spacer = new Region();
            HBox.setHgrow(spacer, Priority.ALWAYS);
            Label date = new Label(formatDate(employee.hireDate()));
            date.getStyleClass().add("recent-date");
            row.getChildren().addAll(initials, person, spacer, date);
            list.getChildren().add(row);
        }
        return list;
    }

    private Node employeesView() {
        VBox page = pageContent();
        HBox intro = sectionHeading("Personas del equipo", "Buscá, filtrá y administrá los datos de cada persona.");

        TextField search = new TextField();
        search.setPromptText("Buscar por nombre, correo o puesto");
        search.getStyleClass().add("search-field");
        search.setPrefWidth(320);

        ComboBox<String> departmentFilter = new ComboBox<>();
        departmentFilter.setPromptText("Departamento");
        departmentFilter.getItems().add("Todos los departamentos");
        employeeService.findAll("", "", "").stream().map(Employee::department).distinct().sorted().forEach(departmentFilter.getItems()::add);
        departmentFilter.setValue("Todos los departamentos");
        departmentFilter.setPrefWidth(210);

        ComboBox<String> statusFilter = new ComboBox<>(FXCollections.observableArrayList(
                "Todos los estados", "Activo", "De licencia", "Inactivo"
        ));
        statusFilter.setValue("Todos los estados");
        statusFilter.setPrefWidth(170);

        HBox filters = new HBox(10, search, departmentFilter, statusFilter);
        filters.setAlignment(Pos.CENTER_LEFT);
        filters.getStyleClass().add("filter-row");

        TableView<Employee> table = new TableView<>();
        table.getStyleClass().add("employee-table");
        table.setColumnResizePolicy(TableView.CONSTRAINED_RESIZE_POLICY);
        table.setPlaceholder(new Label("No encontramos personas con esos filtros."));
        table.setFixedCellSize(58);
        table.getColumns().addAll(
                textColumn("PERSONA", Employee::name, 155),
                textColumn("CORREO", Employee::email, 180),
                textColumn("PUESTO", Employee::role, 145),
                textColumn("DEPARTAMENTO", Employee::department, 125),
                textColumn("UBICACIÓN", Employee::location, 105),
                statusColumn(),
                actionsColumn()
        );

        Label count = new Label();
        count.getStyleClass().add("result-count");
        Runnable refresh = () -> {
            String department = "Todos los departamentos".equals(departmentFilter.getValue()) ? "" : departmentFilter.getValue();
            String status = statusCode(statusFilter.getValue());
            List<Employee> employees = employeeService.findAll(search.getText(), department, status);
            table.setItems(FXCollections.observableArrayList(employees));
            count.setText(employees.size() + (employees.size() == 1 ? " persona" : " personas"));
        };
        search.textProperty().addListener((observable, oldValue, newValue) -> refresh.run());
        departmentFilter.setOnAction(event -> refresh.run());
        statusFilter.setOnAction(event -> refresh.run());
        refresh.run();

        VBox tablePanel = new VBox(8, count, table);
        tablePanel.getStyleClass().add("table-panel");
        VBox.setVgrow(table, Priority.ALWAYS);
        page.getChildren().addAll(intro, filters, tablePanel);
        VBox.setVgrow(tablePanel, Priority.ALWAYS);
        return page;
    }

    private TableColumn<Employee, String> textColumn(String title, Function<Employee, String> value, double width) {
        TableColumn<Employee, String> column = new TableColumn<>(title);
        column.setCellValueFactory(cell -> new ReadOnlyStringWrapper(value.apply(cell.getValue())));
        column.setPrefWidth(width);
        return column;
    }

    private TableColumn<Employee, String> statusColumn() {
        TableColumn<Employee, String> column = new TableColumn<>("ESTADO");
        column.setCellValueFactory(cell -> new ReadOnlyStringWrapper(cell.getValue().status()));
        column.setPrefWidth(112);
        column.setCellFactory(ignored -> new TableCell<>() {
            @Override
            protected void updateItem(String status, boolean empty) {
                super.updateItem(status, empty);
                if (empty || status == null) {
                    setGraphic(null);
                    return;
                }
                Label badge = new Label(statusLabel(status));
                badge.getStyleClass().addAll("status-pill", statusClass(status));
                setGraphic(badge);
                setContentDisplay(ContentDisplay.GRAPHIC_ONLY);
            }
        });
        return column;
    }

    private TableColumn<Employee, Employee> actionsColumn() {
        TableColumn<Employee, Employee> column = new TableColumn<>("");
        column.setCellValueFactory(cell -> new ReadOnlyObjectWrapper<>(cell.getValue()));
        column.setPrefWidth(132);
        column.setSortable(false);
        column.setCellFactory(ignored -> new TableCell<>() {
            private final Button edit = new Button("Editar");
            private final Button delete = new Button("Borrar");
            private final HBox actions = new HBox(6, edit, delete);

            {
                edit.getStyleClass().add("table-action");
                delete.getStyleClass().addAll("table-action", "delete-action");
                actions.setAlignment(Pos.CENTER_RIGHT);
                edit.setOnAction(event -> openEmployeeForm(getTableView().getItems().get(getIndex())));
                delete.setOnAction(event -> confirmDelete(getTableView().getItems().get(getIndex())));
            }

            @Override
            protected void updateItem(Employee employee, boolean empty) {
                super.updateItem(employee, empty);
                setGraphic(empty || employee == null ? null : actions);
            }
        });
        return column;
    }

    private Node reportsView() {
        DashboardStats stats = employeeService.dashboardStats();
        VBox page = pageContent();
        page.getChildren().add(sectionHeading("Composición del equipo", "Indicadores de actividad y distribución por departamento."));
        page.getChildren().add(metricCards(stats));

        HBox charts = new HBox(16,
                panel("Personas por departamento", "Cantidad de integrantes en cada área", departmentChart(stats.departments())),
                panel("Estado del equipo", "Disponibilidad de las personas registradas", statusChart(stats))
        );
        for (Node chart : charts.getChildren()) {
            HBox.setHgrow(chart, Priority.ALWAYS);
        }
        page.getChildren().add(charts);
        return page;
    }

    private Node departmentChart(List<DepartmentCount> departments) {
        CategoryAxis xAxis = new CategoryAxis();
        xAxis.setLabel("");
        NumberAxis yAxis = new NumberAxis();
        yAxis.setLabel("");
        yAxis.setForceZeroInRange(true);
        yAxis.setMinorTickVisible(false);
        BarChart<String, Number> chart = new BarChart<>(xAxis, yAxis);
        chart.getStyleClass().add("department-chart");
        chart.setLegendVisible(false);
        chart.setAnimated(false);
        chart.setCategoryGap(22);
        chart.setBarGap(7);
        chart.setMinHeight(280);
        chart.setPrefHeight(320);

        XYChart.Series<String, Number> series = new XYChart.Series<>();
        departments.forEach(department -> series.getData().add(new XYChart.Data<>(department.department(), department.employees())));
        chart.getData().add(series);
        return chart;
    }

    private Node statusChart(DashboardStats stats) {
        int inactive = Math.max(0, stats.total() - stats.active() - stats.onLeave());
        PieChart chart = new PieChart(FXCollections.observableArrayList(
                new PieChart.Data("Activos", stats.active()),
                new PieChart.Data("De licencia", stats.onLeave()),
                new PieChart.Data("Inactivos", inactive)
        ));
        chart.getStyleClass().add("status-chart");
        chart.setMinHeight(280);
        chart.setPrefHeight(320);
        chart.setLabelsVisible(true);
        chart.setLegendVisible(true);
        return chart;
    }

    private VBox metricCard(String labelText, String valueText, String noteText, String colorClass) {
        VBox card = new VBox(10);
        card.getStyleClass().addAll("metric-card", colorClass);
        Label label = new Label(labelText);
        label.getStyleClass().add("metric-label");
        Label value = new Label(valueText);
        value.getStyleClass().add("metric-value");
        Label note = new Label(noteText);
        note.getStyleClass().add("metric-note");
        card.getChildren().addAll(label, value, note);
        return card;
    }

    private VBox panel(String title, String description, Node content) {
        VBox panel = new VBox(7);
        panel.getStyleClass().add("panel-card");
        Label heading = new Label(title);
        heading.getStyleClass().add("panel-title");
        Label caption = new Label(description);
        caption.getStyleClass().add("panel-caption");
        VBox.setVgrow(content, Priority.ALWAYS);
        panel.getChildren().addAll(heading, caption, content);
        return panel;
    }

    private HBox sectionHeading(String title, String description) {
        HBox heading = new HBox();
        Label headingTitle = new Label(title);
        headingTitle.getStyleClass().add("section-title");
        Label headingCaption = new Label(description);
        headingCaption.getStyleClass().add("section-caption");
        VBox copy = new VBox(4, headingTitle, headingCaption);
        copy.getStyleClass().add("section-heading");
        heading.getChildren().add(copy);
        return heading;
    }

    private VBox pageContent() {
        VBox page = new VBox(19);
        page.getStyleClass().add("page-content");
        return page;
    }

    private void openEmployeeForm(Employee employee) {
        boolean editing = employee != null;
        Stage dialog = new Stage();
        dialog.initOwner(primaryStage);
        dialog.initModality(Modality.APPLICATION_MODAL);
        dialog.setTitle(editing ? "Editar persona" : "Nueva persona");
        dialog.setResizable(false);

        VBox content = new VBox(14);
        content.getStyleClass().add("form-content");
        content.setPadding(new Insets(24));
        Label title = new Label(editing ? "Actualizar datos" : "Sumar una persona al equipo");
        title.getStyleClass().add("form-title");
        Label intro = new Label("Completá la información de contacto y del puesto.");
        intro.getStyleClass().add("form-intro");

        TextField name = formField("Nombre y apellido", employee == null ? "" : employee.name());
        TextField email = formField("nombre@empresa.com", employee == null ? "" : employee.email());
        TextField phone = formField("Teléfono", employee == null ? "" : employee.phone());
        TextField role = formField("Puesto", employee == null ? "" : employee.role());
        ComboBox<String> department = new ComboBox<>();
        department.setEditable(true);
        employeeService.findAll("", "", "").stream().map(Employee::department).distinct().sorted().forEach(department.getItems()::add);
        department.setPromptText("Departamento");
        department.setMaxWidth(Double.MAX_VALUE);
        if (employee != null && !department.getItems().contains(employee.department())) {
            department.getItems().add(employee.department());
        }
        TextField location = formField("Ciudad", employee == null ? "" : employee.location());
        ComboBox<String> status = new ComboBox<>(FXCollections.observableArrayList("Activo", "De licencia", "Inactivo"));
        status.setMaxWidth(Double.MAX_VALUE);
        status.setValue(employee == null ? "Activo" : statusLabel(employee.status()));
        DatePicker hireDate = new DatePicker(employee == null ? LocalDate.now() : parseDate(employee.hireDate()));
        hireDate.setMaxWidth(Double.MAX_VALUE);

        GridPane fields = new GridPane();
        fields.setHgap(12);
        fields.setVgap(11);
        ColumnConstraints col1 = new ColumnConstraints();
        col1.setPercentWidth(50);
        col1.setHgrow(Priority.ALWAYS);
        ColumnConstraints col2 = new ColumnConstraints();
        col2.setPercentWidth(50);
        col2.setHgrow(Priority.ALWAYS);
        fields.getColumnConstraints().addAll(col1, col2);
        addFormField(fields, "NOMBRE COMPLETO", name, 0, 0);
        addFormField(fields, "CORREO ELECTRÓNICO", email, 1, 0);
        addFormField(fields, "TELÉFONO", phone, 0, 1);
        addFormField(fields, "PUESTO", role, 1, 1);
        addFormField(fields, "DEPARTAMENTO", department, 0, 2);
        addFormField(fields, "UBICACIÓN", location, 1, 2);
        addFormField(fields, "ESTADO", status, 0, 3);
        addFormField(fields, "FECHA DE INGRESO", hireDate, 1, 3);

        Label error = new Label();
        error.getStyleClass().add("form-error");
        error.setWrapText(true);

        Button cancel = new Button("Cancelar");
        cancel.getStyleClass().add("secondary-button");
        cancel.setOnAction(event -> dialog.close());
        Button save = new Button(editing ? "Guardar cambios" : "Agregar persona");
        save.getStyleClass().add("primary-button");
        save.setDefaultButton(true);
        save.setOnAction(event -> {
            String departmentValue = department.isEditable() ? department.getEditor().getText() : department.getValue();
            if (name.getText().isBlank() || email.getText().isBlank() || phone.getText().isBlank()
                    || role.getText().isBlank() || departmentValue == null || departmentValue.isBlank()
                    || location.getText().isBlank() || hireDate.getValue() == null) {
                error.setText("Completá todos los campos para guardar.");
                return;
            }
            if (!email.getText().contains("@")) {
                error.setText("Ingresá un correo electrónico válido.");
                return;
            }
            EmployeeRequest request = new EmployeeRequest(
                    name.getText(), email.getText(), phone.getText(), role.getText(), departmentValue,
                    location.getText(), statusCode(status.getValue()), hireDate.getValue().toString()
            );
            try {
                if (editing) {
                    employeeService.update(employee.id(), request);
                } else {
                    employeeService.create(request);
                }
                dialog.close();
                showView(activeView);
            } catch (RuntimeException exception) {
                error.setText(messageFor(exception));
            }
        });

        HBox actions = new HBox(9, cancel, save);
        actions.setAlignment(Pos.CENTER_RIGHT);
        content.getChildren().addAll(title, intro, fields, error, actions);

        Scene scene = new Scene(content, 660, 590);
        scene.getStylesheets().add(getClass().getResource("/desktop.css").toExternalForm());
        dialog.setScene(scene);
        dialog.showAndWait();
    }

    private TextField formField(String prompt, String value) {
        TextField field = new TextField(value);
        field.setPromptText(prompt);
        field.setMaxWidth(Double.MAX_VALUE);
        return field;
    }

    private void addFormField(GridPane grid, String labelText, Node field, int column, int row) {
        VBox wrapper = new VBox(5);
        Label label = new Label(labelText);
        label.getStyleClass().add("form-label");
        wrapper.getChildren().addAll(label, field);
        grid.add(wrapper, column, row);
    }

    private void confirmDelete(Employee employee) {
        Alert confirmation = new Alert(Alert.AlertType.CONFIRMATION);
        confirmation.initOwner(primaryStage);
        confirmation.setTitle("Quitar persona");
        confirmation.setHeaderText("¿Querés borrar a " + employee.name() + "?");
        confirmation.setContentText("Esta acción quitará su ficha del equipo.");
        confirmation.getButtonTypes().setAll(
                new javafx.scene.control.ButtonType("Cancelar", javafx.scene.control.ButtonBar.ButtonData.CANCEL_CLOSE),
                new javafx.scene.control.ButtonType("Borrar", javafx.scene.control.ButtonBar.ButtonData.OK_DONE)
        );
        confirmation.showAndWait().ifPresent(result -> {
            if ("Borrar".equals(result.getText())) {
                try {
                    employeeService.delete(employee.id());
                    showView(activeView);
                } catch (RuntimeException exception) {
                    showError("No se pudo borrar a la persona", messageFor(exception));
                }
            }
        });
    }

    private void showError(String title, String message) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.initOwner(primaryStage);
        alert.setTitle(title);
        alert.setHeaderText(title);
        alert.setContentText(message);
        alert.showAndWait();
    }

    private static String messageFor(RuntimeException exception) {
        String message = exception.getMessage();
        return message == null || message.isBlank() ? "No se pudo guardar la información." : message;
    }

    private static String statusLabel(String status) {
        return switch (status) {
            case "ACTIVE" -> "Activo";
            case "ON_LEAVE" -> "De licencia";
            default -> "Inactivo";
        };
    }

    private static String statusCode(String label) {
        if (label == null || "Todos los estados".equals(label)) {
            return "";
        }
        return switch (label) {
            case "Activo" -> "ACTIVE";
            case "De licencia" -> "ON_LEAVE";
            case "Inactivo" -> "INACTIVE";
            default -> "";
        };
    }

    private static String statusClass(String status) {
        return switch (status) {
            case "ACTIVE" -> "status-active";
            case "ON_LEAVE" -> "status-leave";
            default -> "status-inactive";
        };
    }

    private static String initials(String name) {
        return java.util.Arrays.stream(name.trim().split("\\s+"))
                .limit(2)
                .map(part -> part.substring(0, 1).toUpperCase(SPANISH))
                .reduce("", String::concat);
    }

    private static String formatDate(String value) {
        try {
            return LocalDate.parse(value).format(DISPLAY_DATE);
        } catch (DateTimeParseException exception) {
            return value;
        }
    }

    private static LocalDate parseDate(String value) {
        try {
            return LocalDate.parse(value);
        } catch (DateTimeParseException exception) {
            return LocalDate.now();
        }
    }
}
