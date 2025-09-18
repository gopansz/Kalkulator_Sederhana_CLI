<?php

    kalkulator();

    function renderKalkulator($num1 = "", $operator = "", $num2 = "", $result = "", $error = ""){
        echo "Kalkulator\n";

        if($error !== ""){
            $display = $error;
        } elseif($result !== ""){
            $display = $result;
        } else {
            $display =trim($num1 . " ". $operator . " ". $num2);
        }

        $display = str_pad($display, 23, " ", STR_PAD_LEFT);

            $calculator = [
            "|-----------------------|",
            "|$display|",
            "|-----------------------|",
            "|  7  |  8  |  9  |  /  |",
            "|  4  |  5  |  6  |  *  |",
            "|  1  |  2  |  3  |  -  |",
            "|  0  |  %  |  C  |  +  |",
            "|-----------------------|"
        ];

        foreach($calculator as $cal){
            echo $cal . PHP_EOL;
        }

    } 

    function kalkulator(){
        $num1 = "";
        $num2 = "";
        $operator = "";
        $result = "";

        renderKalkulator();

        $num1 = readline("Masukkan angka pertama:");
        if(!is_numeric($num1)){
            renderKalkulator("", "", "", "", "Error");
            kalkulator();
            return;
        }
        renderKalkulator($num1);

        $operator = readline("Masukkan operator(+,-,*,/,%):");
        if(!in_array($operator, ['+','-','*','/','%'])){
            renderKalkulator("","","","","Error");
            kalkulator();
            return;
        }
        renderKalkulator($num1, $operator);

        $num2 = readline("Masukkan angka kedua:");
        if(!is_numeric($num2)){
            renderKalkulator("","","","","Error");
            kalkulator();
            return;
        }
        renderKalkulator($num1, $operator, $num2);

        $inputAsked = readline("Tulis `=` untuk mulai perhitungan dan tulis `C` untuk hapus nilai:");
        if($inputAsked === "="){
            switch($operator){
                    case "+":
                        $result = $num1 + $num2;
                break;
                    case "-":
                        $result = $num1 - $num2;
                break;
                    case "*":
                        $result = $num1 * $num2;
                break;
                    case "/":
                        $result = ($num2 == 0 ) ? "0" : $num1 / $num2;
                break;
                    case "%":
                        $result = $num1/100 * $num2;
                break;
            }
            renderKalkulator($num1, $operator, $num2, $result);
            kalkulator();
        } elseif($inputAsked === "C"){
            kalkulator();
        }else{
            $err_msg = "Error";
            $error_message = str_pad($err_msg, 23, " ", STR_PAD_LEFT);
            $tampilan_kalkulator_error = [
                "|-----------------------|",
                "|$error_message|",
                "|-----------------------|",
                "|  7  |  8  |  9  |  /  |",
                "|  4  |  5  |  6  |  *  |",
                "|  1  |  2  |  3  |  -  |",
                "|  0  |  %  |  C  |  +  |",
                "|-----------------------|"
            ];
            foreach($tampilan_kalkulator_error as $err){
                echo $err . PHP_EOL;
            }
            kalkulator();
        }
    }





?>