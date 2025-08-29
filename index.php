<?php
    $server ='127.0.0.1:3307';
    $username = 'root';
    $password='';
    $database='todo_master';
    
    $conn = mysqli_connect($server,$username,$password,$database);

    if($conn->connect_errno){
        die('Connection to MySQL Failed: '.$conn->connect_error);
    }

    
    if(isset($_POST['add'])){
        $item = $_POST['item'];
        if(!empty($item)){
            $query = "INSERT INTO todo (name) VALUES('$item')";
            if(mysqli_query($conn,$query)){
                echo '
                <center>
                    <div class="alert alert-success" role="alert">
                        Item added successfully
                    </div>
                </center>';
            } else {
                echo mysqli_error($conn);
            }
        }
    }

    
    if(isset($_GET['action'])){
        $itemId = $_GET['item'];

        if($_GET['action']=='done'){
            $query = "UPDATE todo SET status=1 WHERE id='$itemId'";
            if(mysqli_query($conn,$query)){
                echo '
                <center>
                    <div class="alert alert-info" role="alert">
                        Item marked as done
                    </div>
                </center>';
            } else {
                echo mysqli_error($conn);
            }

        } elseif($_GET['action']=='delete'){
            $query = "DELETE FROM todo WHERE id='$itemId'";
            if(mysqli_query($conn,$query)){
                echo '
                <center>
                    <div class="alert alert-danger" role="alert">
                        Item deleted successfully
                    </div>
                </center>';
            } else {
                echo mysqli_error($conn);
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List Application</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="vendor/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        .done {
            text-decoration: line-through;
        }
    </style>
</head>
<body>
    <main>
        <div class="container pt-5">
            <div class="row">
                <div class="col-sm-12 col-md-3"></div>
                <div class="col-sm-12 col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <p>Todo List</p>
                        </div>
                        <div class="card-body">
                            <form method="post" action="<?= $_SERVER['PHP_SELF'] ?>">
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="item" placeholder="Add a Todo Item">
                                </div>
                                <input type="submit" class="btn btn-dark" name="add" value="Add item">
                            </form>
                            <div class="mt-5 mb-5">
                                <?php
                                    $query = "SELECT * FROM todo";
                                    $result = mysqli_query($conn, $query);

                                    if($result->num_rows > 0){
                                        $i = 1;
                                        while($row = $result->fetch_assoc()){
                                            $done = $row['status'] == 1 ? "done" : "";
                                            echo '
                                            <div class="row mt-4">
                                                <div class="col-sm-12 col-md-1"><h5>'.$i.'</h5></div>
                                                <div class="col-sm-12 col-md-6"><h5 class="'.$done.'">'.$row['name'].'</h5></div>
                                                <div class="col-sm-12 col-md-5">
                                                    <a href="?action=done&item='.$row['id'].'" class="btn btn-outline-dark">Mark as done</a>
                                                    <a href="?action=delete&item='.$row['id'].'" class="btn btn-outline-danger">Delete</a>
                                                </div>
                                            </div>';
                                            $i++;
                                        }
                                    } else {
                                        echo '
                                        <center>
                                            <img src="https://static.vecteezy.com/system/resources/previews/000/440/965/original/vector-folder-icon.jpg" width="50px" alt="Empty List"><br>
                                            <span>Your List is Empty</span>
                                        </center>';
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script src="vendor/jquery/jquery.js"></script>
    <script src="vendor/popper/popper.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.js"></script>
    <script>
        $(document).ready(function(){
            $(".alert").fadeTo(5000,500).slideUp(500,function(){
                $('.alert').slideUp(500);
            });
        });
    </script>
</body>
</html>
