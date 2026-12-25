<?php
require_once __DIR__ . "/../auth.php";
requireStudent();
require_once __DIR__ . "/../Model/Transaction.php";

$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
$transaction = getTransaction($id, $_SESSION["LoggedInId"]);
if (!$transaction) { die("Transaction not found."); }
$message = $message ?? "";
require __DIR__ . "/header.php";
?>
<h2>Edit Transaction</h2>
<p class="error"><?= e($message) ?></p>
<p class="error" id="jsErrors"></p>
<form action="../Controller/transaction_update.php?id=<?= e($id) ?>" method="post"
    onsubmit="return validateTransaction()" novalidate>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Type
        <select id="Type" name="Type">
            <?php foreach (["expense", "income"] as $option) { ?>
                <option value="<?= $option ?>"
                    <?php if ($transaction["type"] === $option) echo "selected"; ?>><?= ucfirst($option) ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Category
        <select id="Category" name="Category">
            <?php foreach (["expense", "income"] as $group) { ?>
                <optgroup label="<?= ucfirst($group) ?>">
                    <?php foreach (categories($group) as $option) { ?>
                        <option <?php if ($transaction["category"] === $option) echo "selected"; ?>><?= e($option) ?></option>
                    <?php } ?>
                </optgroup>
            <?php } ?>
        </select>
    </label>
    <label>Amount (Tk)
        <input type="text" id="Amount" name="Amount" maxlength="11"
            value="<?= e($transaction["amount"]) ?>">
    </label>
    <label>Date
        <input type="date" id="Date" name="Date" value="<?= e($transaction["trans_date"]) ?>">
    </label>
    <label>Note
        <input type="text" name="Note" maxlength="200" value="<?= e($transaction["note"]) ?>">
    </label>
    <button type="submit">Update</button>
    <a href="../View/transactions.php">Cancel</a>
</form>
<?php require __DIR__ . "/footer.php"; ?>
