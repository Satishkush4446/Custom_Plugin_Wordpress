
<!DOCTYPE html>
<html lang="en">
<head>
    <title>List Employee</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- jQuery DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/v/dt/dt-3.1.8/datatables.min.css">
</head>
<body>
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
                                <tr>
                                    <td>1</td>
                                    <td>sample user</td>
                                    <td>john@example.com</td>
                                    <td>male</td>
                                    <td>php developer</td>
                                    <td>
                                        <a href="javascript:void(0)" class="btn btn-warning">Edit</a>
                                        <a href="javascript:void(0)" class="btn btn-danger">Delete</a>
                                        <a href="javascript:void(0)" class="btn btn-info">View</a>
                                    </td>
                                    
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Bootstrap JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <!-- jQuery DataTables JavaScript -->
    <script src="https://cdn.datatables.net/v/dt/dt-3.1.8/datatables.min.js"></script>

    <script>
        $(function () {
            // List employee data table
            new DataTable('#tbl-employee');
        });
    </script>
</body>
</html>
