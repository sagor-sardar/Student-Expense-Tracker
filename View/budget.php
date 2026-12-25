<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
require_once __DIR__ . "/../Model/Budget.php";

$errors = $errors ?? [];
$category = $category ?? "";
$amount = $amount ?? "";
$month = $month ?? textInput($_GET, "month");
$listMonth = validMonth($month) ? $month : date("Y-m");
if ($month === "") { $month = $listMonth; }
$budgets = getBudgets($_SESSION["LoggedInId"], $listMonth);
$message = $_SESSION["BudgetMessage"] ?? "";
unset($_SESSION["BudgetMessage"]);
require __DIR__ . "/header.php";
?>
<h2>Budget</h2>
<p><?= e($message) ?></p>

<h3>Set a Monthly Budget</h3>
<p>Saving the same category and month again changes the old amount.</p>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form id="budgetForm"
      action="../Controller/budget_save.php"
      method="post"
      onsubmit="return validateBudget()"
      novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Category *
        <select id="Category" name="Category">
            <option value="">-- Select --</option>
            <?php foreach (categories("expense") as $option) { ?>
                <option <?php if ($category === $option) echo "selected"; ?>><?= e($option) ?></option>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["Category"] ?? "") ?></span>

    <label>Month *
        <input type="month" id="Month" name="Month" value="<?= e($month) ?>">
    </label>
    <span class="error"><?= e($errors["Month"] ?? "") ?></span>

    <label>Budget Amount (Tk) *
        <input type="text" id="Amount" name="Amount" maxlength="11" value="<?= e($amount) ?>">
    </label>
    <span class="error"><?= e($errors["Amount"] ?? "") ?></span>

    <button type="submit">Save Budget</button>
</form>

<h3>Budgets for <?= e($listMonth) ?></h3>
<form action="../View/budget.php" method="get">
    <label>Month <input type="month" name="month" value="<?= e($listMonth) ?>"></label>
    <button type="submit">Show</button>
</form>
<table>
    <tr><th>Category</th><th>Budget (Tk)</th><th>Action</th></tr>
    <?php foreach ($budgets as $row) { ?>
    <tr>
        <td><?= e($row["category"]) ?></td>
        <td><?= money($row["amount"]) ?></td>
        <td>
            <form class="inline" action="../Controller/budget_delete.php"
                method="post" onsubmit="return confirm('Delete this budget?')">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                <input type="hidden" name="Month" value="<?= e($listMonth) ?>">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php require __DIR__ . "/footer.php"; ?>
