<?php
class Journal {
    private $conn;
    private $table = 'journals';
    private $detailTable = 'journal_details';
    private $accountTable = 'accounts';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Create new journal entry with details
     * @param string $date Journal date
     * @param string $description Journal description
     * @param array $details Array of journal details with account_code, position, amount
     * @return int|false Journal ID on success, false on failure
     */
    // Tambah jurnal + detail
    public function create($date, $description, $details) {
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("INSERT INTO {$this->table} (date, description) VALUES (?, ?)");
            $stmt->execute([$date, $description]);
            $journalId = $this->conn->lastInsertId();
            foreach ($details as $d) {
                $accountId = $this->getAccountIdByCode($d['account_code']);
                $stmt2 = $this->conn->prepare("INSERT INTO {$this->detailTable} (journal_id, account_id, position, amount) VALUES (?, ?, ?, ?)");
                $stmt2->execute([$journalId, $accountId, $d['position'], $d['amount']]);
            }
            $this->conn->commit();
            return $journalId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    /**
     * Get all journal entries with their details
     * @return array Array of journal entries with concatenated detail information
     */
    // Ambil semua jurnal umum (dengan detail debit/kredit)
    public function getAll() {
        $sql = "SELECT j.*, (
            SELECT GROUP_CONCAT(CONCAT(a.code, ' - ', a.name, ' (', d.position, '): ', d.amount) SEPARATOR '\n')
            FROM {$this->detailTable} d
            JOIN {$this->accountTable} a ON d.account_id = a.id
            WHERE d.journal_id = j.id
        ) AS entries
        FROM {$this->table} j
        ORDER BY j.date DESC, j.id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get ledger data (account movements) for all accounts with transactions
     * @return array Array of ledger data with account information and entries
     */
    // Ambil data buku besar (mutasi per akun)
    public function getLedgers() {
        // Ambil semua akun
        $accounts = $this->conn->query("SELECT * FROM {$this->accountTable} ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
        $ledgers = [];
        foreach ($accounts as $acc) {
            $sql = "SELECT j.date, j.description,
                CASE WHEN d.position='debit' THEN d.amount ELSE 0 END AS debit,
                CASE WHEN d.position='kredit' THEN d.amount ELSE 0 END AS kredit
                FROM {$this->detailTable} d
                JOIN {$this->table} j ON d.journal_id = j.id
                WHERE d.account_id = ?
                ORDER BY j.date, j.id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$acc['id']]);
            $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Hanya tampilkan akun yang memiliki transaksi
            if (!empty($entries)) {
                $ledgers[] = [
                    'account_code' => $acc['code'],
                    'account_name' => $acc['name'],
                    'account_type' => $acc['type'],
                    'entries' => $entries
                ];
            }
        }
        return $ledgers;
    }
    
    /**
     * Helper function to determine account normal position
     * @param string $accountCode The account code
     * @return string 'debit' or 'kredit' based on account type
     */
    // Helper function untuk menentukan posisi normal akun
    public function getAccountNormalPosition($accountCode) {
        $firstDigit = substr($accountCode, 0, 1);
        // 1 = Aset (Debit), 2 = Kewajiban (Kredit), 3 = Modal (Kredit), 
        // 4 = Pendapatan (Kredit), 5 = Beban (Debit)
        return in_array($firstDigit, ['1', '5']) ? 'debit' : 'kredit';
    }
    
    /**
     * Calculate account balance considering normal position
     * @param string $accountCode The account code
     * @param array $entries Array of journal entries
     * @return float The calculated balance
     */
    // Hitung saldo akun dengan mempertimbangkan posisi normal
    public function calculateAccountBalance($accountCode, $entries) {
        $balance = 0;
        $normalPosition = $this->getAccountNormalPosition($accountCode);
        
        foreach ($entries as $entry) {
            if ($normalPosition == 'debit') {
                // Akun normal debit: +debit, -kredit
                $balance += $entry['debit'] - $entry['kredit'];
            } else {
                // Akun normal kredit: +kredit, -debit
                $balance += $entry['kredit'] - $entry['debit'];
            }
        }
        
        return $balance;
    }

    /**
     * Get account ID by account code
     * @param string $code The account code
     * @return int|null Account ID or null if not found
     */
    private function getAccountIdByCode($code) {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->accountTable} WHERE code = ?");
        $stmt->execute([$code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['id'] : null;
    }
} 