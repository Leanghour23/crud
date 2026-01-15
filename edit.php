<?php
    include 'connection.php';
    $id = $_GET['id'];
    $select = mysqli_query($conn, "SELECT * FROM tbl_withphp WHERE id='$id'");
    $row = mysqli_fetch_assoc($select);
?>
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

        <form action="update.php" method="post">
            <div class="mb-2">
                <label class="form-label">Employee Name</label>
                <input name="name" type="text" class="form-control" placeholder="Employee name..." value="<?php echo $row['name']; ?>">
            </div>

            <div class="mb-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="" disabled selected>-- other --</option>
                    <option value="male" <?php if ($row['gender'] == 'male') echo 'selected'; ?>>Male</option>
                    <option value="female" <?php if ($row['gender'] == 'female') echo 'selected'; ?>>Female</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label">Email</label>
                <input name="email" type="email" value="<?php echo $row['email'] ?>" class="form-control" placeholder="Email...">
            </div>

            <div class="mb-2">
                <label class="form-label">Employee Position</label>
                <select name="position" class="form-select" name="position" id="position" required>
                    <option 
                    value="" disabled selected>-- Position --</option>
                    <option 
                    value="manager" <?php if ($row['position'] == 'manager') echo 'selected'; ?>>Manager</option>
                    <option 
                    value="assistant_manager" <?php if ($row['position'] == 'assistant_manager') echo 'selected'; ?>>Assistant Manager</option>
                    <option 
                    value="hr" <?php if ($row['position'] == 'hr') echo 'selected'; ?>>HR Officer</option>
                    <option 
                    value="accountant" <?php if ($row['position'] == 'accountant') echo 'selected'; ?>>Accountant</option>
                    <option 
                    value="developer" <?php if ($row['position'] == 'developer') echo 'selected'; ?>>Software Developer</option>
                    <option 
                    value="designer" <?php if ($row['position'] == 'designer') echo 'selected'; ?>>UI/UX Designer</option>
                    <option 
                    value="marketing" <?php if ($row['position'] == 'marketing') echo 'selected'; ?>>Marketing Officer</option>
                    <option 
                    value="sales" <?php if ($row['position'] == 'sales') echo 'selected'; ?>>Sales Executive</option>
                    <option 
                    value="support" <?php if ($row['position'] == 'support') echo 'selected'; ?>>Customer Support</option>
                    <option 
                    value="intern" <?php if ($row['position'] == 'intern') echo 'selected'; ?>>Intern</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label">Salary</label>
                <input name="salary" value="<?php echo $row['salary'] ?>" type="number" class="form-control" placeholder="salary...">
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