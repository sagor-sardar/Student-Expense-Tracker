<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
require_once __DIR__ . "/../Model/Budget.php";

$month = textInput($_GET, "month");
if (!validMonth($month)) { $month = date("Y-m"); }
$totals = getMonthTotals($_SESSION["LoggedInId"], $month);
$budgets = getBudgets($_SESSION["LoggedInId"], $month);
$income = array_sum($totals["income"]);
$expense = array_sum($totals["expense"]);
require __DIR__ . "/header.php";
?>
<h2>Monthly Report</h2>
<form action="../View/report.php" method="get">
    <label>Month <input type="month" name="month" value="<?= e($month) ?>"></label>
    <button type="submit">Show Report</button>
</form>

<h3>Summary of <?= e($month) ?></h3>
<p>Total Income: Tk <?= money($income) ?></p>
<p>Total Expense: Tk <?= money($expense) ?></p>
<p>Balance: Tk <?= money($income - $expense) ?></p>

<h3>Budget vs Expense</h3>
<table>
    <tr><th>Category</th><th>Budget (Tk)</th><th>Spent (Tk)</th>
        <th>Remaining (Tk)</th><th>Status</th></tr>
    <?php foreach (categories("expense") as $category) {
        $spent = $totals["expense"][$category] ?? 0;
        $budget = isset($budgets[$category]) ? (float) $budgets[$category]["amount"] : null;
        if ($budget === null && $spent == 0) { continue; }
        $remaining = $budget === null ? null : round($budget - $spent, 2);
    ?>
    <tr>
        <td><?= e($category) ?></td>
        <td><?= $budget === null ? "-" : money($budget) ?></td>
        <td><?= money($spent) ?></td>
        <td><?= $remaining === null ? "-" : money($remaining) ?></td>
        <?php if ($remaining === null) { ?>
            <td>No budget</td>
        <?php } elseif ($remaining < 0) { ?>
            <td class="error">Over budget</td>
        <?php } else { ?>
            <td>Within budget</td>
        <?php } ?>
    </tr>
    <?php } ?>
</table>

<h3>Income by Category</h3>
<table>
    <tr><th>Category</th><th>Amount (Tk)</th></tr>
    <?php foreach ($totals["income"] as $category => $total) { ?>
    <tr><td><?= e($category) ?></td><td><?= money($total) ?></td></tr>
    <?php } ?>
</table>
<?php require __DIR__ . "/footer.php"; ?>
