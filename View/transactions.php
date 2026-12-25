<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
require_once __DIR__ . "/../Model/Transaction.php";

$errors = $errors ?? [];
$type = $type ?? "expense";
$category = $category ?? "";
$amount = $amount ?? "";
$date = $date ?? date("Y-m-d");
$note = $note ?? "";
$search = textInput($_GET, "search");
$result = getTransactions($_SESSION["LoggedInId"], $search);
$message = $_SESSION["TransactionMessage"] ?? "";
unset($_SESSION["TransactionMessage"]);
require __DIR__ . "/header.php";
?>
<h2>Transaction Management</h2>
<p><?= e($message) ?></p>

<h3>Add Transaction</h3>
<p class="error" id="jsErrors"></p>
<p class="error"><?= e($errors["Form"] ?? "") ?></p>
<form id="transactionForm"
      action="../Controller/transaction_add.php"
      method="post"
      onsubmit="return validateTransaction()"
      novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Type *
        <select id="Type" name="Type">
            <?php foreach (["expense", "income"] as $option) { ?>
                <option value="<?= $option ?>"
                    <?php if ($type === $option) echo "selected"; ?>><?= ucfirst($option) ?></option>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["Type"] ?? "") ?></span>

    <label>Category *
        <select id="Category" name="Category">
            <option value="">-- Select --</option>
            <?php foreach (["expense", "income"] as $group) { ?>
                <optgroup label="<?= ucfirst($group) ?>">
                    <?php foreach (categories($group) as $option) { ?>
                        <option <?php if ($category === $option) echo "selected"; ?>><?= e($option) ?></option>
                    <?php } ?>
                </optgroup>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["Category"] ?? "") ?></span>

    <label>Amount (Tk) *
        <input type="text" id="Amount" name="Amount" maxlength="11" value="<?= e($amount) ?>">
    </label>
    <span class="error"><?= e($errors["Amount"] ?? "") ?></span>

    <label>Date *
        <input type="date" id="Date" name="Date" value="<?= e($date) ?>">
    </label>
    <span class="error"><?= e($errors["Date"] ?? "") ?></span>
    <span id="budgetMessage"></span>

    <label>Note (optional)
        <input type="text" name="Note" maxlength="200" value="<?= e($note) ?>">
    </label>
    <span class="error"><?= e($errors["Note"] ?? "") ?></span>

    <button type="submit">Add</button>
</form>

<h3>My Transactions</h3>
<form action="../View/transactions.php" method="get">
    <label>Search by category or note
        <input type="text" id="TransactionSearch" name="search" maxlength="100"
            value="<?= e($search) ?>">
    </label>
    <button type="submit">Search</button>
    <a href="../View/transactions.php">Show all</a>
</form>
<div id="transactionResults" aria-live="polite"></div>
<table>
    <tr><th>Date</th><th>Type</th><th>Category</th><th>Amount (Tk)</th>
        <th>Note</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= e($row["trans_date"]) ?></td>
        <td><?= e(ucfirst($row["type"])) ?></td>
        <td><?= e($row["category"]) ?></td>
        <td><?= money($row["amount"]) ?></td>
        <td><?= e($row["note"]) ?></td>
        <td>
            <a href="../View/transaction_edit.php?id=<?= e($row["id"]) ?>">Edit</a>
            <form class="inline" action="../Controller/transaction_delete.php"
                method="post" onsubmit="return confirm('Delete this transaction?')">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php require __DIR__ . "/footer.php"; ?>
