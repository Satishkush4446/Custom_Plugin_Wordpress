
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Add Employee</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
        href="<?php echo EMS_PLUGIN_URL?>css/bootstrap.min.css">

    
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-sm-8">

                <h2>Add Employee</h2>
                <!-- /* just for knowledge*/ -->
                <!-- <img src="<?php echo EMS_PLUGIN_URL?>/images/palaceholder.jpg" alt="placeholder" width="150px" height="150px" style="border-radius: 50%; object-fit: cover;"> -->

                <div class="panel panel-primary">

                    <div class="panel-heading">
                        Add Employee
                    </div>

                    <div class="panel-body">

                        <form action="/action_page.php">

                            <div class="form-group">
                                <label for="name">Name:</label>
                                <input type="text"
                                    class="form-control"
                                    id="name"
                                    placeholder="Enter name"
                                    name="name">
                            </div>

                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email"
                                    class="form-control"
                                    id="email"
                                    placeholder="Enter email"
                                    name="email">
                            </div>

                            <div class="form-group">
                                <label for="phoneNo">Phone No:</label>
                                <input type="text"
                                    class="form-control"
                                    id="phoneNo"
                                    placeholder="Enter phone number"
                                    name="phoneNo">
                            </div>

                            <div class="form-group">
                                <label for="gender">Gender:</label>
                                <select name="gender"
                                    id="gender"
                                    class="form-control">

                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="designation">Designation:</label>
                                <input type="text"
                                    class="form-control"
                                    id="designation"
                                    placeholder="Enter designation"
                                    name="designation">
                            </div>

                            <button type="submit" class="btn btn-success">
                                Submit
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="<?php echo EMS_PLUGIN_URL?>js/jquery.min.js"></script>

    <!-- Bootstrap JavaScript -->
    <script src="<?php echo EMS_PLUGIN_URL?>js/bootstrap.min.js"></script>

</body>

</html>
