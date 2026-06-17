<html>
    <head>
        <style>
            .box {
                background-color: #b0b0b0; 
                width: 240px;              
                overflow: hidden;          
                border: 1px solid black;
            }

            .button {
                background-color: #a2c4e1; 
                border: 1px solid black;   
                width: 60px;              
                height: 60px;              
                float: left;               
                box-sizing: border-box;    
                text-align: center;        
                line-height: 58px;         
                cursor: pointer;
            }

            input[type="text"], select {
                width: 240px;
                margin-top: 5px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <p> Calculate the following: </p>
            
            <form method="POST" action="result.php">
                <div class="box">
                    <?php
                        $totalNumbers = 10;
                        for($i=1;$i<=$totalNumbers;$i++)
                        {
                    ?>
                            <div id="<?php echo $i;?>" onclick="clickEvent(1, event)" class="button"><?php echo $i;?> </div>
                    <?php
                        }
                    ?>
                </div>
                <input id="number1" name="number1" type="text" /><br><br>
                
                <select name="operation">
                    <option>Addition</option>
                    <option>Subtraction</option>
                    <option>Multiplication</option>
                    <option>Division</option>
                </select><br><br>
                
                <div class="box">
                    <?php
                        $totalNumbers = 10;
                        for($i=1;$i<=$totalNumbers;$i++)
                        {
                    ?>
                            <div id="<?php echo $i;?>" onclick="clickEvent(2, event)" class="button"><?php echo $i;?> </div>
                    <?php
                        }
                    ?>
                </div>
                <input id="number2" name="number2" type="text" /><br><br>
                <input value="calculate" type="submit" />
            </form>
        </div>
        <script>
            function clickEvent(number) {
                var val = event.target.id;
                document.getElementById('number' + number).value = val;
            }
        </script>
    </body>
</html>