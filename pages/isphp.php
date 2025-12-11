<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>is your PHP working? 🐘</title>
    <style>
                :root{
            --primary-color: #4caf86;
            --secondary-color: #f4f4f4;
            --tertiary-color: #e2c671;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: var(--secondary-color);
        }
        main{
            display: flex;
            flex: 1 1 0;
            justify-content: space-evenly;
        }
        code{
            background-color: #eee;
            color: #333;
            padding: 4px 8px;
            margin: 5px 0;
            border-radius: 4px;
        }
        h2 {
            color: #eee;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th{
            background-color: var(--primary-color);
            color: white;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        form input {
            display: block;
            margin-bottom: 10px;
            padding: 8px;
            width: 300px;
        }
        form input:hover{
            border: 2px solid var(--tertiary-color);
        }
        form button {
            padding: 10px 15px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            cursor: pointer;
        }
        form input:focus {
            border: 2px solid var(--primary-color);
            outline: none;
        }
        form button:hover {
            background-color: var(--tertiary-color);
        }
        footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            color: #666;
        }
        h3{
            margin: 0 0 5px 0;
            padding: 0;
        }
        li{
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php
        
        echo $_POST['test'];

    ?>
    <h1>Is your PHP working? 🐘</h1>
    <h2>If not, install it!</h2>
    <p>It's only <code>3</code> step process. 🐘</p>
    <ul>
        <li>
            Update package lists: 
            <code>
                sudo apt update
            </code>
        </li>
        <li>
            Install PHP: 
            <code>
            sudo apt install -y php php-cli php-common php-mbstring php-xml php-mysql
            </code>
        </li>
        <li>
            Run it locally: 
            <code>
                php -S 0.0.0.0:8000
            </code>
        </li>
    </ul>

    <hr>
    <?php
        echo $xd;
        phpinfo(1);
    ?>
</body>
</html>