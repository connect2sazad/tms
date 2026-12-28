<?php
include_once "../config.php";
include_once "../secure.php";

$current_user = ___CURRENT_USER___;

$query = "SELECT * FROM `tasks` WHERE `tasks`.`userid` = '$current_user' ORDER BY `tasks`.`created_on` ASC";
$run_query = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="shortcut icon" href="https://lyncdigit.com/wp-content/uploads/2021/11/logo-icon-png-300x300.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="https://lyncdigit.com/wp-content/uploads/2021/11/logo-icon-png-300x300.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= ___ABS_PATH___ ?>styles/style001.css">
</head>

<body>

    <?php
    include_once "../assets/header.php";
    ?>

    <section>

        <?php
        include_once "../assets/sidebar.php";
        ?>


        <div class="tms-main-container">

            <h1>Settings</h1>
            <hr />

            <div class="task-posts-container">

                <form action="./create.php" method="POST">
                    <label for="userid">User ID</label>
                    <input type="text" id="userid" name="userid"><br>

                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name"><br>

                    <label for="email">Email</label>
                    <input type="text" id="email" name="email"><br>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"><br>

                    <button type="submit">Create</button>
                </form>

            </div>





        </div>

    </section>

    <?php
    include_once "../assets/footer.php";
    ?>

</body>

</html>