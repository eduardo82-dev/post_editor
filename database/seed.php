<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config.php';
$pdo = \App\Core\Database::getInstance($config['db']);

// Import schemas
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec(file_get_contents(__DIR__ . '/categories_schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/articles_schema.sql'));
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

echo "Schema imported.\n";

// Categories
$categories = [
    ['Technology', 'Latest trends in software development, programming languages, and tech industry news.'],
    ['Travel', 'Explore destinations around the world, travel tips, and adventure stories.'],
    ['Food', 'Recipes, restaurant reviews, and culinary traditions from different cultures.'],
    ['Science', 'Discoveries, research breakthroughs, and fascinating facts about the world around us.'],
    ['Lifestyle', 'Health, productivity, personal growth, and everyday life improvements.'],
    ['Sports', 'Coverage of major sporting events, athlete profiles, and fitness advice.'],
];

// Articles
$articles = [
    ['PHP 8.4: What\'s New and Exciting', 'A deep dive into the latest PHP release and its game-changing features.', 'PHP 8.4 brings a host of new features that make the language more powerful and expressive than ever. Property hooks allow developers to define custom get and set behavior directly in property declarations, eliminating the need for boilerplate getter and setter methods. The new asymmetric visibility feature lets you declare different access levels for reading and writing properties. Additionally, the deprecated attribute has been expanded, and several standard library functions have been improved for better consistency and performance.'],
    ['Docker Best Practices for PHP Projects', 'Learn how to containerize PHP applications efficiently with Docker.', 'Containerizing PHP applications with Docker requires careful consideration of image size, build time, and runtime performance. Start with the official PHP-FPM image and use multi-stage builds to keep your production images lean. Always separate your Nginx and PHP-FPM containers for better scalability. Use Docker Compose for local development and consider health checks for production deployments. Remember to never run containers as root and always use specific version tags instead of latest.'],
    ['10 Hidden Gems in Southeast Asia', 'Discover lesser-known destinations that will take your breath away.', 'Southeast Asia is home to countless stunning destinations beyond the well-trodden tourist paths. From the pristine beaches of Koh Lipe in Thailand to the ancient temples of Bagan in Myanmar, there are incredible places waiting to be explored. The rice terraces of Batad in the Philippines offer breathtaking views, while the caves of Phong Nha in Vietnam reveal underground rivers and massive caverns. Each destination offers unique cultural experiences and natural beauty.'],
    ['The Art of Sourdough Bread', 'Master the ancient technique of sourdough baking at home.', 'Sourdough bread baking is both an art and a science. The process begins with creating a starter — a living culture of wild yeast and bacteria that gives sourdough its distinctive tangy flavor. Maintaining the right temperature and hydration level is crucial for a healthy starter. The long fermentation process not only develops complex flavors but also makes the bread more digestible. With patience and practice, you can achieve that perfect crispy crust and open, airy crumb that makes sourdough so special.'],
    ['Quantum Computing Explained Simply', 'Understanding quantum computers without a physics degree.', 'Quantum computing represents a fundamental shift in how we process information. Unlike classical computers that use bits representing 0 or 1, quantum computers use qubits that can exist in multiple states simultaneously through a phenomenon called superposition. This allows quantum computers to solve certain problems exponentially faster than classical machines. While still in early stages, quantum computing shows promise for drug discovery, cryptography, optimization problems, and climate modeling.'],
    ['Building REST APIs with Pure PHP', 'Create robust APIs without relying on heavy frameworks.', 'Building a REST API with pure PHP teaches you the fundamentals that frameworks abstract away. Start with a simple router that maps HTTP methods and URL patterns to handler functions. Use PDO for database operations with prepared statements to prevent SQL injection. Implement proper HTTP status codes and JSON responses. Add middleware for authentication and input validation. This approach gives you complete control over your application architecture while keeping dependencies minimal.'],
    ['Morning Routines of Successful People', 'How the first hour of your day shapes everything that follows.', 'Research consistently shows that morning routines significantly impact productivity and well-being throughout the day. Many successful individuals start their day before 6 AM with a combination of exercise, meditation, and planning. The key is not copying someone else\'s routine but finding what works for you. Some prefer intense workouts, while others start with journaling or reading. The consistency matters more than the specific activities — having a structured morning removes decision fatigue and sets a positive tone for the day.'],
    ['The Rise of TypeScript in 2026', 'Why TypeScript continues to dominate the JavaScript ecosystem.', 'TypeScript has evolved from a niche Microsoft project to the de facto standard for large-scale JavaScript development. Its type system catches errors at compile time that would otherwise surface as runtime bugs. The latest versions bring improved type inference, decorators support, and better integration with modern build tools. Major frameworks and libraries now ship with TypeScript definitions, and many have been rewritten entirely in TypeScript. The developer experience improvements alone make the adoption worthwhile.'],
    ['Mediterranean Diet: A Complete Guide', 'Everything you need to know about the world\'s healthiest eating pattern.', 'The Mediterranean diet consistently ranks as one of the healthiest dietary patterns in the world. Based on the traditional cuisines of countries bordering the Mediterranean Sea, it emphasizes whole grains, fruits, vegetables, legumes, nuts, and olive oil. Fish and seafood are consumed regularly, while red meat is limited. Studies have linked this eating pattern to reduced risk of heart disease, diabetes, and certain cancers. The diet is not just about food — it also embraces the social aspects of eating, encouraging shared meals and mindful eating.'],
    ['Introduction to CSS Grid Layout', 'Master the most powerful layout system in modern CSS.', 'CSS Grid Layout is the most powerful layout system available in CSS. It is a two-dimensional system that handles both columns and rows, unlike flexbox which is largely a one-dimensional system. Grid layout gives you the ability to create complex responsive layouts with minimal code. With features like grid-template-areas, auto-fit, and minmax, you can create flexible layouts that adapt beautifully to any screen size. Combined with CSS custom properties, Grid makes responsive design more intuitive than ever.'],
    ['Running Your First Marathon', 'A beginner\'s guide to training for 42.195 kilometers.', 'Training for a marathon requires dedication, patience, and a well-structured plan. Most beginners should allow 16-20 weeks of preparation, gradually building up mileage while incorporating rest days. Start with a base of comfortable running — you should be able to run 5-10 kilometers before beginning marathon training. Include long runs, tempo runs, and easy recovery runs in your weekly schedule. Nutrition plays a crucial role: practice your race-day fueling strategy during training. Remember, finishing your first marathon is an achievement regardless of time.'],
    ['Understanding Design Patterns in PHP', 'Practical examples of common design patterns every PHP developer should know.', 'Design patterns are proven solutions to recurring software design problems. In PHP, patterns like Repository, Strategy, and Observer help organize code and make it more maintainable. The Repository pattern separates data access logic from business logic, making your code easier to test. The Strategy pattern allows you to swap algorithms at runtime without changing the client code. The Observer pattern enables loose coupling between objects through event-driven communication. Understanding these patterns elevates your code from functional to professional.'],
    ['Weekend Getaways in Europe Under 200 Euro', 'Budget-friendly European destinations for a perfect short trip.', 'Europe offers incredible weekend getaway opportunities without breaking the bank. Cities like Porto, Budapest, and Krakow combine rich history, stunning architecture, and affordable prices. Budget airlines and trains make it easy to hop between countries. In Porto, enjoy world-class wine and riverside dining for a fraction of Parisian prices. Budapest thermal baths offer luxury relaxation on a budget. Krakow\'s Old Town is a UNESCO treasure with remarkably affordable restaurants and nightlife.'],
    ['The Science of Sleep', 'Why sleep matters more than you think and how to improve yours.', 'Sleep is fundamental to physical health, cognitive function, and emotional well-being. During sleep, your brain consolidates memories, clears metabolic waste, and repairs neural pathways. Adults need 7-9 hours of quality sleep per night, yet many get far less. Poor sleep is linked to increased risk of obesity, heart disease, and mental health disorders. Improve your sleep by maintaining a consistent schedule, keeping your bedroom cool and dark, avoiding screens before bed, and limiting caffeine after noon.'],
    ['Microservices vs Monolith: Making the Right Choice', 'When to use microservices and when a monolith is the better option.', 'The microservices vs monolith debate continues to divide the software engineering community. Microservices offer independent deployment, technology diversity, and team autonomy, but introduce complexity in networking, data consistency, and debugging. Monoliths are simpler to develop, test, and deploy, especially for small teams. The key insight is that most projects should start as a well-structured monolith and only decompose into microservices when specific scaling needs arise. Premature decomposition is one of the most common and costly architectural mistakes.'],
    ['Homemade Pasta From Scratch', 'Simple techniques for making restaurant-quality pasta at home.', 'Making pasta from scratch requires just flour, eggs, salt, and a bit of patience. The classic ratio is 100 grams of flour per egg. Mix the ingredients, knead the dough for 10 minutes until smooth and elastic, then rest it for 30 minutes. Roll it thin and cut into your desired shape — tagliatelle, pappardelle, or ravioli. Fresh pasta cooks in just 2-3 minutes and has a texture that dried pasta cannot match. Pair with a simple sauce to let the pasta shine.'],
    ['Climate Change: What the Data Shows', 'A fact-based overview of climate science and its implications.', 'Global temperature data shows an unmistakable warming trend over the past century, with the last decade being the warmest on record. Ocean temperatures are rising, ice sheets are shrinking, and sea levels are increasing at accelerating rates. The scientific consensus attributes these changes primarily to greenhouse gas emissions from human activities. The effects are already visible in more frequent extreme weather events, shifting ecosystems, and agricultural impacts. Understanding the data is the first step toward meaningful action.'],
    ['Nginx Configuration Tips for PHP Developers', 'Optimize your Nginx setup for better PHP application performance.', 'Proper Nginx configuration can significantly improve your PHP application performance. Use Unix sockets instead of TCP for PHP-FPM communication when both services run on the same server. Enable gzip compression for text-based responses and configure appropriate buffer sizes. Set up proper caching headers for static assets and consider implementing fastcgi_cache for dynamic content. Use try_files for clean URLs instead of complex rewrite rules. Monitor access and error logs to identify bottlenecks and issues.'],
    ['Yoga for Developers', 'Combat the physical toll of desk work with these essential poses.', 'Hours of sitting at a desk take a significant toll on your body. Yoga offers targeted relief for the most common developer ailments: tight hips, rounded shoulders, and neck strain. Start with simple poses like Cat-Cow for spinal mobility, Downward Dog for hamstring and shoulder flexibility, and Pigeon Pose for hip opening. Even 15 minutes of daily practice can reduce back pain, improve posture, and increase focus. Many tech companies now offer yoga classes, recognizing the direct link between physical well-being and productivity.'],
    ['PostgreSQL vs MySQL: A 2026 Comparison', 'Choosing the right database for your next project.', 'Both PostgreSQL and MySQL are excellent relational databases, but they shine in different areas. PostgreSQL offers superior support for complex queries, JSON operations, and advanced data types. MySQL excels in read-heavy workloads and is often simpler to set up and administer. PostgreSQL\'s MVCC implementation handles concurrent writes better, while MySQL\'s InnoDB has improved significantly in recent versions. For new projects, consider PostgreSQL for complex data models and MySQL for simpler, high-throughput applications.'],
    ['Street Food Around the World', 'The best street food destinations every foodie must visit.', 'Street food is the soul of a city\'s culinary culture. Bangkok\'s night markets serve pad thai and mango sticky rice that rival any restaurant. Mexico City\'s tacos al pastor are a perfect blend of Middle Eastern and Mexican flavors. Istanbul\'s simit vendors and balik ekmek boats offer unforgettable snacks. Tokyo\'s yatai stalls serve yakitori and ramen in intimate settings. Marrakech\'s Jemaa el-Fnaa square transforms into a massive open-air restaurant every evening. Street food connects you to local culture in ways fine dining never can.'],
    ['Getting Started with Test-Driven Development', 'Write better code by writing tests first.', 'Test-Driven Development flips the traditional development workflow: write a failing test, write the minimum code to pass it, then refactor. This red-green-refactor cycle produces well-tested, focused code with minimal waste. Start with unit tests for pure functions and simple classes. Use PHPUnit for PHP projects and follow the Arrange-Act-Assert pattern. TDD naturally leads to better architecture because testable code requires clear interfaces and loose coupling. The initial slowdown pays dividends in fewer bugs and easier maintenance.'],
    ['Digital Nomad Guide: Working From Anywhere', 'Practical advice for building a location-independent career.', 'The digital nomad lifestyle has matured from a niche movement to a viable career path. Reliable internet, coworking spaces, and digital nomad visas make it easier than ever to work from anywhere. Start by building skills that translate to remote work: programming, design, writing, or consulting. Establish a financial buffer of 3-6 months of expenses before making the leap. Research visa requirements and cost of living in your target destinations. Popular hubs include Lisbon, Chiang Mai, Medellin, and Bali, each offering unique advantages for remote workers.'],
    ['The Psychology of Color in Web Design', 'How color choices influence user behavior and conversions.', 'Color is one of the most powerful tools in a web designer\'s arsenal. Blue conveys trust and professionalism, which is why it dominates finance and tech websites. Red creates urgency and is effective for call-to-action buttons. Green suggests growth and health, making it popular for environmental and wellness brands. The key is consistency and contrast — your color palette should support your brand message while ensuring readability and accessibility. Always test color combinations against WCAG guidelines to ensure your site is usable by everyone.'],
    ['HIIT vs Steady-State Cardio', 'Which type of cardio is better for your fitness goals?', 'High-Intensity Interval Training and steady-state cardio both have their place in a well-rounded fitness program. HIIT involves short bursts of maximum effort followed by recovery periods, burning more calories in less time and boosting metabolism for hours after the workout. Steady-state cardio — like jogging or cycling at a moderate pace — builds aerobic endurance and is easier on the joints. For fat loss, HIIT is more time-efficient. For endurance events, steady-state is essential. The best approach combines both, varying intensity throughout the week to prevent plateaus and overtraining.'],
];

// Category assignments for articles (article index => category indices)
$articleCategories = [
    0  => [0],       // PHP 8.4 -> Technology
    1  => [0],       // Docker -> Technology
    2  => [1],       // Southeast Asia -> Travel
    3  => [2],       // Sourdough -> Food
    4  => [3],       // Quantum -> Science
    5  => [0],       // REST APIs -> Technology
    6  => [4],       // Morning Routines -> Lifestyle
    7  => [0],       // TypeScript -> Technology
    8  => [2, 4],    // Mediterranean Diet -> Food, Lifestyle
    9  => [0],       // CSS Grid -> Technology
    10 => [5],       // Marathon -> Sports
    11 => [0],       // Design Patterns -> Technology
    12 => [1],       // Europe Weekend -> Travel
    13 => [3, 4],    // Sleep -> Science, Lifestyle
    14 => [0],       // Microservices -> Technology
    15 => [2],       // Pasta -> Food
    16 => [3],       // Climate -> Science
    17 => [0],       // Nginx -> Technology
    18 => [4, 5],    // Yoga -> Lifestyle, Sports
    19 => [0],       // PostgreSQL -> Technology
    20 => [1, 2],    // Street Food -> Travel, Food
    21 => [0],       // TDD -> Technology
    22 => [1, 4],    // Digital Nomad -> Travel, Lifestyle
    23 => [0, 4],    // Color Psychology -> Technology, Lifestyle
    24 => [5, 4],    // HIIT -> Sports, Lifestyle
];

$pdo->beginTransaction();

try {
    // Insert categories
    $catStmt = $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
    foreach ($categories as $cat) {
        $catStmt->execute($cat);
    }
    echo count($categories) . " categories seeded.\n";

    // Insert articles
    $artStmt = $pdo->prepare(
        'INSERT INTO articles (title, description, text, image, view_count, created_at) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $linkStmt = $pdo->prepare(
        'INSERT INTO article_categories (article_id, category_id) VALUES (?, ?)'
    );

    foreach ($articles as $i => [$title, $desc, $text]) {
        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($title));
        $image = "https://picsum.photos/seed/{$slug}/800/400";
        $views = random_int(5, 500);
        $daysAgo = random_int(1, 90);
        $createdAt = date('Y-m-d H:i:s', strtotime("-{$daysAgo} days"));

        $artStmt->execute([$title, $desc, $text, $image, $views, $createdAt]);
        $articleId = (int) $pdo->lastInsertId();

        foreach ($articleCategories[$i] as $catIndex) {
            $categoryId = $catIndex + 1;
            $linkStmt->execute([$articleId, $categoryId]);
        }
    }
    echo count($articles) . " articles seeded.\n";

    $pdo->commit();
    echo "Done!\n";
} catch (\Throwable $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
