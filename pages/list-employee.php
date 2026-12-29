
<?php
global $wpdb;

$employee = $wpdb->get_results(
    "SELECT * FROM {$wpdb->prefix}ems_form_data"
,ARRAY_A);

// echo "<pre>";
// print_r($employee);
// echo "</pre>";
?>

    <div class="container">
        <div class="row">
            <div class="col-sm-10">
                <h2>List Employee</h2>
                <div class="panel panel-primary">
                    <div class="panel-heading">List Employee</div>
                    <div class="panel-body">
                        <table class="table" id="tbl-employee">
                            <thead>
                                <tr>
                                    <th>#ID</th>
                                    <th>#Name</th>
                                    <th>#Email</th>
                                    <th>#Gender</th>
                                    <th>#Designation</th>
                                    <th>#Action</th>
                                </tr>
                            </thead>
                            <tbody>
                               <?php
                                    if (count($employee) > 0) {
                                        foreach ($employee as $emp) {
                                            ?>
                                            <tr>
                                                <td><?php echo $emp['id']; ?></td>
                                                <td><?php echo $emp['name']; ?></td>
                                                <td><?php echo $emp['email']; ?></td>
                                               <td><?php echo ucfirst($emp['gender']); ?></td>
                                                <td><?php echo $emp['designation']; ?></td>
                                                <td>
                                                    <a href="admin.php?page=employee-system&action=edit&empId=<?php echo $emp['id']; ?>" class="btn btn-warning">Edit</a>
                                                    <a href="admin.php?page=list-employee&action=delete&empId=<?php echo $emp['id']; ?>" class="btn btn-danger">Delete</a>
                                                    <a href="admin.php?page=employee-system&action=view&empId=<?php echo $emp['id']; ?>" class="btn btn-info">View</a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>No Employee Found</td></tr>";
                                    }
                                ?>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


