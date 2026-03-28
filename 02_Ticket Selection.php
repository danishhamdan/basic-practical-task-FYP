<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ticket Selection</title>
    </head>
    <body>
        <?php
        // all data price
        $price_adult_non_citizen=100;
        $price_adult_citizen=90;
        $price_children_non_citizen=50;
        $price_children_citizen=45;
        $price_senior=25;
        $price_baby=10;
        ?>
        <h2>🎟️Ticket Selection🎟️</h2>
        <form action="03_Order Summary.php" method="POST">
            <table border="1" cellpadding="5">
                <tr>
                    <th>Ticket Type</th>
                    <th>Price (RM)</th>
                    <th>Quantity</th>
                </tr>
                <tr>
                    <td>Adult Non Citizen</td>
                    <td><?php echo number_format($price_adult_non_citizen,2);?></td>
                    <td><input type="number" name="quantity_adult_nc" min="0" value="0"></td>        
                </tr>
                <tr>
                    <td>Adult Citizen</td>
                    <td><?php echo number_format($price_adult_citizen,2);?></td>
                    <td><input type="number" name="quantity_adult_c" min="0" value="0"></td>        
                </tr>
                <tr>
                    <td>Children Non Citizen</td>
                    <td><?php echo number_format($price_children_non_citizen,2);?></td>
                    <td><input type="number" name="quantity_children_nc" min="0" value="0"></td>
                </tr>
                <tr>
                    <td>Children Citizen</td>
                    <td><?php echo number_format($price_children_citizen,2);?></td>
                    <td><input type="number" name="quantity_children_c" min="0" value="0"></td>
                </tr>
                <tr>
                    <td>Senior</td>
                    <td><?php echo number_format($price_senior,2)?></td> 
                    <td><input type="number" name="quantity_senior" min="0" value="0"></td>
                </tr>
                <tr>
                    <td>Baby</td>
                    <td><?php echo number_format($price_baby,2);?></td>
                    <td><input type="number" name="quantity_baby" min="0" value="0"></td>
                </tr>
            </table>
            <br>
            <input type="submit" name="go" value="NEXT">
        </form>
    </body>
</html>
