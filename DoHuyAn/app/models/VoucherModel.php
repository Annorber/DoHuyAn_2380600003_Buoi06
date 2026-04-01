<?php
class VoucherModel
{
    private $conn;
    private $table_name = "vouchers";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function checkVoucher($code)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE code = :code AND is_active = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $code = htmlspecialchars(strip_tags($code));
        $stmt->bindParam(':code', $code);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
