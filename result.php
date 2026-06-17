<html>
    <head>
    </head>
    <body>
        <?php
            $data      = $_POST;
            $operation = $data['operation'];
            $number1   = $data['number1'];
            $number2   = $data['number2'];
            switch($operation)
            {
                case 'Addition'       : $operator = '+';
                                        $answer   = $number1 + $number2;
                                        break;
                case 'Subtraction'    : $operator = '-';
                                        $answer   = $number1 - $number2;
                                        break;
                case 'Multiplication' : $operator = '*';
                                        $answer   = $number1 * $number2;
                                        break;
                case 'Division'       : $operator = '/';
                                        $answer   = $number1 / $number2;
                                        break;
                default: echo 'operation not found';
            }
        ?>
        <p> The result of the following calculation is:
        <p> <?php echo $number1 .$operator.$number2.'='.$answer; ?>
    </body>
</html>