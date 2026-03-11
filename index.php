<?php
// config.php - Core Configuration and Data Layer
session_start();

define('DATA_DIR', __DIR__ . '/data_nicecorner');
define('JOBS_FILE', DATA_DIR . '/jobs.json');
define('BROKERS_FILE', DATA_DIR . '/brokers.json');
define('CATEGORIES_FILE', DATA_DIR . '/categories.json');

// Initialize data directory
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}

// Default categories
 $defaultCategories = [
    ['id' => 1, 'name' => 'Technology', 'icon' => 'cpu', 'color' => '#06b6d4'],
    ['id' => 2, 'name' => 'Marketing', 'icon' => 'target', 'color' => '#f472b6'],
    ['id' => 3, 'name' => 'Design', 'icon' => 'pen-tool', 'color' => '#a78bfa'],
    ['id' => 4, 'name' => 'Finance', 'icon' => 'bar-chart-2', 'color' => '#4ade80'],
    ['id' => 5, 'name' => 'Sales', 'icon' => 'trending-up', 'color' => '#fb923c'],
    ['id' => 6, 'name' => 'Consulting', 'icon' => 'users', 'color' => '#facc15'],
    ['id' => 7, 'name' => 'Healthcare', 'icon' => 'heart', 'color' => '#f87171'],
    ['id' => 8, 'name' => 'Education', 'icon' => 'book-open', 'color' => '#60a5fa'],
];

if (!file_exists(CATEGORIES_FILE)) {
    file_put_contents(CATEGORIES_FILE, json_encode($defaultCategories));
}

// Sample Jobs Data
 $sampleJobs = [
    [
        'id' => 1,
        'title' => 'Senior Full Stack Engineer',
        'company' => 'TechNova Solutions',
        'location' => 'Nairobi, Kenya',
        'type' => 'Full-time',
        'category' => 'Technology',
        'salary' => 'KES 250K - 400K',
        'description' => 'Join our engineering team to build scalable web applications. You will work with modern technologies including Laravel, Vue.js, and cloud services.',
        'requirements' => "5+ years PHP/JavaScript experience\nExperience with Laravel framework\nStrong understanding of REST APIs\nCloud platform experience (AWS/GCP)",
        'benefits' => "Health insurance\nRemote work flexibility\nAnnual bonus\nLearning budget",
        'logo' => 'TN',
        'color' => '#06b6d4',
        'posted' => '2024-01-18',
        'deadline' => '2024-02-28',
        'featured' => true,
        'broker_id' => 1
    ],
    [
        'id' => 2,
        'title' => 'Brand Marketing Manager',
        'company' => 'CreativeHub Africa',
        'location' => 'Lagos, Nigeria',
        'type' => 'Full-time',
        'category' => 'Marketing',
        'salary' => 'NGN 500K - 800K',
        'description' => 'Lead brand strategy and marketing campaigns across multiple channels. Drive brand awareness and customer engagement for our growing portfolio.',
        'requirements' => "4+ years marketing experience\nBrand strategy expertise\nDigital marketing proficiency\nTeam leadership skills",
        'benefits' => "Performance bonus\nStock options\nWellness program\nConference attendance",
        'logo' => 'CH',
        'color' => '#f472b6',
        'posted' => '2024-01-17',
        'deadline' => '2024-02-20',
        'featured' => true,
        'broker_id' => 2
    ],
    [
        'id' => 3,
        'title' => 'UI/UX Designer',
        'company' => 'DesignFirst Studio',
        'location' => 'Remote',
        'type' => 'Contract',
        'category' => 'Design',
        'salary' => '$3,000 - $5,000/month',
        'description' => 'Design intuitive user interfaces for mobile and web applications. Collaborate with product teams to create exceptional user experiences.',
        'requirements' => "3+ years UI/UX experience\nFigma expertise\nPortfolio of mobile designs\nUnderstanding of design systems",
        'benefits' => "100% remote\nFlexible hours\nEquipment stipend\nCreative freedom",
        'logo' => 'DF',
        'color' => '#a78bfa',
        'posted' => '2024-01-16',
        'deadline' => '2024-02-15',
        'featured' => false,
        'broker_id' => 3
    ],
    [
        'id' => 4,
        'title' => 'Financial Analyst',
        'company' => 'Apex Capital Partners',
        'location' => 'Johannesburg, SA',
        'type' => 'Full-time',
        'category' => 'Finance',
        'salary' => 'ZAR 45K - 65K',
        'description' => 'Perform financial modeling and analysis for investment decisions. Prepare reports and presentations for senior management and clients.',
        'requirements' => "CFA or equivalent\n3+ years financial analysis\nAdvanced Excel/Python\nInvestment analysis experience",
        'benefits' => "Annual bonus\nMedical aid\nPension contribution\nStudy support",
        'logo' => 'AC',
        'color' => '#4ade80',
        'posted' => '2024-01-15',
        'deadline' => '2024-02-10',
        'featured' => true,
        'broker_id' => 4
    ],
    [
        'id' => 5,
        'title' => 'Sales Executive',
        'company' => 'Growth Dynamics',
        'location' => 'Accra, Ghana',
        'type' => 'Full-time',
        'category' => 'Sales',
        'salary' => 'GHS 8K - 15K + Commission',
        'description' => 'Drive revenue growth through new client acquisition and relationship management. Work with enterprise clients across West Africa.',
        'requirements' => "2+ years B2B sales\nExcellent communication\nCRM proficiency\nWillingness to travel",
        'benefits' => "Uncapped commission\nCar allowance\nPhone & data\nTraining program",
        'logo' => 'GD',
        'color' => '#fb923c',
        'posted' => '2024-01-14',
        'deadline' => '2024-02-05',
        'featured' => false,
        'broker_id' => 1
    ]
];

// Sample Brokers Data
 $sampleBrokers = [
    [
        'id' => 1,
        'name' => 'TalentBridge Africa',
        'type' => 'Recruitment Agency',
        'specialization' => 'Technology & Engineering',
        'location' => 'Nairobi, Kenya',
        'description' => 'Premier tech recruitment agency connecting top talent with leading companies across Africa. We specialize in software development, data science, and IT infrastructure roles.',
        'rating' => 4.9,
        'reviews' => 127,
        'jobs_posted' => 234,
        'success_rate' => 94,
        'logo' => 'TB',
        'color' => '#06b6d4',
        'verified' => true,
        'featured' => true,
        'contact_email' => 'contact@talentbridge.co.ke',
        'contact_phone' => '+254 700 123 456',
        'website' => 'www.talentbridge.co.ke',
        'established' => 2018
    ],
    [
        'id' => 2,
        'name' => 'MarketPro Headhunters',
        'type' => 'Executive Search',
        'specialization' => 'Marketing & Sales',
        'location' => 'Lagos, Nigeria',
        'description' => 'Executive search firm specializing in marketing and commercial leadership roles. We help companies find CMOs, Sales Directors, and Growth Hackers.',
        'rating' => 4.8,
        'reviews' => 89,
        'jobs_posted' => 156,
        'success_rate' => 91,
        'logo' => 'MP',
        'color' => '#f472b6',
        'verified' => true,
        'featured' => true,
        'contact_email' => 'info@marketpro.ng',
        'contact_phone' => '+234 802 345 6789',
        'website' => 'www.marketpro.ng',
        'established' => 2015
    ],
    [
        'id' => 3,
        'name' => 'CreativeMinds Agency',
        'type' => 'Creative Staffing',
        'specialization' => 'Design & Creative',
        'location' => 'Remote',
        'description' => 'Connecting creative professionals with brands that value design excellence. From UI/UX designers to art directors, we find the perfect creative match.',
        'rating' => 4.7,
        'reviews' => 64,
        'jobs_posted' => 112,
        'success_rate' => 88,
        'logo' => 'CM',
        'color' => '#a78bfa',
        'verified' => true,
        'featured' => false,
        'contact_email' => 'hello@creativeminds.design',
        'contact_phone' => '+1 555 123 4567',
        'website' => 'www.creativeminds.design',
        'established' => 2020
    ],
    [
        'id' => 4,
        'name' => 'FinanceJobs Africa',
        'type' => 'Specialist Recruiter',
        'specialization' => 'Finance & Accounting',
        'location' => 'Johannesburg, SA',
        'description' => 'Dedicated finance recruitment specialist serving the African continent. CA(SA), CFOs, Financial Controllers, and Investment Professionals.',
        'rating' => 4.9,
        'reviews' => 156,
        'jobs_posted' => 189,
        'success_rate' => 96,
        'logo' => 'FJ',
        'color' => '#4ade80',
        'verified' => true,
        'featured' => true,
        'contact_email' => 'recruit@financejobsafrica.co.za',
        'contact_phone' => '+27 11 234 5678',
        'website' => 'www.financejobsafrica.co.za',
        'established' => 2012
    ],
    [
        'id' => 5,
        'name' => 'GlobalEd Consultants',
        'type' => 'Education Recruiters',
        'specialization' => 'Education & Training',
        'location' => 'Accra, Ghana',
        'description' => 'Specializing in educational recruitment from teachers to university administrators. We serve schools, universities, and EdTech companies.',
        'rating' => 4.6,
        'reviews' => 48,
        'jobs_posted' => 87,
        'success_rate' => 85,
        'logo' => 'GE',
        'color' => '#60a5fa',
        'verified' => false,
        'featured' => false,
        'contact_email' => 'info@globaled.edu.gh',
        'contact_phone' => '+233 24 567 8901',
        'website' => 'www.globaled.edu.gh',
        'established' => 2019
    ]
];

// Initialize data files
if (!file_exists(JOBS_FILE)) {
    file_put_contents(JOBS_FILE, json_encode($sampleJobs, JSON_PRETTY_PRINT));
}
if (!file_exists(BROKERS_FILE)) {
    file_put_contents(BROKERS_FILE, json_encode($sampleBrokers, JSON_PRETTY_PRINT));
}

// Helper Functions
function getData($file) {
    if (!file_exists($file)) return [];
    $json = file_get_contents($file);
    return json_decode($json, true) ?: [];
}

function saveData($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function generateId($items) {
    $maxId = 0;
    foreach ($items as $item) {
        if (isset($item['id']) && $item['id'] > $maxId) $maxId = $item['id'];
    }
    return $maxId + 1;
}

// Process Form Submissions
 $message = '';
 $messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'post_job') {
        $jobs = getData(JOBS_FILE);
        $newJob = [
            'id' => generateId($jobs),
            'title' => htmlspecialchars($_POST['title']),
            'company' => htmlspecialchars($_POST['company']),
            'location' => htmlspecialchars($_POST['location']),
            'type' => htmlspecialchars($_POST['type']),
            'category' => htmlspecialchars($_POST['category']),
            'salary' => htmlspecialchars($_POST['salary']),
            'description' => htmlspecialchars($_POST['description']),
            'requirements' => htmlspecialchars($_POST['requirements']),
            'benefits' => htmlspecialchars($_POST['benefits']),
            'logo' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $_POST['company']), 0, 2)),
            'color' => sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
            'posted' => date('Y-m-d'),
            'deadline' => htmlspecialchars($_POST['deadline']),
            'featured' => false,
            'broker_id' => (int)($_POST['broker_id'] ?? 0)
        ];
        $jobs[] = $newJob;
        saveData(JOBS_FILE, $jobs);
        $message = 'Job posted successfully!';
        $messageType = 'success';
    }
    
    if ($action === 'register_broker') {
        $brokers = getData(BROKERS_FILE);
        $newBroker = [
            'id' => generateId($brokers),
            'name' => htmlspecialchars($_POST['name']),
            'type' => htmlspecialchars($_POST['type']),
            'specialization' => htmlspecialchars($_POST['specialization']),
            'location' => htmlspecialchars($_POST['location']),
            'description' => htmlspecialchars($_POST['description']),
            'rating' => 0,
            'reviews' => 0,
            'jobs_posted' => 0,
            'success_rate' => 0,
            'logo' => strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $_POST['name']), 0, 2)),
            'color' => sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
            'verified' => false,
            'featured' => false,
            'contact_email' => htmlspecialchars($_POST['contact_email']),
            'contact_phone' => htmlspecialchars($_POST['contact_phone']),
            'website' => htmlspecialchars($_POST['website']),
            'established' => date('Y')
        ];
        $brokers[] = $newBroker;
        saveData(BROKERS_FILE, $brokers);
        $message = 'Broker registration submitted for review!';
        $messageType = 'success';
    }
}

// Load Data
 $jobs = getData(JOBS_FILE);
 $brokers = getData(BROKERS_FILE);
 $categories = getData(CATEGORIES_FILE);

// Filters
 $view = $_GET['view'] ?? 'home';
 $searchQuery = $_GET['search'] ?? '';
 $categoryFilter = $_GET['category'] ?? '';
 $jobId = $_GET['job'] ?? '';
 $brokerId = $_GET['broker'] ?? '';

// Filter Logic
 $filteredJobs = $jobs;
if ($searchQuery) {
    $filteredJobs = array_filter($filteredJobs, function($j) use ($searchQuery) {
        return stripos($j['title'], $searchQuery) !== false || 
               stripos($j['company'], $searchQuery) !== false;
    });
}
if ($categoryFilter) {
    $filteredJobs = array_filter($filteredJobs, function($j) use ($categoryFilter) {
        return $j['category'] === $categoryFilter;
    });
}

 $filteredBrokers = $brokers;
if ($searchQuery) {
    $filteredBrokers = array_filter($filteredBrokers, function($b) use ($searchQuery) {
        return stripos($b['name'], $searchQuery) !== false || 
               stripos($b['specialization'], $searchQuery) !== false;
    });
}

// Single Item Views
 $currentJob = null;
 $currentBroker = null;

if ($jobId) {
    foreach ($jobs as $job) {
        if ($job['id'] == $jobId) {
            $currentJob = $job;
            $view = 'job_detail';
            break;
        }
    }
}

if ($brokerId) {
    foreach ($brokers as $broker) {
        if ($broker['id'] == $brokerId) {
            $currentBroker = $broker;
            $view = 'broker_detail';
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NiceCorner - Jobs & Brokers Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0c0f1a;
            --bg-elevated: #141829;
            --fg: #f1f5f9;
            --fg-muted: #94a3b8;
            --accent-cyan: #06b6d4;
            --accent-pink: #f472b6;
            --accent-green: #4ade80;
            --card: #1a1f35;
            --card-hover: #232942;
            --border: #2d3548;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--fg);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Sora', sans-serif;
        }

        /* Background */
        .bg-atmosphere {
            position: fixed;
            inset: 0;
            z-index: -1;
            background: 
                radial-gradient(ellipse 100% 80% at 20% -30%, rgba(6, 182, 212, 0.12), transparent 50%),
                radial-gradient(ellipse 80% 60% at 80% 100%, rgba(244, 114, 182, 0.1), transparent 50%),
                radial-gradient(ellipse 40% 40% at 50% 50%, rgba(74, 222, 128, 0.05), transparent),
                var(--bg);
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: -1;
            background-image: 
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes slideRight {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .animate-fade-up {
            animation: fadeUp 0.5s ease-out forwards;
            opacity: 0;
        }

        .animate-scale-in {
            animation: scaleIn 0.4s ease-out forwards;
        }

        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.15s; }
        .stagger-3 { animation-delay: 0.2s; }
        .stagger-4 { animation-delay: 0.25s; }
        .stagger-5 { animation-delay: 0.3s; }
        .stagger-6 { animation-delay: 0.35s; }
        .stagger-7 { animation-delay: 0.4s; }
        .stagger-8 { animation-delay: 0.45s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--fg-muted); }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent-cyan) 0%, #0891b2 100%);
            color: var(--bg);
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-family: 'Sora', sans-serif;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(6, 182, 212, 0.35);
        }

        .btn-secondary {
            background: var(--card);
            color: var(--fg);
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 500;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            background: var(--card-hover);
            border-color: var(--accent-cyan);
        }

        .btn-pink {
            background: linear-gradient(135deg, var(--accent-pink) 0%, #db2777 100%);
        }

        .btn-pink:hover {
            box-shadow: 0 8px 24px rgba(244, 114, 182, 0.35);
        }

        /* Inputs */
        .input-field {
            background: var(--card);
            border: 1px solid var(--border);
            color: var(--fg);
            padding: 14px 18px;
            border-radius: 10px;
            width: 100%;
            font-size: 15px;
            transition: all 0.25s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
        }

        .input-field::placeholder { color: var(--fg-muted); }

        /* Cards */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .card:hover {
            background: var(--card-hover);
            border-color: rgba(6, 182, 212, 0.3);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .card-job {
            cursor: pointer;
        }

        .card-broker {
            cursor: pointer;
        }

        .card-featured {
            position: relative;
            overflow: hidden;
        }

        .card-featured::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-pink), var(--accent-green));
        }

        /* Tags */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.08);
            color: var(--fg-muted);
        }

        .tag-cyan {
            background: rgba(6, 182, 212, 0.15);
            color: var(--accent-cyan);
        }

        .tag-pink {
            background: rgba(244, 114, 182, 0.15);
            color: var(--accent-pink);
        }

        .tag-green {
            background: rgba(74, 222, 128, 0.15);
            color: var(--accent-green);
        }

        /* Navigation */
        .nav-item {
            color: var(--fg-muted);
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.25s ease;
            position: relative;
        }

        .nav-item:hover {
            color: var(--fg);
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-item.active {
            color: var(--accent-cyan);
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 20px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            padding: 16px 24px;
            border-radius: 12px;
            z-index: 200;
            display: none;
            animation: slideRight 0.3s ease-out;
        }

        .toast.show { display: block; }
        .toast.success { background: var(--accent-green); color: var(--bg); }
        .toast.error { background: #ef4444; color: white; }

        /* Rating Stars */
        .stars {
            color: #fbbf24;
        }

        /* Logo Placeholder */
        .logo-placeholder {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            flex-shrink: 0;
        }

        /* Focus States */
        *:focus-visible {
            outline: 2px solid var(--accent-cyan);
            outline-offset: 2px;
        }

        /* Badge */
        .badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(6, 182, 212, 0.2);
            color: var(--accent-cyan);
        }
    </style>
</head>
<body>
    <div class="bg-atmosphere"></div>
    <div class="bg-grid"></div>

    <!-- Toast -->
    <div id="toast" class="toast <?php echo $messageType; ?> <?php echo $message ? 'show' : ''; ?>">
        <?php echo $message; ?>
    </div>

    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 border-b border-[var(--border)]" style="background: rgba(12, 15, 26, 0.9); backdrop-filter: blur(16px);">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Logo -->
                <a href="?view=home" class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-400 to-pink-500 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </div>
                    </div>
                    <span class="text-xl font-bold tracking-tight">NiceCorner</span>
                </a>

                <!-- Nav Links -->
                <div class="hidden md:flex items-center gap-2">
                    <a href="?view=jobs" class="nav-item <?php echo $view === 'jobs' ? 'active' : ''; ?>">Jobs</a>
                    <a href="?view=brokers" class="nav-item <?php echo $view === 'brokers' ? 'active' : ''; ?>">Brokers</a>
                    <a href="?view=categories" class="nav-item <?php echo $view === 'categories' ? 'active' : ''; ?>">Categories</a>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-3">
                    <button onclick="openModal('brokerModal')" class="btn-secondary hidden sm:inline-flex text-sm px-4 py-2">
                        Join as Broker
                    </button>
                    <button onclick="openModal('jobModal')" class="btn-primary text-sm px-4 py-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Post Job
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <main class="pt-16 sm:pt-20">
        <?php if ($view === 'job_detail' && $currentJob): ?>
            <!-- Job Detail View -->
            <?php include 'job_detail_section.php'; ?>
        <?php elseif ($view === 'broker_detail' && $currentBroker): ?>
            <!-- Broker Detail View -->
            <?php include 'broker_detail_section.php'; ?>
        <?php else: ?>
            <!-- Home / List Views -->
            <?php if ($view === 'home'): ?>
                <!-- Hero Section -->
                <section class="relative overflow-hidden py-16 sm:py-24">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center max-w-4xl mx-auto">
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[var(--card)] border border-[var(--border)] mb-6 animate-fade-up">
                                <span class="w-2 h-2 rounded-full bg-[var(--accent-green)]"></span>
                                <span class="text-sm text-[var(--fg-muted)]"><?php echo count($jobs); ?> active jobs, <?php echo count($brokers); ?> verified brokers</span>
                            </div>
                            
                            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6 animate-fade-up stagger-1">
                                Your Gateway to
                                <span class="bg-gradient-to-r from-cyan-400 via-pink-500 to-green-400 bg-clip-text text-transparent"> Career Success</span>
                            </h1>
                            
                            <p class="text-lg sm:text-xl text-[var(--fg-muted)] mb-10 animate-fade-up stagger-2">
                                Connect with top employers and trusted recruitment brokers across Africa
                            </p>

                            <!-- Search -->
                            <div class="bg-[var(--card)] border border-[var(--border)] rounded-2xl p-4 sm:p-6 animate-fade-up stagger-3">
                                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                                    <input type="hidden" name="view" value="<?php echo $view === 'home' ? 'jobs' : $view; ?>">
                                    <div class="flex-1 relative">
                                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[var(--fg-muted)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        <input type="text" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Search jobs, companies, brokers..." class="input-field pl-12">
                                    </div>
                                    <select name="category" class="input-field sm:w-48">
                                        <option value="">All Categories</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['name']; ?>" <?php echo $categoryFilter === $cat['name'] ? 'selected' : ''; ?>>
                                                <?php echo $cat['name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn-primary justify-center">
                                        Search
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 mt-16">
                            <?php
                            $stats = [
                                ['value' => count($jobs) . '+', 'label' => 'Active Jobs', 'color' => 'cyan'],
                                ['value' => count($brokers) . '+', 'label' => 'Verified Brokers', 'color' => 'pink'],
                                ['value' => '500+', 'label' => 'Companies', 'color' => 'green'],
                                ['value' => '15K+', 'label' => 'Placements', 'color' => 'cyan']
                            ];
                            foreach ($stats as $i => $stat): ?>
                                <div class="text-center animate-fade-up stagger-<?php echo $i + 1; ?>">
                                    <div class="text-3xl sm:text-4xl font-bold bg-gradient-to-r <?php 
                                        echo $stat['color'] === 'cyan' ? 'from-cyan-400 to-cyan-300' : 
                                            ($stat['color'] === 'pink' ? 'from-pink-400 to-pink-300' : 'from-green-400 to-green-300'); 
                                    ?> bg-clip-text text-transparent"><?php echo $stat['value']; ?></div>
                                    <div class="text-[var(--fg-muted)] text-sm mt-1"><?php echo $stat['label']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Categories Section -->
            <?php if ($view === 'home' || $view === 'categories'): ?>
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl sm:text-3xl font-bold">Browse by Category</h2>
                        <?php if ($view === 'home'): ?>
                            <a href="?view=categories" class="text-[var(--accent-cyan)] hover:text-cyan-300 transition-colors font-medium">View All</a>
                        <?php endif; ?>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <?php 
                        $icons = [
                            'cpu' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z',
                            'target' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                            'pen-tool' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
                            'bar-chart-2' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                            'trending-up' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
                            'users' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
                            'heart' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                            'book-open' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'
                        ];
                        $catsToShow = $view === 'home' ? array_slice($categories, 0, 4) : $categories;
                        foreach ($catsToShow as $i => $cat): 
                            $jobCount = count(array_filter($jobs, fn($j) => $j['category'] === $cat['name']));
                        ?>
                            <a href="?view=jobs&category=<?php echo urlencode($cat['name']); ?>" 
                               class="card text-center group animate-fade-up stagger-<?php echo ($i % 4) + 1; ?>">
                                <div class="w-12 h-12 mx-auto mb-4 rounded-xl flex items-center justify-center transition-transform group-hover:scale-110" 
                                     style="background: <?php echo $cat['color']; ?>20; color: <?php echo $cat['color']; ?>;">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $icons[$cat['icon']] ?? $icons['cpu']; ?>"/>
                                    </svg>
                                </div>
                                <h3 class="font-semibold mb-1"><?php echo htmlspecialchars($cat['name']); ?></h3>
                                <p class="text-sm text-[var(--fg-muted)]"><?php echo $jobCount; ?> jobs</p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Jobs Section -->
            <?php if ($view === 'home' || $view === 'jobs'): ?>
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-bold">
                                <?php if ($categoryFilter): ?>
                                    <?php echo htmlspecialchars($categoryFilter); ?> Jobs
                                <?php else: ?>
                                    Latest Opportunities
                                <?php endif; ?>
                            </h2>
                            <?php if ($searchQuery || $categoryFilter): ?>
                                <p class="text-[var(--fg-muted)] mt-1"><?php echo count($filteredJobs); ?> results found</p>
                            <?php endif; ?>
                        </div>
                        <?php if ($searchQuery || $categoryFilter): ?>
                            <a href="?view=jobs" class="text-[var(--accent-cyan)] hover:text-cyan-300 transition-colors font-medium">Clear Filters</a>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($filteredJobs)): ?>
                        <div class="text-center py-16 bg-[var(--card)] rounded-2xl border border-[var(--border)]">
                            <svg class="w-16 h-16 mx-auto mb-4 text-[var(--fg-muted)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-xl font-semibold mb-2">No jobs found</h3>
                            <p class="text-[var(--fg-muted)]">Try adjusting your search criteria</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($filteredJobs as $i => $job): ?>
                                <a href="?job=<?php echo $job['id']; ?>" class="card card-job <?php echo $job['featured'] ? 'card-featured' : ''; ?> block animate-fade-up" style="animation-delay: <?php echo $i * 0.05; ?>s;">
                                    <div class="flex flex-col sm:flex-row gap-4">
                                        <div class="logo-placeholder" style="background: <?php echo $job['color']; ?>20; color: <?php echo $job['color']; ?>;">
                                            <?php echo $job['logo']; ?>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <?php if ($job['featured']): ?>
                                                    <span class="tag tag-cyan">Featured</span>
                                                <?php endif; ?>
                                                <span class="tag"><?php echo htmlspecialchars($job['type']); ?></span>
                                                <span class="tag"><?php echo htmlspecialchars($job['category']); ?></span>
                                            </div>
                                            <h3 class="text-lg font-bold mb-1 group-hover:text-[var(--accent-cyan)] transition-colors"><?php echo htmlspecialchars($job['title']); ?></h3>
                                            <p class="text-[var(--fg-muted)] mb-2"><?php echo htmlspecialchars($job['company']); ?></p>
                                            <div class="flex flex-wrap gap-4 text-sm text-[var(--fg-muted)]">
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                    <?php echo htmlspecialchars($job['location']); ?>
                                                </span>
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <?php echo htmlspecialchars($job['salary']); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="hidden sm:flex items-center text-[var(--fg-muted)]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <!-- Brokers Section -->
            <?php if ($view === 'home' || $view === 'brokers'): ?>
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-bold">Top Recruitment Brokers</h2>
                            <p class="text-[var(--fg-muted)] mt-1">Partner with trusted hiring experts</p>
                        </div>
                        <?php if ($view === 'home'): ?>
                            <a href="?view=brokers" class="text-[var(--accent-pink)] hover:text-pink-300 transition-colors font-medium">View All</a>
                        <?php endif; ?>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php 
                        $brokersToShow = $view === 'home' ? array_slice($filteredBrokers, 0, 3) : $filteredBrokers;
                        foreach ($brokersToShow as $i => $broker): ?>
                            <a href="?broker=<?php echo $broker['id']; ?>" class="card card-broker <?php echo $broker['featured'] ? 'card-featured' : ''; ?> block animate-fade-up" style="animation-delay: <?php echo $i * 0.1; ?>s;">
                                <div class="flex items-start gap-4 mb-4">
                                    <div class="logo-placeholder" style="background: <?php echo $broker['color']; ?>20; color: <?php echo $broker['color']; ?>;">
                                        <?php echo $broker['logo']; ?>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h3 class="font-bold"><?php echo htmlspecialchars($broker['name']); ?></h3>
                                            <?php if ($broker['verified']): ?>
                                                <span class="badge-verified">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                    Verified
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-sm text-[var(--fg-muted)]"><?php echo htmlspecialchars($broker['type']); ?></p>
                                    </div>
                                </div>
                                
                                <p class="text-sm text-[var(--fg-muted)] mb-4 line-clamp-2"><?php echo htmlspecialchars($broker['description']); ?></p>
                                
                                <div class="flex items-center gap-4 mb-4 text-sm">
                                    <span class="flex items-center gap-1 stars">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <?php echo $broker['rating']; ?>
                                    </span>
                                    <span class="text-[var(--fg-muted)]"><?php echo $broker['reviews']; ?> reviews</span>
                                </div>
                                
                                <div class="grid grid-cols-3 gap-2 text-center pt-4 border-t border-[var(--border)]">
                                    <div>
                                        <div class="font-bold text-[var(--accent-cyan)]"><?php echo $broker['jobs_posted']; ?></div>
                                        <div class="text-xs text-[var(--fg-muted)]">Jobs Posted</div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-[var(--accent-pink)]"><?php echo $broker['success_rate']; ?>%</div>
                                        <div class="text-xs text-[var(--fg-muted)]">Success Rate</div>
                                    </div>
                                    <div>
                                        <div class="font-bold text-[var(--accent-green)]"><?php echo $broker['established']; ?></div>
                                        <div class="text-xs text-[var(--fg-muted)]">Established</div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- CTA Section -->
            <?php if ($view === 'home'): ?>
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="bg-gradient-to-br from-cyan-500/20 to-cyan-600/5 border border-cyan-500/30 rounded-2xl p-8 sm:p-10">
                            <h3 class="text-2xl font-bold mb-3">Looking for Talent?</h3>
                            <p class="text-[var(--fg-muted)] mb-6">Post your job openings and connect with qualified candidates across Africa.</p>
                            <button onclick="openModal('jobModal')" class="btn-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Post a Job
                            </button>
                        </div>
                        <div class="bg-gradient-to-br from-pink-500/20 to-pink-600/5 border border-pink-500/30 rounded-2xl p-8 sm:p-10">
                            <h3 class="text-2xl font-bold mb-3">Join as a Broker</h3>
                            <p class="text-[var(--fg-muted)] mb-6">Expand your recruitment business and connect with top employers.</p>
                            <button onclick="openModal('brokerModal')" class="btn-primary btn-pink">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                Register Now
                            </button>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[var(--border)] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-400 to-pink-500 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold">NiceCorner</span>
                    </div>
                    <p class="text-sm text-[var(--fg-muted)]">Connecting talent with opportunity across Africa.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Job Seekers</h4>
                    <ul class="space-y-2 text-sm text-[var(--fg-muted)]">
                        <li><a href="?view=jobs" class="hover:text-[var(--accent-cyan)] transition-colors">Browse Jobs</a></li>
                        <li><a href="?view=categories" class="hover:text-[var(--accent-cyan)] transition-colors">Categories</a></li>
                        <li><a href="#" class="hover:text-[var(--accent-cyan)] transition-colors">Career Resources</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Employers</h4>
                    <ul class="space-y-2 text-sm text-[var(--fg-muted)]">
                        <li><a href="#" onclick="openModal('jobModal'); return false;" class="hover:text-[var(--accent-pink)] transition-colors">Post a Job</a></li>
                        <li><a href="?view=brokers" class="hover:text-[var(--accent-pink)] transition-colors">Find Brokers</a></li>
                        <li><a href="#" class="hover:text-[var(--accent-pink)] transition-colors">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-[var(--fg-muted)]">
                        <li><a href="#" class="hover:text-[var(--fg)] transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-[var(--fg)] transition-colors">Contact</a></li>
                        <li><a href="#" class="hover:text-[var(--fg)] transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-[var(--border)] mt-8 pt-8 text-center text-sm text-[var(--fg-muted)]">
                <p>&copy; <?php echo date('Y'); ?> NiceCorner. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Post Job Modal -->
    <div id="jobModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-[var(--border)]">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold">Post a New Job</h2>
                    <button onclick="closeModal('jobModal')" class="text-[var(--fg-muted)] hover:text-[var(--fg)] transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <form method="POST" class="p-6 space-y-4">
                <input type="hidden" name="action" value="post_job">
                
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Job Title *</label>
                        <input type="text" name="title" required class="input-field" placeholder="e.g., Senior Developer">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Company *</label>
                        <input type="text" name="company" required class="input-field" placeholder="e.g., TechCorp Ltd">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Location *</label>
                        <input type="text" name="location" required class="input-field" placeholder="e.g., Nairobi, Kenya">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Job Type *</label>
                        <select name="type" required class="input-field">
                            <option value="">Select...</option>
                            <option value="Full-time">Full-time</option>
                            <option value="Part-time">Part-time</option>
                            <option value="Contract">Contract</option>
                            <option value="Remote">Remote</option>
                            <option value="Internship">Internship</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Category *</label>
                        <select name="category" required class="input-field">
                            <option value="">Select...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['name']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Salary Range *</label>
                        <input type="text" name="salary" required class="input-field" placeholder="e.g., $3,000 - $5,000">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Description *</label>
                    <textarea name="description" rows="3" required class="input-field" placeholder="Describe the role..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Requirements</label>
                    <textarea name="requirements" rows="2" class="input-field" placeholder="List key requirements..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Benefits</label>
                    <textarea name="benefits" rows="2" class="input-field" placeholder="List benefits..."></textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Deadline</label>
                        <input type="date" name="deadline" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Broker (Optional)</label>
                        <select name="broker_id" class="input-field">
                            <option value="">None</option>
                            <?php foreach ($brokers as $b): ?>
                                <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('jobModal')" class="btn-secondary flex-1 justify-center">Cancel</button>
                    <button type="submit" class="btn-primary flex-1 justify-center">Post Job</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Register Broker Modal -->
    <div id="brokerModal" class="modal-overlay" onclick="closeModalOnOverlay(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-[var(--border)]">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold">Register as a Broker</h2>
                    <button onclick="closeModal('brokerModal')" class="text-[var(--fg-muted)] hover:text-[var(--fg)] transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <form method="POST" class="p-6 space-y-4">
                <input type="hidden" name="action" value="register_broker">
                
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Agency Name *</label>
                        <input type="text" name="name" required class="input-field" placeholder="e.g., TalentFinders Ltd">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Type *</label>
                        <select name="type" required class="input-field">
                            <option value="">Select...</option>
                            <option value="Recruitment Agency">Recruitment Agency</option>
                            <option value="Executive Search">Executive Search</option>
                            <option value="Staffing Firm">Staffing Firm</option>
                            <option value="Freelance Recruiter">Freelance Recruiter</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Specialization *</label>
                        <input type="text" name="specialization" required class="input-field" placeholder="e.g., Technology & IT">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Location *</label>
                        <input type="text" name="location" required class="input-field" placeholder="e.g., Lagos, Nigeria">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Description *</label>
                    <textarea name="description" rows="3" required class="input-field" placeholder="Describe your services..."></textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Email *</label>
                        <input type="email" name="contact_email" required class="input-field" placeholder="contact@agency.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Phone *</label>
                        <input type="tel" name="contact_phone" required class="input-field" placeholder="+254 700 123 456">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Website</label>
                    <input type="text" name="website" class="input-field" placeholder="www.youragency.com">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal('brokerModal')" class="btn-secondary flex-1 justify-center">Cancel</button>
                    <button type="submit" class="btn-primary btn-pink flex-1 justify-center">Register</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Functions
        function openModal(id) {
            document.getElementById(id).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            document.body.style.overflow = '';
        }

        function closeModalOnOverlay(e) {
            if (e.target === e.currentTarget) {
                e.target.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.active').forEach(m => {
                    m.classList.remove('active');
                });
                document.body.style.overflow = '';
            }
        });

        // Toast auto-hide
        const toast = document.getElementById('toast');
        if (toast && toast.classList.contains('show')) {
            setTimeout(() => toast.classList.remove('show'), 4000);
        }

        // Intersection Observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-fade-up').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>