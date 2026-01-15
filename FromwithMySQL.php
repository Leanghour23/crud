<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body p-4>
    <div class="container w-50 mt-4 p-5 shadow rounded-2">
        <h2 class="text-center">Form</h2>

        <form action="insert.php" method="post">
            <div class="mb-2">
                <label class="form-label">Employee Name</label>
                <input name="name" type="text" class="form-control" placeholder="Employee name...">
            </div>

            <div class="mb-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="" disabled selected>-- other --</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" placeholder="Email...">
            </div>

            <div class="mb-2">
                <label class="form-label">Employee Position</label>
                <select name="position" class="form-select" name="position" id="position" required>
                    <option value="" disabled selected>-- Position --</option>
                    <option value="manager">Manager</option>
                    <option value="assistant_manager">Assistant Manager</option>
                    <option value="hr">HR Officer</option>
                    <option value="accountant">Accountant</option>
                    <option value="developer">Software Developer</option>
                    <option value="designer">UI/UX Designer</option>
                    <option value="marketing">Marketing Officer</option>
                    <option value="sales">Sales Executive</option>
                    <option value="support">Customer Support</option>
                    <option value="intern">Intern</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label">Salary</label>
                <input name="salary" type="number" class="form-control" placeholder="salary...">
            </div>

            <div class="d-flex justify-content-between">
                <button name="btnSubmit" class="btn btn-success">Submit</button>
                <a href="tablewithMySQL.php" class="btn btn-secondary float-end">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</body>

</html>