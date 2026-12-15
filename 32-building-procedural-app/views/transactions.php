<!DOCTYPE html>
<html>

<head>
    <title>Transactions</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        table tr th,
        table tr td {
            padding: 5px;
            border: 1px #eee solid;
        }

        tfoot tr th,
        tfoot tr td {
            font-size: 20px;
        }

        tfoot tr th {
            text-align: right;
        }

        .expense {
            color: red;
        }

        .income {
            color: green;
        }
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Check #</th>
                <th>Description</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transactions)): ?>
                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <!-- htmlspecialchars защищает от XSS -->
                        <td><?= htmlspecialchars(formatDate($transaction['date'])) ?></td>
                        <td><?= htmlspecialchars((string)$transaction['checkNumber']) ?></td>
                        <td><?= htmlspecialchars($transaction['description']) ?></td>

                        <!-- Класс CSS подставляется в зависимости от знака суммы -->
                        <td class="<?= $transaction['amount'] < 0 ? 'expense' : 'income' ?>">
                            <?= formatDollarAmount($transaction['amount']) ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total Income:</th>
                <td class="income"><?= formatDollarAmount($totals['totalIncome']) ?></td>
            </tr>
            <tr>
                <th colspan="3">Total Expense:</th>
                <td class="expense"><?= formatDollarAmount($totals['totalExpense']) ?></td>
            </tr>
            <tr>
                <th colspan="3">Net Total:</th>
                <!-- Исправлено: 'netTotal' вместо 'netTotals' -->
                <td><?= formatDollarAmount($totals['netTotal']) ?></td>
            </tr>
        </tfoot>
    </table>
</body>

</html>