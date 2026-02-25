<?php
// database/seed.php - Helper script to seed the database with initial data

require_once dirname(__DIR__) . '/api/config.php';

try {
    $db = getDBConnection();

    echo "Seeding database...\n";

    // 1. Add sample products
    $products = [
        [
            'name' => 'Premium Web Development',
            'description' => 'Custom built websites using modern technologies.',
            'price' => 499.00,
            'category' => 'Services',
            'stock' => 10
        ],
        [
            'name' => 'SEO Optimization Package',
            'description' => 'Boost your website ranking on Google.',
            'price' => 250.00,
            'category' => 'Services',
            'stock' => 5
        ],
        [
            'name' => 'Graphic Design Suite',
            'description' => 'Professional logos and marketing materials.',
            'price' => 150.00,
            'category' => 'Design',
            'stock' => 20
        ],
        [
            'name' => 'Business Strategy Consultation',
            'description' => 'One-on-one expert business advice.',
            'price' => 100.00,
            'category' => 'Consulting',
            'stock' => 50
        ]
    ];

    $stmt = $db->prepare("INSERT IGNORE INTO products (name, description, price, category, stock) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($products as $p) {
        $stmt->execute([$p['name'], $p['description'], $p['price'], $p['category'], $p['stock']]);
        echo "Processed product: {$p['name']}\n";
    }

    // 2. Add an admin user (Password: admin123)
    $password_hash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $db->prepare("INSERT IGNORE INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', 'admin@rajsaler.com', $password_hash, 'admin']);
    echo "Processed admin user: admin@rajsaler.com\n";

    // 3. Add default store settings
    $settings = [
        ['store_location', '123 RAJ SALER St, Tech City'],
        ['contact_phone', '+91 98765 43210'],
        ['contact_email', 'contact@rajsaler.com'],
        ['upi_id', 'rajsaler@upi']
    ];
    $stmt = $db->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($settings as $s) {
        $stmt->execute($s);
    }
    echo "Processed default store settings.\n";

    echo "Seeding complete successfully!\n";

} catch (Exception $e) {
    echo "Seeding failed: " . $e->getMessage() . "\n";
}
?>
