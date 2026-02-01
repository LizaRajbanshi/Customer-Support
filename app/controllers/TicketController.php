<?php
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../../core/Controller.php';

class TicketController extends Controller {

    private $ticketModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?url=auth/login');
        }
        $this->ticketModel = new Ticket();
    }

    // List tickets
    public function index() {
        $tickets = $this->ticketModel->getAll(
            $_SESSION['user_id'],
            $_SESSION['user_role']
        );
        $this->view('tickets/index', compact('tickets'));
    }

    // Create ticket
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->ticketModel->create(
                $_SESSION['user_id'],
                $_POST['issue_type'],
                $_POST['priority'],
                $_POST['description']
            );
            $this->redirect('index.php?url=ticket/index');
        }
        $this->view('tickets/create');
    }

    // Search
    public function search() {
        $tickets = [];
        if (isset($_GET['q'])) {
            $tickets = $this->ticketModel->search($_GET['q']);
        }
        $this->view('tickets/index', compact('tickets'));
    }

    // Delete
    public function delete() {
        if (isset($_GET['id'])) {
            $this->ticketModel->delete($_GET['id']);
        }
        $this->redirect('index.php?url=ticket/index');
    }

    public function edit() {
    $ticketModel = new Ticket();

    $id = $_GET['id'] ?? null;
    if (!$id) {
        header("Location: index.php?url=ticket/index");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get all updated values
        $issue = $_POST['issue'] ?? '';
        $priority = $_POST['priority'] ?? '';
        $status = $_POST['status'] ?? '';

        $ticketModel->updateTicket($id, $issue, $priority, $status);
        header("Location: index.php?url=ticket/index");
        exit;
    }

    // Load ticket for editing
    $ticket = $ticketModel->getTicketById($id);

    require __DIR__ . '/../views/tickets/edit.php';
}

}



 



      

