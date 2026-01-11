<?php
    require("config.php");

    $query = "SELECT * FROM stud_crud";
    $result = mysqli_query($conn,$query);
    $editStud = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Student Data Management
                            <a href="student_create.php" class="btn btn-primary btn-sm float-end">Add Here</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Course</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                   if(!empty($editStud)){
                                    foreach($editStud as $stud){
                                ?>
                                <tr>
                                    <td><?php echo $stud['id'];?></td>
                                    <td><?php echo $stud['name'];?></td>
                                    <td><?php echo $stud['email'];?></td>
                                    <td><?php echo $stud['number'];?></td>
                                    <td><?php echo $stud['course'];?></td>
                                    <td>
                                        <a href="student_view.php?id=<?=$stud['id'];?>" class="btn btn-primary btn-sm">View</a>
                                        <a href="student_create.php?id=<?=$stud['id'];?>" class="btn btn-success btn-sm">Edit</a>
                                        <a href="crud.php?delete_id=<?=$stud['id'];?>" name="delete" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                <tr>
                                    <td colspan="6" class="text-center">No Data Found</td>
                                </tr>
                                <?php }; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>