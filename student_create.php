<?php
    session_start();

    require("config.php");

    $editStud = null;

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $result=mysqli_query($conn,"SELECT * FROM stud_crud WHERE id='$id'");
        $editStud = mysqli_fetch_assoc($result);

    }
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
        <?php include('msg.php'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4><?= $editStud ? "Update Student Details" : "Add Student Details" ; ?>
                            <a href="index.php" class="btn btn-warning btn-sm float-end">Back</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="crud.php" method="post">

                            <?php if($editStud){ ?>
                                <input type="hidden" name="id" value="<?php echo $editStud['id'] ;?>">
                            <?php } ?>

                            <div class="form-group">
                                <label>Student Name : </label>
                                <input type="text" name="name" placeholder="enter student's name" value="<?php echo $editStud['name'] ?? '' ;?>" class="form-control">
                            </div>

                            <div class="form-group mt-3">
                                <label>Student Email : </label>
                                <input type="email" name="email" placeholder="enter student's email" value="<?php echo $editStud['email'] ?? '' ;?>" class="form-control">
                            </div>

                            <div class="form-group mt-3">
                                <label>Student Phone : </label>
                                <input type="text" name="number" placeholder="enter student's number" value="<?php echo $editStud['number'] ?? '' ;?>" class="form-control">
                            </div>

                            <div class="form-group mt-3">
                                <label>Student Course : </label>
                                <input type="text" name="course" placeholder="enter student's course" value="<?php echo $editStud['course'] ?? '' ;?>" class="form-control">
                            </div>

                            <div class="form-group mt-3">
                                <?php if($editStud){ ?> 
                                    <button type="submit" name="update_stud" class="btn btn-primary">Update Details</button> 
                                <?php }else{ ?>
                                <button type="submit" name="save_stud" class="btn btn-success">Save Details</button>
                                <?php } ;?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>