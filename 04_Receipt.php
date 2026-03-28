<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Receipt</title>
    </head>
    <body>
        <?php
        if(isset($_POST['go'])){
        // all the data quantity
        $q_adult_non_citizen=$_POST['quantity_adult_nc'];
        $q_adult_citizen=$_POST['quantity_adult_c'];
        $q_children_non_citizen=$_POST['quantity_children_nc'];
        $q_children_citizen=$_POST['quantity_children_c'];
        $q_senior=$_POST['quantity_senior'];
        $q_baby=$_POST['quantity_baby'];
        $q_total=$q_adult_non_citizen+$q_adult_citizen+$q_children_non_citizen+$q_children_citizen+$q_senior+$q_baby;
        // all data price
        $price_adult_non_citizen=100;
        $price_adult_citizen=90;
        $price_children_non_citizen=50;
        $price_children_citizen=45;
        $price_senior=25;
        $price_baby=10;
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
        // for payment method
        $payment_method=$_POST["payment"];
        $fee_cc=0;
        $total_paid=$final_total;
        if ($payment_method == "credit_card"){
            $fee_cc=$final_total*0.02;
            $total_paid=$final_total+$fee_cc;
        }
        }
        ?>
            <?php 
            echo "<h2>🎢Sintokyo Theme Park Receipt🎢</h2>";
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
                "<tr style='border-top: 2px dashed black;'>
                    <td colspan=3>Sub Total</td>
                    <td>".number_format($sub_total,2)."</td>
                </tr>";}
                if($q_total>6){echo
                "<tr>
                    <td colspan=3>Group Discount (5%)</td>
                    <td>-".number_format($sub_total*$group_discount,2)."</td>
                </tr>";}
               if($group_discount>0){echo
                "<tr>
                    <td colspan=3>Total</td>
                    <td>".number_format($final_total,2)."</td>
                </tr>";}
                if($payment_method == "credit_card"){echo
                "<tr style='border-top: 2px dashed black;'>
                    <td colspan=3>Credit Card Fee (2%)</td>
                    <td>".number_format($fee_cc,2)."</td>
                </tr>";}
                echo 
                "<tr>
                    <td colspan=3>Total Paid</td>
                    <td>".number_format($total_paid,2)."</td>
                </tr>";    
            echo "</table>";
            echo "<h2>❤️Thank You❤️</h2)"
            ?>
        <br>
        <form action="01_Home.php"><input type="submit" name="back" value="HOME"></form>
    </body>
</html>
