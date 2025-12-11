<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged in! ⚙️</title>
</head>
<body>
    <?php
    session_start();

    // jeśli został wcisniety przycisk 'logout'
    if(isset($_POST['logout'])){
        session_unset();
        session_destroy();
        header('Location: ../index.html');
    }

    if(isset($_SESSION['user'])){
        echo "
            <dialog open>
                <h2> ⚙️ Login Successful!</h2>
                <p>Welcome back, <b>" . $_SESSION['user']['username'] . "</b>! You have successfully logged in. 🎉</p>
                <form action='./isphp.php' method='POST'>
                    <input  type='text' 
                        name='test' 
                        id='test' 
                        placeholder='Type anything here..'>
                    <button>Submit</button>
                </form>
                <hr>
                <div>
                    
                    <form action='./login.php' method='dialog'>
                        <button>Close</button>
                    </form>
                    <form action='./login.php' method='POST'>
                        <button name='logout'>Logout</button>
                    </form>
                </div>
            </dialog>
            ";
    }else{
        header('Location: ../index.html');
    }
    
    ?>

</body>
</html>