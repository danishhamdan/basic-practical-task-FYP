<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Order Summary</title>
    </head>
    <body>
        <?php
        if(isset($_POST['go'])){
        // all data price
        $price_adult_non_citizen=100;
        $price_adult_citizen=90;
        $price_children_non_citizen=50;
        $price_children_citizen=45;
        $price_senior=25;
        $price_baby=10;
        // all the data quantity
        $q_adult_non_citizen=$_POST['quantity_adult_nc'];
        $q_adult_citizen=$_POST['quantity_adult_c'];
        $q_children_non_citizen=$_POST['quantity_children_nc'];
        $q_children_citizen=$_POST['quantity_children_c'];
        $q_senior=$_POST['quantity_senior'];
        $q_baby=$_POST['quantity_baby'];
        $q_total=$q_adult_non_citizen+$q_adult_citizen+$q_children_non_citizen+$q_children_citizen+$q_senior+$q_baby;
        if($q_total == 0){
            echo "PLEASE SELECT ONE TICKET";
            echo '<form action="02_Ticket Selection.php">
            <input type="submit" value="Back To Previous Page">
            </form>';
            exit();    
        }
        // all data discount
        $group_discount=0;
        if ($q_total>6){
        $group_discount=0.05;
        }
        // all amount data
        $amount_adult_non_citizen=$price_adult_non_citizen*$q_adult_non_citizen;
        $amount_adult_citizen=$price_adult_citizen*$q_adult_citizen;
        $amount_children_non_citizen=$price_children_non_citizen*$q_children_non_citizen;
        $amount_children_citizen=$price_children_citizen*$q_children_citizen;
        $amount_senior=$price_senior*$q_senior;
        $amount_baby=$price_baby*$q_baby;
        // all data total
        $sub_total= $amount_adult_non_citizen+$amount_adult_citizen+$amount_children_non_citizen+$amount_children_citizen+$amount_senior+$amount_baby;
        $final_total=$sub_total*(1-$group_discount);
        
        } 
       ?>
        <h2>Order Summary</h2>
        <form method="post" action="04_Receipt.php">
            <input type="hidden" name="quantity_adult_nc" value="<?php echo $q_adult_non_citizen; ?>">
            <input type="hidden" name="quantity_adult_c" value="<?php echo $q_adult_citizen; ?>"> 
            <input type="hidden" name="quantity_children_nc" value="<?php echo $q_children_non_citizen; ?>">
            <input type="hidden" name="quantity_children_c" value="<?php echo $q_children_citizen; ?>">
            <input type="hidden" name="quantity_senior" value="<?php echo $q_senior; ?>">
            <input type="hidden" name="quantity_baby" value="<?php echo $q_baby; ?>">
            <br>
            <?php
            echo "<table border=1 cellpadding=5>";
                echo 
                "<tr style='border-bottom: 2px dashed black;'>
                    <th>Description</th>
                    <th>Price(RM)</th>
                    <th>Qty</th>
                    <th>Amount(RM)</th>
                </tr>";
                if($q_adult_non_citizen>0){echo 
                "<tr>
                    <td>Adult Non Citizen</td>
                    <td>".number_format($price_adult_non_citizen,2)."</td>
                    <td>$q_adult_non_citizen</td>
                    <td>".number_format($amount_adult_non_citizen,2)."</td>
                </tr>";}
                if($q_adult_citizen>0){echo 
                "<tr>
                    <td>Adult Citizen</td>
                    <td>".number_format($price_adult_citizen,2)."</td>
                    <td>$q_adult_citizen</td>
                    <td>".number_format($amount_adult_citizen,2)."</td>
                </tr>";}
                if($q_children_non_citizen>0){echo 
                "<tr>
                    <td>Children Non Citizen</td>
                    <td>".number_format($price_children_non_citizen,2)."</td>
                    <td>$q_children_non_citizen</td>
                    <td>".number_format($amount_children_non_citizen,2)."</td>
                </tr>";}
                if($q_children_citizen>0){echo 
                "<tr>
                    <td>Children Citizen</td>
                    <td>".number_format($price_children_citizen,2)."</td>
                    <td>$q_children_citizen</td>
                    <td>".number_format($amount_children_citizen,2)."</td>
                </tr>";}
                if($q_senior>0){echo
                "<tr>
                    <td>Senior</td>
                    <td>".number_format($price_senior,2)."</td>
                    <td>$q_senior</td>
                    <td>".number_format($amount_senior,2)."</td>
                </tr>";}
                if($q_baby>0){echo 
                "<tr>
                    <td>Baby</td>
                    <td>".number_format($price_baby,2)."</td>
                    <td>$q_baby</td>
                    <td>".number_format($amount_baby,2)."</td>
                </tr>";}
                if($q_total>0){echo 
                "<tr>
                    <td colspan=3>Sub Total</td>
                    <td>".number_format($sub_total,2)."</td>
                </tr>";}
                if($q_total>6){echo
                "<tr>
                    <td colspan=3>Group Discount (5%)</td>
                    <td>-".number_format($sub_total*$group_discount,2)."</td>
                </tr>";}
               echo
                "<tr>
                    <td colspan=3>Total</td>
                    <td>".number_format($final_total,2)."</td>
                </tr>";
            echo "</table>";
            ?>
            <h2>Select Payment Method:</h2> 
            <input type="radio" name="payment" value="cash" required>💵CASH
            <input type="radio" name="payment" value="online_transfer" >🛜ONLINE TRANSFER
            <input type="radio" name="payment" value="credit_card" >💳CREDIT CARD
            <br><br><br>
            <input type="submit" name="go" value="CONFIRM">
        </form>
    </body>
</html>
