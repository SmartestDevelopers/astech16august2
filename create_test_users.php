&lt;?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Create Admin User
try {
    DB::table('users')->insertOrIgnore([
        'name' => 'Admin User',
        'email' => 'admin@astech.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'is_active' => true,
        'email_verified_at' => now(),
        'created_at' => now(),
        'updated_at' => now()
    ]);
    echo "✅ Admin user created\n";
} catch (Exception $e) {
    echo "Admin user already exists\n";
}

// Create Test Students
try {
    DB::table('students')->insertOrIgnore([
        [
            'name' => 'Alice Student',
            'email' => 'student@astech.com',
            'password' => Hash::make('password'),
            'phone' => '1234567890',
            'date_of_birth' => '1995-05-15',
            'address' => '123 Student Street',
            'city' => 'New York',
            'country' => 'USA',
            'bio' => 'Passionate learner interested in technology.',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    echo "✅ Student user created\n";
} catch (Exception $e) {
    echo "Student user already exists\n";
}

// Create Test Mentors
try {
    DB::table('mentors')->insertOrIgnore([
        [
            'name' => 'Dr. Sarah Wilson',
            'email' => 'mentor@astech.com',
            'password' => Hash::make('password'),
            'phone' => '1111222233',
            'bio' => 'Experienced software engineer and educator.',
            'expertise' => 'Full-Stack Development, React, Node.js',
            'experience_years' => 10,
            'hourly_rate' => 75.00,
            'is_verified' => true,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    echo "✅ Mentor user created\n";
} catch (Exception $e) {
    echo "Mentor user already exists\n";
}

// Create Test Freelancers
try {
    DB::table('freelancer_applications')->insertOrIgnore([
        [
            'name' => 'Alex Freelancer',
            'email' => 'freelancer@astech.com',
            'password' => Hash::make('password'),
            'phone' => '3333444455',
            'profession' => 'Full-Stack Developer',
            'region' => 'North America',
            'about' => 'Professional web developer with 5+ years experience.',
            'skills' => json_encode(['PHP', 'Laravel', 'JavaScript', 'React']),
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    echo "✅ Freelancer user created\n";
} catch (Exception $e) {
    echo "Freelancer user already exists\n";
}

// Create Test Clients
try {
    DB::table('client_applications')->insertOrIgnore([
        [
            'name' => 'Tech Startup Inc',
            'email' => 'client@astech.com',
            'password' => Hash::make('password'),
            'phone' => '5555666677',
            'company_name' => 'Tech Startup Inc',
            'company_size' => '11-50',
            'industry' => 'Technology',
            'about' => 'Innovative tech startup looking for freelancers.',
            'is_verified' => true,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    echo "✅ Client user created\n";
} catch (Exception $e) {
    echo "Client user already exists\n";
}

echo "\n🎉 Test users created successfully!\n";
echo "📋 Login credentials:\n";
echo "   Admin: admin@astech.com / password\n";
echo "   Student: student@astech.com / password\n";
echo "   Mentor: mentor@astech.com / password\n";
echo "   Freelancer: freelancer@astech.com / password\n";
echo "   Client: client@astech.com / password\n\n";
