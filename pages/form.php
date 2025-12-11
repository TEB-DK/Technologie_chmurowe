<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success! 🪄</title>
    <style>
        div{
            display: flex;
            width: 100%;
            justify-content: space-between;
        }
    </style>
</head>

<body>
    <?php
        session_start(); // Start sesji

        if($_SERVER['REQUEST_METHOD'] === 'POST'){ // Sprawdzamy czy wysłany formularz jest method 'POST'
            
            $username = htmlspecialchars($_POST['name']); // Prosta sanityzacja danych wejściowych
            $email = htmlspecialchars($_POST['email']);
            $password = htmlspecialchars($_POST['password']);
            
            if( $username == 'localhost' && $password == 'qwerty12345'){ // Sprawdzamy na sztywno dane logowania
                
                // Successful login logic here

                // Zapisanie sesji do zmiennej globalnej 'user'
                $_SESSION['user'] = [ 
                'username' => $username,
                'email' => $email,
                'password' => $password
                ];

                echo "
                    <dialog open>
                        <h2> 🪄 Form Submitted Successfully!</h2>
                        <p>Thank you for <b>successfully</b> logging. Your information has been received. 📨</p>
                        <div>
                            
                            <form action='./login.php' method='dialog'>
                                <button>Close</button>
                            </form>
                            
                            <form action='./login.php' method='GET'>
                                <button>Go to Login Page</button>
                            </form>

                        </div>
                    </dialog>
                    ";
            } else {
                // Failed login logic here
                echo "
                <dialog open>
                    <h2> 🪄 Form Submitted Successfully!</h2>
                    <p>Thank you for <u>trying</u> to login. Your information has been received. 📨</p>
                    <div>
                        <form action='./login.html' method='dialog'>
                            <button>Close</button>
                        </form>
                    </div>
                </dialog>
                ";
            }
            
        } else {
            // Redirect to form page if accessed directly
            header('Location: ../index.html');
        }
    ?>
    

</body>

</html>