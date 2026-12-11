
<?php

// PHP BACKEND - AJAX REQUEST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    header("Content-Type: application/json");

    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data) || !isset($data["employees"]) ||
        !is_array($data["employees"]) ||
        count($data["employees"]) !== 5) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please submit exactly 5 employees."
        ]);

        exit;
    }

    $results = [];
    $usedIds = [];

    foreach ($data["employees"] as $emp) {

        $name = trim($emp["name"] ?? "");
        $id = trim($emp["id"] ?? "");

        $basic = $emp["basic"] ?? null;
        $otRate = $emp["otRate"] ?? null;
        $otHours = $emp["otHours"] ?? null;
        $allowance = $emp["allowance"] ?? null;

        // Input validation
        if (
            $name === "" ||
            $id === "" ||
            !is_numeric($basic) ||
            !is_numeric($otRate) ||
            !is_numeric($otHours) ||
            !is_numeric($allowance) ||
            $basic <= 0 ||
            $otRate < 0 ||
            $otHours < 0 ||
            $allowance < 0 ||
            !is_finite((float)$basic) ||
            !is_finite((float)$otRate) ||
            !is_finite((float)$otHours) ||
            !is_finite((float)$allowance)
        ) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Please enter valid employee details."
            ]);

            exit;
        }

        // Check duplicate Employee ID
        if (in_array($id, $usedIds, true)) {

            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Duplicate Employee ID: " . $id
            ]);

            exit;
        }

        $usedIds[] = $id;

        // Convert values
        $basic = (float)$basic;
        $otRate = (float)$otRate;
        $otHours = (float)$otHours;
        $allowance = (float)$allowance;

        // Calculate OT
        $otAmount = $otRate * $otHours;

        // Calculate Gross Salary
        $grossSalary = $basic + $otAmount + $allowance;

        // EPF / ETF eligible earnings
        // Assumption: Basic salary + eligible allowance.
        // OT is excluded from this calculation.
        $eligibleEarnings = $basic + $allowance;

        // Employee EPF - 8%
        $employeeEPF = $eligibleEarnings * 0.08;

        // Employer EPF - 12%
        $employerEPF = $eligibleEarnings * 0.12;

        // Employer ETF - 3%
        $employerETF = $eligibleEarnings * 0.03;

        // Net Salary
        $netSalary = $grossSalary - $employeeEPF;

        // Store employee results
        $results[] = [

            "name" => $name,
            "id" => $id,

            "basic" => $basic,
            "otRate" => $otRate,
            "otHours" => $otHours,
            "otAmount" => $otAmount,

            "allowance" => $allowance,

            "grossSalary" => $grossSalary,

            "employeeEPF" => $employeeEPF,
            "employerEPF" => $employerEPF,
            "employerETF" => $employerETF,

            "netSalary" => $netSalary
        ];
    }

    echo json_encode([
        "success" => true,
        "employees" => $results
    ]);

    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Employee Salary Calculator</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <!-- Page Heading -->
        <div class="text-center mb-4">

            <h2 class="fw-bold text-primary">
                Employee Salary Calculator
            </h2>

            <p class="text-muted">
                HR Department - Monthly Salary Management
            </p>

        </div>


        <!-- Employee Form -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white p-3">

                <h5 class="mb-0">
                    Employee Details (5 Employees)
                </h5>

            </div>

            <div class="card-body">

                <form id="salaryForm">

                    <div class="table-responsive">

                        <table class="table table-bordered align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>#</th>
                                    <th>Employee Name</th>
                                    <th>Employee ID</th>
                                    <th>Basic Salary</th>
                                    <th>OT Rate</th>
                                    <th>OT Hours</th>
                                    <th>Allowance</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php for ($i = 1; $i <= 5; $i++): ?>

                                <tr>

                                    <td>
                                        <?php echo $i; ?>
                                    </td>

                                    <td>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="name"
                                            placeholder="Employee Name"
                                            required>
                                    </td>

                                    <td>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="id"
                                            placeholder="EMP00<?php echo $i; ?>"
                                            required>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name="basic"
                                            placeholder="Basic"
                                            min="0.01"
                                            step="0.01"
                                            required>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name="otRate"
                                            placeholder="OT Rate"
                                            min="0"
                                            step="0.01"
                                            required>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name="otHours"
                                            placeholder="Hours"
                                            min="0"
                                            step="0.01"
                                            required>
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="form-control"
                                            name="allowance"
                                            placeholder="Allowance"
                                            min="0"
                                            step="0.01"
                                            required>
                                    </td>

                                </tr>

                                <?php endfor; ?>

                            </tbody>

                        </table>

                    </div>


                    <!-- Calculate Button -->
                    <div class="text-center mt-4">

                        <button
                            type="submit"
                            id="calculateBtn"
                            class="btn btn-primary btn-lg px-5">

                            Calculate Salary

                        </button>

                        <button
                            type="reset"
                            class="btn btn-outline-secondary btn-lg px-4">

                            Clear

                        </button>

                    </div>

                </form>

            </div>

        </div>


        <!-- Results Section -->
        <div id="resultSection" class="mt-5 d-none">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-success text-white p-3">

                    <h5 class="mb-0">
                        Employee Salary Report
                    </h5>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover text-center align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>Employee</th>
                                    <th>OT Amount</th>
                                    <th>Gross Salary</th>
                                    <th>Employee EPF (8%)</th>
                                    <th>Employer EPF (12%)</th>
                                    <th>Employer ETF (3%)</th>
                                    <th>Net Salary</th>
                                </tr>

                            </thead>

                            <tbody id="resultBody">

                            </tbody>

                        </table>

                    </div>


                    <!-- Grand Total -->
                    <div class="alert alert-success mt-3">

                        <h5 class="fw-bold">
                            Total Salary Summary
                        </h5>

                        <div id="summary"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <!-- AJAX + JavaScript -->
    <script>

        $(document).ready(function () {

            $("#salaryForm").on("submit", function (e) {

                e.preventDefault();

                let employees = [];

                // Get 5 employee records
                $("#salaryForm tbody tr").each(function () {

                    let row = $(this);

                    employees.push({

                        name: row.find('[name="name"]').val().trim(),

                        id: row.find('[name="id"]').val().trim(),

                        basic: row.find('[name="basic"]').val(),

                        otRate: row.find('[name="otRate"]').val(),

                        otHours: row.find('[name="otHours"]').val(),

                        allowance: row.find('[name="allowance"]').val()

                    });

                });


                // Client-side validation
                let valid = true;

                $("#salaryForm tbody tr").each(function () {

                    $(this).find("input").each(function () {

                        if (
                            !this.checkValidity() ||
                            $(this).val().trim() === ""
                        ) {

                            this.classList.add("is-invalid");

                            valid = false;

                        } else {

                            this.classList.remove("is-invalid");

                        }

                    });

                });


                if (!valid) {

                    alert("Please fill all employee details correctly.");

                    return;

                }


                // Disable button while processing
                $("#calculateBtn")
                    .prop("disabled", true)
                    .text("Calculating...");


                // AJAX Request to PHP
                $.ajax({

                    url: "index.php",

                    type: "POST",

                    contentType: "application/json",

                    data: JSON.stringify({
                        employees: employees
                    }),

                    dataType: "json",

                    success: function (response) {

                        if (response.success) {

                            displayResults(response.employees);

                        } else {

                            alert(response.message);

                        }

                    },

                    error: function (xhr) {

                        let message = "Something went wrong.";

                        if (xhr.responseJSON &&
                            xhr.responseJSON.message) {

                            message = xhr.responseJSON.message;

                        }

                        alert(message);

                    },

                    complete: function () {

                        $("#calculateBtn")
                            .prop("disabled", false)
                            .text("Calculate Salary");

                    }

                });

            });


            // Display PHP Results without page reload
            function displayResults(employees) {

                let html = "";

                let totalGross = 0;
                let totalEPF = 0;
                let totalEmployerEPF = 0;
                let totalETF = 0;
                let totalNet = 0;
                let totalOT = 0;

                employees.forEach(function (emp) {

                    html += `

                        <tr>

                            <td>
                                <strong>${escapeHTML(emp.name)}</strong>
                                <br>
                                <small>${escapeHTML(emp.id)}</small>
                            </td>

                            <td>${money(emp.otAmount)}</td>

                            <td class="fw-bold">
                                ${money(emp.grossSalary)}
                            </td>

                            <td class="text-danger">
                                ${money(emp.employeeEPF)}
                            </td>

                            <td>${money(emp.employerEPF)}</td>

                            <td>${money(emp.employerETF)}</td>

                            <td class="text-success fw-bold">
                                ${money(emp.netSalary)}
                            </td>

                        </tr>

                    `;

                    totalOT += Number(emp.otAmount);
                    totalGross += Number(emp.grossSalary);
                    totalEPF += Number(emp.employeeEPF);
                    totalEmployerEPF += Number(emp.employerEPF);
                    totalETF += Number(emp.employerETF);
                    totalNet += Number(emp.netSalary);

                });


                // Insert table rows
                $("#resultBody").html(html);


                // Display summary
                $("#summary").html(`

                    <p>
                        Total Employees:
                        <strong>${employees.length}</strong>
                    </p>

                    <p>
                        Total OT Amount:
                        <strong>${money(totalOT)}</strong>
                    </p>

                    <p>
                        Total Gross Salary:
                        <strong>${money(totalGross)}</strong>
                    </p>

                    <p>
                        Total Employee EPF:
                        <strong>${money(totalEPF)}</strong>
                    </p>

                    <p>
                        Total Employer EPF:
                        <strong>${money(totalEmployerEPF)}</strong>
                    </p>

                    <p>
                        Total Employer ETF:
                        <strong>${money(totalETF)}</strong>
                    </p>

                    <hr>

                    <h5 class="text-success fw-bold">
                        Total Net Salary:
                        ${money(totalNet)}
                    </h5>

                `);


                // Show results
                $("#resultSection").removeClass("d-none");

                // Scroll to result
                $("html, body").animate({

                    scrollTop: $("#resultSection").offset().top

                }, 500);

            }


            // Format currency
            function money(value) {

                return "Rs. " + Number(value).toLocaleString(
                    "en-US",
                    {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );

            }


            // Escape employee text before inserting into HTML
            function escapeHTML(value) {

                return String(value).replace(/[&<>"']/g, function (char) {

                    const entities = {
                        "&": "&amp;",
                        "<": "&lt;",
                        ">": "&gt;",
                        '"': "&quot;",
                        "'": "&#39;"
                    };

                    return entities[char];

                });

            }


            // Hide results when form is cleared
            $("#salaryForm").on("reset", function () {

                $("#resultSection").addClass("d-none");

                $("#salaryForm input").removeClass("is-invalid");

            });

        });

    </script>

</body>
</html>
