<?php
require_once __DIR__ . '/../../core/Model.php';

class Ticket extends Model {

    // Create ticket
    public function create($user_id, $issue_type, $priority, $description) {
        $sql = "INSERT INTO ticket (user_id, issue_type, priority, description)
                VALUES (:user_id, :issue_type, :priority, :description)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $user_id,
            ':issue_type' => $issue_type,
            ':priority' => $priority,
            ':description' => $description
        ]);
    }

    // Get all tickets (admin sees all, user sees own)
    public function getAll($user_id, $role) {
        if ($role === 'admin') {
            $sql = "SELECT ticket.*, user.name 
                    FROM ticket 
                    JOIN user ON ticket.user_id = user.id
                    ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "SELECT * FROM ticket WHERE user_id = :user_id ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':user_id' => $user_id]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Search tickets
    public function search($keyword) {
        $sql = "SELECT ticket.*, user.name
                FROM ticket
                JOIN user ON ticket.user_id = user.id
                WHERE issue_type LIKE :keyword
                   OR priority LIKE :keyword
                   OR status LIKE :keyword";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update ticket status (Ajax)
    public function updateTicket($id, $issue, $priority, $status) {
    $sql = "UPDATE ticket SET issue_type=?, priority=?, status=? WHERE id=?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$issue, $priority, $status, $id]);
}


    // Delete ticket
    public function delete($id) {
        $sql = "DELETE FROM ticket WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Ticket.php (Model)
public function getTicketById($id) {
    $sql = "SELECT * FROM ticket WHERE id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


    
}


