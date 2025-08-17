<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\Student;
use App\Mentor;
use App\FreelancerApplication;
use App\ClientApplication;

class TestUsersSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@astech.com'],
            [
                'name' => 'Admin User',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
        echo "Created/Found Admin User: admin@astech.com / password\n";

        // Create regular User
        $user = User::firstOrCreate(
            ['email' => 'user@astech.com'],
            [
                'name' => 'Regular User',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
            ]
        );
        echo "Created/Found Regular User: user@astech.com / password\n";

        // Create Student
        $student = Student::firstOrCreate(
            ['email' => 'student@astech.com'],
            [
                'name' => 'John Student',
                'phone' => '1234567890',
                'password' => Hash::make('password'),
                'date_of_birth' => '1995-01-01',
                'address' => '123 Student Street',
                'city' => 'Student City',
                'country' => 'USA',
                'bio' => 'I am a dedicated student looking to learn new skills.',
                'interests' => json_encode(['web development', 'mobile apps', 'design']),
                'education_level' => 'Bachelor\'s Degree',
                'is_active' => true,
            ]
        );
        echo "Created/Found Student: student@astech.com / password\n";

        // Create Mentor (Note: Mentors don't have password field in this table structure)
        $mentor = Mentor::firstOrCreate(
            ['email' => 'mentor@astech.com'],
            [
                'name' => 'Jane Mentor',
                'phone' => '0987654321',
                'title' => 'Senior Full Stack Developer',
                'company' => 'Tech Solutions Inc.',
                'bio' => 'Experienced software developer with 10+ years of experience.',
                'expertise_areas' => json_encode(['Web Development', 'Mobile Apps', 'UI/UX Design']),
                'experience_years' => 10,
                'location' => 'San Francisco, CA',
                'available_remote' => true,
                'session_rate' => 75.00,
                'currency' => 'USD',
                'linkedin_url' => 'https://linkedin.com/in/janementor',
                'github_url' => 'https://github.com/janementor',
                'personal_website' => 'https://janementor.dev',
                'languages' => json_encode(['English', 'Spanish']),
                'mentoring_style' => 'Hands-on learning with practical projects',
                'is_active' => true,
                'accepting_new_mentees' => true,
            ]
        );
        echo "Created/Found Mentor: mentor@astech.com (Note: No password field - login may be handled differently)\n";

        // Create Freelancer
        $freelancer = FreelancerApplication::firstOrCreate(
            ['email' => 'freelancer@astech.com'],
            [
                'name' => 'Mike Freelancer',
                'phone' => '1122334455',
                'password' => Hash::make('password'),
                'profession' => 'Full Stack Developer',
                'region' => 'New York, NY',
                'skills' => json_encode(['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'MySQL']),
                'about' => 'Full-stack developer specializing in Laravel and Vue.js applications with 5+ years of experience.',
                'portfolio_link' => 'https://mikefreelancer.com',
                'linkedin' => 'https://linkedin.com/in/mikefreelancer',
                'status' => 'approved',
            ]
        );
        echo "Created/Found Freelancer: freelancer@astech.com / password\n";

        // Create Client
        $client = ClientApplication::firstOrCreate(
            ['email' => 'client@astech.com'],
            [
                'name' => 'Sarah Client',
                'password' => Hash::make('password'),
                'phone' => '5566778899',
                'company_name' => 'TechCorp Solutions',
                'industry' => 'Software Development',
                'project_description' => 'We are looking for talented developers to build innovative web and mobile applications for our clients.',
                'budget_range' => '$10,000 - $50,000',
                'timeline' => '3-6 months',
                'required_skills' => json_encode(['Web Development', 'Mobile Apps', 'E-commerce']),
                'region' => 'Austin, TX',
                'website' => 'https://techcorp-solutions.com',
                'linkedin' => 'https://linkedin.com/company/techcorp-solutions',
                'status' => 'approved',
            ]
        );
        echo "Created/Found Client: client@astech.com / password\n";

        echo "\n=== Test Users Created Successfully ===\n";
        echo "All users have the password: password\n";
        echo "Admin panel access: Use admin@astech.com\n";
        echo "Regular user access: Use user@astech.com\n";
        echo "Student access: Use student@astech.com\n";
        echo "Mentor access: Use mentor@astech.com\n";
        echo "Note: Freelancer and Client login depends on your authentication setup\n";
    }
}
