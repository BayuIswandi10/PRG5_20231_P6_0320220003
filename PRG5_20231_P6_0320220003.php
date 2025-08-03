<?php
    function TampilHello($a){
        try{
            if($a < 1){
                throw new Exception("Masukan angka lebih dari satu",1);
            }else{
                for($i =1 ; $i <= $a; $i++){
                    echo "$i Hello World <br/>";
                }
            }
        }catch(Exception $e){
            echo "Maaf : ".$e->getMessage()."<br/>";
        }
    }
    //ketika nilai parameter kurang dari satu
    TampilHello(0);
    echo "<br/>";
?>

<?php
    echo "contoh exception sederhana.<br/>";
    function checkAge($age) {
        try {
            if ($age < 18) {
                throw new Exception("Anda belum cukup umur.");
            }
            return "Anda sudah cukup umur.";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    
    echo checkAge(11);
?>