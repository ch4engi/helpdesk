<?php
// Fictional users have no password and cannot sign in. Called inside the setup transaction.
$examples = [
    ['Aina Lee',  'Laptop won’t connect to office Wi-Fi', 'Network', 'My phone connects, but the laptop keeps asking for a password.', 'High', 'Open', 15, ''],
    ['Daniel Tan','Second monitor shows no signal', 'Hardware', 'The monitor stays blank after I plug in the HDMI cable.', 'Medium', 'In progress', 48, 'I’ll bring a spare cable to your desk this afternoon.'],
    ['Sara Lim',  'Access to the shared drive', 'Access', 'Please add me to the project folder for our new team.', 'Medium', 'Open', 110, ''],
    ['Ben Wong',  'Calendar invites appear twice', 'Software', 'New meetings show up twice in the desktop app.', 'Low', 'Resolved', 330, 'Removed a duplicate calendar subscription. New invites now appear once.'],
    ['Maya Ali',  'Printer near reception is offline', 'Hardware', 'The front desk printer stopped responding after lunch.', 'Medium', 'In progress', 1290, 'The printer is back online. I’m checking the print queue.'],
    ['Isaac Goh', 'VPN disconnects every ten minutes', 'Network', 'The connection drops while I am working from home.', 'High', 'Resolved', 2920, 'Updated the VPN client. The connection stayed up during a 30-minute test.']
];
foreach ($examples as $i => [$who, $subject, $category, $body, $priority, $status, $minutes, $reply]) {
    query('INSERT INTO users (name, email) VALUES (?, ?)', [$who, 'example-' . ($i+1) . '@example.invalid']);
    $author = $db->lastInsertId();
    $updated = date('Y-m-d H:i:s', time() - $minutes * 60);
    $created = $reply === '' ? $updated : date('Y-m-d H:i:s', time() - ($minutes + 36) * 60);
    query('INSERT INTO tickets (requester_id, subject, category, description, priority, status, created_at, updated_at)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [$author, $subject, $category, $body, $priority, $status, $created, $updated]);
    if ($reply !== '') {
        query('INSERT INTO updates (ticket_id, author_id, changes, message, created_at) VALUES (?, ?, ?, ?, ?)',
              [$db->lastInsertId(), $id, 'Status changed to ' . $status, $reply, $updated]);
    }
}
