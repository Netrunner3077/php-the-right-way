<?php

use App\TransactionFormatter;

// Контроллер передаёт записи и итоги через явный массив параметров.
$transactions = $params['transactions'];
$totals = $params['totals'];
?>
<main class="page">
    <header class="page-header">
        <h1>Транзакции</h1>
        <p>Импорт банковских операций из CSV</p>
    </header>

    <section class="upload-panel" aria-labelledby="upload-title">
        <h2 id="upload-title">Загрузить транзакции</h2>
        <form action="/transactions/import" method="post" enctype="multipart/form-data">
            <label for="transactions">Файлы CSV</label>
            <input id="transactions" name="transactions[]" type="file" accept=".csv,text/csv" multiple required>
            <button type="submit">Импортировать</button>
        </form>
        <p class="hint">До пяти файлов за раз, не более 2 МБ каждый.</p>
        <?php if (isset($params['error'])): ?>
            <p class="error" role="alert"><?= htmlspecialchars($params['error'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php endif; ?>
    </section>

    <section class="report-panel" aria-labelledby="report-title">
        <div class="report-header">
            <h2 id="report-title">Журнал операций</h2>
            <p>Записей: <?= count($transactions) ?></p>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Check #</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="amount">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($transactions === []): ?>
                        <tr><td colspan="4" class="empty">Транзакций пока нет. Загрузите CSV-файл.</td></tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?= htmlspecialchars(TransactionFormatter::date($transaction['transaction_date']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($transaction['check_number'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($transaction['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                                <td class="amount <?= TransactionFormatter::amountClass($transaction['amount']) ?>">
                                    <?= htmlspecialchars(TransactionFormatter::amount($transaction['amount']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" scope="row">Total Income:</th>
                        <td class="amount income"><?= htmlspecialchars(TransactionFormatter::amount($totals['income']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                    <tr>
                        <th colspan="3" scope="row">Total Expense:</th>
                        <td class="amount expense"><?= htmlspecialchars(TransactionFormatter::amount($totals['expense']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                    <tr class="net-row">
                        <th colspan="3" scope="row">Net Total:</th>
                        <td class="amount <?= TransactionFormatter::amountClass($totals['net']) ?>"><?= htmlspecialchars(TransactionFormatter::amount($totals['net']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</main>
