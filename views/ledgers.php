<?php
require_once 'models/Journal.php';
$journalModel = new Journal();
$ledgers = $journalModel->getLedgers();
?>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-custom">Buku Besar</h6>
    </div>
    <div class="card-body">
        <?php foreach ($ledgers as $ledger): ?>
        <div class="mb-4">
            <?php
            $accountCode = $ledger['account_code'];
            $isNormalDebit = in_array(substr($accountCode, 0, 1), ['1', '5']);
            $posisiNormal = $isNormalDebit ? 'Debit' : 'Kredit';
            $typeMapping = [
                '1' => 'Aset',
                '2' => 'Kewajiban', 
                '3' => 'Modal',
                '4' => 'Pendapatan',
                '5' => 'Beban'
            ];
            $accountType = $typeMapping[substr($accountCode, 0, 1)] ?? 'Lainnya';
            ?>
            <h6><?= $ledger['account_code'] ?> - <?= $ledger['account_name'] ?> 
                <small class="text-muted">(<?= $accountType ?> - Normal <?= $posisiNormal ?>)</small>
            </h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Debit</th>
                            <th>Kredit</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $saldo = 0; foreach ($ledger['entries'] as $entry): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($entry['date'])) ?></td>
                            <td><?= htmlspecialchars($entry['description']) ?></td>
                            <td class="text-end"><?= $entry['debit'] ? number_format($entry['debit'],0,',','.') : '-' ?></td>
                            <td class="text-end"><?= $entry['kredit'] ? number_format($entry['kredit'],0,',','.') : '-' ?></td>
                            <td class="text-end">
                                <?php
                                // Tentukan posisi normal berdasarkan kode akun
                                $accountCode = $ledger['account_code'];
                                $isNormalDebit = in_array(substr($accountCode, 0, 1), ['1', '5']); // Aset & Beban = normal debit
                                $isNormalKredit = in_array(substr($accountCode, 0, 1), ['2', '3', '4']); // Kewajiban, Modal, Pendapatan = normal kredit
                                
                                if ($isNormalDebit) {
                                    // Untuk akun normal debit: +debit, -kredit
                                    if ($entry['debit']) $saldo += $entry['debit'];
                                    if ($entry['kredit']) $saldo -= $entry['kredit'];
                                } else {
                                    // Untuk akun normal kredit: -debit, +kredit
                                    if ($entry['debit']) $saldo -= $entry['debit'];
                                    if ($entry['kredit']) $saldo += $entry['kredit'];
                                }
                                
                                echo number_format($saldo,0,',','.');
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div> 