<?php
const CATEGORIES = ['Hardware', 'Software', 'Network', 'Access', 'Other'];
const STATUSES = ['Open', 'In progress', 'Resolved'];
const PRIORITIES = ['Low', 'Medium', 'High'];

// Lesson 1. Check the form, store the ticket, then load its permanent URL.
function createTicket(int $requesterId): void {
    global $db;
    $subject = field('subject');
    $category = field('category');
    $description = field('description');
    if ($subject === '' || mb_strlen($subject) > 120) {
        throw new DomainException('Write a short subject of up to 120 characters.');
    }
    if (!in_array($category, CATEGORIES, true)) {
        throw new DomainException('Select a category.');
    }
    if ($description === '' || mb_strlen($description) > 4000) {
        throw new DomainException('Describe the issue in 1 to 4,000 characters.');
    }
    query('INSERT INTO tickets (requester_id, subject, category, description) VALUES (?, ?, ?, ?)',
          [$requesterId, $subject, $category, $description]);
    $id = $db->lastInsertId();
    go('index.php?page=ticket&id=' . $id, ref($id) . ' submitted.');
}

// Apply the same access rule to the list, individual tickets and all replies.
function visibleTickets(array $user, ?int $id = null, bool $lock = false): PDOStatement {
    $sql = 'SELECT t.*, u.name, u.email FROM tickets t JOIN users u ON u.id = t.requester_id WHERE 1=1';
    $args = [];
    if ($user['role'] !== 'admin') {
        $sql .= ' AND t.requester_id = ?';
        $args[] = $user['id'];
    }
    if ($id !== null) {
        $sql .= ' AND t.id = ?';
        $args[] = $id;
    }
    $sql .= ' ORDER BY t.updated_at DESC, t.id DESC';
    return query($sql . ($lock ? ' FOR UPDATE' : ''), $args);
}

function updateTicket(array $user, int $id): void {
    global $db;
    $db->beginTransaction();
    $ticket = visibleTickets($user, $id, true)->fetch();
    if (!$ticket) {
        throw new DomainException('This ticket is unavailable.');
    }
    $message = field('message');
    if (mb_strlen($message) > 4000) {
        throw new DomainException('Keep replies to 4,000 characters or fewer.');
    }
    $status = $ticket['status'];
    $priority = $ticket['priority'];
    $changes = [];
    if ($user['role'] === 'admin') {
        $status = field('status');
        $priority = field('priority');
        if (!in_array($status, STATUSES, true) || !in_array($priority, PRIORITIES, true)) {
            throw new DomainException('Choose a valid status and priority.');
        }
        if ($status !== $ticket['status']) {
            if ($status === 'Resolved' && $message === '') {
                throw new DomainException('Add a reply explaining the fix before resolving this ticket.');
            }
            $changes[] = 'Status changed to ' . $status;
        }
        if ($priority !== $ticket['priority']) {
            $changes[] = 'Priority changed to ' . $priority;
        }
    } elseif ($status === 'Resolved' && $message !== '') {
        $status = 'Open';
        $changes[] = 'Ticket reopened';
    }

    if (!$changes && $message === '') {
        throw new DomainException('Write a reply or make a change before saving.');
    }
    query('UPDATE tickets SET status = ?, priority = ?, updated_at = NOW() WHERE id = ?', [$status, $priority, $id]);
    query('INSERT INTO updates (ticket_id, author_id, changes, message) VALUES (?, ?, ?, ?)',
          [$id, $user['id'], implode(' · ', $changes), $message]);
    $db->commit();
    go('index.php?page=ticket&id=' . $id, 'Ticket updated.');
}
