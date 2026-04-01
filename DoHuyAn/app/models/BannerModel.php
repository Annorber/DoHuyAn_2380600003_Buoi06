<?php

class BannerModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getActiveBanners($type = null)
    {
        $query = "SELECT * FROM banners WHERE is_active = 1";
        if ($type) {
            $query .= " AND type = :type";
        }
        $query .= " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        if ($type) {
            $stmt->bindParam(':type', $type);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllBanners()
    {
        $query = "SELECT * FROM banners ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addBanner($image_url, $link, $is_active, $type = 'main')
    {
        $query = "INSERT INTO banners (image_url, link, type, is_active) VALUES (:image_url, :link, :type, :is_active)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':link', $link);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':is_active', $is_active);
        return $stmt->execute();
    }

    public function deleteBanner($id)
    {
        $query = "DELETE FROM banners WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function toggleBanner($id, $status)
    {
        $query = "UPDATE banners SET is_active = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
