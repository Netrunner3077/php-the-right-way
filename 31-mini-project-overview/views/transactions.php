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

        /* Классы для окрашивания сумм */
        .income {
            color: green;
        }

        .expense {
            color: red;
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
            <!-- Проходимся циклом по массиву транзакций, который подготовили в app.php -->
            <?php if (!empty($transactions)): ?>
                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <!-- Форматируем дату для красоты (Jan 4, 2021 вместо 01/04/2021) -->
                        <td><?= date('M j, Y', strtotime($transaction[0])) ?></td>

                        <!-- htmlspecialchars защищает от XSS-атак (Урок 06) -->
                        <td><?= htmlspecialchars($transaction[1]) ?></td>
                        <td><?= htmlspecialchars($transaction[2]) ?></td>

                        <!-- Выводим сумму. Если она меньше нуля — красим в красный (expense), иначе в зеленый (income) -->
                        <td class="<?= $transaction[3] < 0 ? 'expense' : 'income' ?>">
                            <!-- number_format делает из 150.43 -> 150.43, а из 1056.27 -> 1,056.27 -->
                            <?= $transaction[3] < 0 ? '-' : '' ?>$<?= number_format(abs($transaction[3]), 2) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Транзакции не найдены.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total Income:</th>
                <td class="income">$<?= number_format($totals['income'], 2) ?></td>
            </tr>
            <tr>
                <th colspan="3">Total Expense:</th>
                <td class="expense">-$<?= number_format(abs($totals['expense']), 2) ?></td>
            </tr>
            <tr>
                <th colspan="3">Net Total:</th>
                <!-- Если итог положительный — зеленый, если отрицательный — красный -->
                <td class="<?= $totals['net'] < 0 ? 'expense' : 'income' ?>">
                    $<?= number_format($totals['net'], 2) ?>
                </td>
            </tr>
        </tfoot>
    </table>
</body>

</html>