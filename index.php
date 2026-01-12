<!DOCTYPE html>
<html>
<head>
    <title>Wall Art Price Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .calculator { background: #fff; padding: 20px; border-radius: 10px; max-width: 700px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
        h2 { text-align: center; }
        input { padding: 8px; margin: 5px 0; width: 100%; box-sizing: border-box;}
        button { padding: 10px; background: #26C6DA; border: none; color: white; cursor: pointer; border-radius: 5px; width: 100%; margin-top: 10px; }
        .result { margin-top: 20px; padding: 10px; background: #e0f7fa; border-radius: 5px; font-size: 1.1em;}
        table { width: 100%; margin-top: 10px; border-collapse: collapse;}
        th, td { border: 1px solid #ccc; padding: 5px; text-align: center;}
        th { background: #26C6DA; color: white;}
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Wall Art Price Calculator</h2>

        <form method="post">
            <label>Print Rate (Rs. per sq.ft):</label>
            <input type="number" name="print_rate" value="390" required>
            
            <label>Frame Cost per Panel (Rs.):</label>
            <input type="number" name="frame_cost" value="1000" required>
            
            <label>Border Cost per Panel (Rs.):</label>
            <input type="number" name="border_cost" value="50" required>
            
            <label>Courier Cost (Rs.):</label>
            <input type="number" name="courier" value="2000" required>
            
            <label>Profit (Rs.):</label>
            <input type="number" name="profit" value="6000" required>

            <h3>Panel Details (Width x Height in inches)</h3>
            <table id="panelTable">
                <tr>
                    <th>Width (in)</th>
                    <th>Height (in)</th>
                    <th>Quantity</th>
                    <th><button type="button" onclick="addRow()">Add Panel</button></th>
                </tr>
                <tr>
                    <td><input type="number" name="width[]" value="12" required></td>
                    <td><input type="number" name="height[]" value="16" required></td>
                    <td><input type="number" name="qty[]" value="1" required></td>
                    <td><button type="button" onclick="deleteRow(this)">Delete</button></td>
                </tr>
            </table>

            <button type="submit">Calculate Price</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $print_rate = isset($_POST['print_rate']) ? floatval($_POST['print_rate']) : 390;
            $frame_cost = isset($_POST['frame_cost']) ? floatval($_POST['frame_cost']) : 1000;
            $border_cost = isset($_POST['border_cost']) ? floatval($_POST['border_cost']) : 50;
            $courier = isset($_POST['courier']) ? floatval($_POST['courier']) : 2000;
            $profit = isset($_POST['profit']) ? floatval($_POST['profit']) : 6000;

            $widths = isset($_POST['width']) ? $_POST['width'] : [];
            $heights = isset($_POST['height']) ? $_POST['height'] : [];
            $qtys = isset($_POST['qty']) ? $_POST['qty'] : [];

            if(count($widths) > 0 && count($heights) > 0 && count($qtys) > 0){
                $total_print = 0;
                $total_frame = 0;
                $total_border = 0;

                echo "<div class='result'>";
                echo "<strong>Panel Calculation Breakdown:</strong><br>";
                echo "<table><tr><th>Width (in)</th><th>Height (in)</th><th>Qty</th><th>Area (sq.ft)</th><th>Print Cost</th><th>Frame Cost</th><th>Border Cost</th></tr>";

                for($i=0; $i<count($widths); $i++){
                    $w_ft = floatval($widths[$i])/12;
                    $h_ft = floatval($heights[$i])/12;
                    $area = $w_ft * $h_ft;
                    $qty = intval($qtys[$i]);

                    $print_cost = $area * $print_rate * $qty;
                    $frame_panel_cost = $frame_cost * $qty;
                    $border_panel_cost = $border_cost * $qty;

                    $total_print += $print_cost;
                    $total_frame += $frame_panel_cost;
                    $total_border += $border_panel_cost;

                    echo "<tr>
                            <td>{$widths[$i]}</td>
                            <td>{$heights[$i]}</td>
                            <td>{$qty}</td>
                            <td>".number_format($area,2)."</td>
                            <td>".number_format($print_cost)."</td>
                            <td>".number_format($frame_panel_cost)."</td>
                            <td>".number_format($border_panel_cost)."</td>
                          </tr>";
                }

                $selling_price = $total_print + $total_frame + $total_border + $courier + $profit;
                echo "</table><br>";

                echo "Total Print Cost: Rs. ".number_format($total_print)."<br>";
                echo "Total Frame Cost: Rs. ".number_format($total_frame)."<br>";
                echo "Total Border Cost: Rs. ".number_format($total_border)."<br>";
                echo "Courier: Rs. ".number_format($courier)."<br>";
                echo "Profit: Rs. ".number_format($profit)."<br><br>";
                echo "<strong>Selling Price: Rs. ".number_format($selling_price)."</strong>";
                echo "</div>";

            } else {
                echo "<div class='result'>Please add at least one panel to calculate price.</div>";
            }
        }
        ?>

    </div>

    <script>
        function addRow(){
            var table = document.getElementById('panelTable');
            var row = table.insertRow(-1);
            row.innerHTML = `<td><input type="number" name="width[]" required></td>
                             <td><input type="number" name="height[]" required></td>
                             <td><input type="number" name="qty[]" required></td>
                             <td><button type="button" onclick="deleteRow(this)">Delete</button></td>`;
        }

        function deleteRow(btn){
            var row = btn.parentNode.parentNode;
            row.parentNode.removeChild(row);
        }
    </script>
</body>
</html>
