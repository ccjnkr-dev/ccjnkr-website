<?php
declare(strict_types=1);

const FOUNDERS = [
    'Albert Kent Parantar', 'Ralph Ian Noynay', 'Charles Tayco',
    'Cyrus Kent Degamo', 'Nathaniel Padillo', 'John Rafhael Malicay',
];

const SERVICES = [
    'website-development' => [
        'name' => 'Website Development',
        'icon' => 'web',
        'image' => 'web-development.webp',
        'image_alt' => 'Website layouts displayed on a laptop and phone',
        'description' => 'Launch a website that explains what you do, helps customers reach you, and supports the way you work.',
        'features' => [
            'Business Website Development', 'E-commerce Website Development',
            'Custom Web Applications', 'Online Systems Development',
            'Appointment and Booking System Development', 'Website Maintenance',
        ],
        'benefits' => [
            'Give customers a clear place to learn about your business and take the next step.',
            'Support day-to-day work with features built around your processes.',
            'Give visitors a consistent experience on phones, tablets, and desktops.',
        ],
    ],
    'it-support' => [
        'name' => 'Computer and IT Support',
        'icon' => 'support',
        'image' => 'it-support.webp',
        'image_alt' => 'Hands working on a desktop computer at a technical workbench',
        'description' => 'Get practical help with computer problems, component upgrades, and software setup for work or personal use.',
        'features' => [
            'Computer Troubleshooting', 'Hardware Installation and Upgrades',
            'Software Installation', 'Operating System Installation',
            'Computer Maintenance', 'Technical Support',
        ],
        'benefits' => [
            'Understand what is causing a problem and what it takes to fix it.',
            'Select upgrades and software that fit how you actually use your computer.',
            'Keep your equipment ready for everyday work.',
        ],
    ],
];

const INQUIRY_SERVICES = [
    'website-development' => 'Website Development',
    'it-support' => 'Computer and IT Support',
    'other' => 'Other Inquiry',
];

const ADVANTAGES = [
    'Affordable IT Solutions' => 'Understand the scope and estimated cost before work begins.',
    'Customer-Focused Services' => 'Discuss priorities in plain language and choose what fits.',
    'Customized Technology Solutions' => 'Build around your workflow, goals, and budget.',
    'Reliable Technical Assistance' => 'Get practical help diagnosing and resolving computer issues.',
    'Professional Project Delivery' => 'Review the work and agree on what is ready at handover.',
];

const PROCESS = [
    'Client Inquiry' => 'Tell us what you need and share any requirements you have.',
    'Consultation' => 'We discuss your needs and expectations.',
    'Planning and Quotation' => 'We prepare the proposed solution and estimated cost.',
    'Implementation' => 'We develop or provide the requested service.',
    'Testing and Delivery' => 'We review the completed work and deliver your solution.',
];

const STATUSES = ['New', 'Reviewing', 'Quotation Sent', 'Accepted', 'Rejected', 'Completed'];

const PROJECT_CATEGORIES = [
    'business-website' => 'Business Website',
    'web-application' => 'Web Application',
    'custom-system' => 'Custom System',
    'it-support' => 'Computer and IT Support',
];

const SAMPLE_PROJECTS = [
    [
        'title' => 'Small Business Website',
        'category' => 'business-website',
        'description' => 'A concept for a small business site with service pages and customer inquiries.',
        'details' => 'This sample illustrates a responsive homepage, a service catalog, and a contact form that gives visitors a clear next step.',
        'technologies' => 'HTML, CSS, JavaScript',
        'image_url' => 'assets/web-development.webp',
        'featured' => 1,
    ],
    [
        'title' => 'Service Request Portal',
        'category' => 'web-application',
        'description' => 'A web application concept for submitting and tracking service requests.',
        'details' => 'This sample illustrates an inquiry workflow with customer-facing forms and an internal queue for managing requests.',
        'technologies' => 'PHP, MySQL, JavaScript',
        'image_url' => 'assets/technology-hero.webp',
        'featured' => 1,
    ],
    [
        'title' => 'Inventory Management System',
        'category' => 'custom-system',
        'description' => 'A system concept for tracking stock levels, item records, and changes.',
        'details' => 'This sample illustrates an internal dashboard that groups inventory records, tracks updates, and highlights items with low stock.',
        'technologies' => 'PHP, MySQL',
        'image_url' => 'assets/web-development.webp',
        'featured' => 0,
    ],
    [
        'title' => 'Workstation Diagnostics and Upgrade',
        'category' => 'it-support',
        'description' => 'An example of how we diagnose computer problems and plan an upgrade.',
        'details' => 'This sample outlines a typical engagement, including component checks, evaluation of upgrade options, installation, and testing.',
        'technologies' => 'PC hardware, storage diagnostics, operating system tools',
        'image_url' => 'assets/it-support.webp',
        'featured' => 1,
    ],
];

const ADDITIONAL_SAMPLE_PROJECTS = [
    [
        'title' => 'Online Storefront',
        'category' => 'business-website',
        'description' => 'A sample shop with a product catalog, product pages, and a checkout flow for a small retailer.',
        'details' => 'This concept shows how customers could browse products, check availability, add items to their cart, and place an order. Stock tracking and order management can be tailored to the business.',
        'technologies' => 'PHP, MySQL, JavaScript',
        'image_url' => 'assets/sample-storefront.webp',
        'featured' => 1,
    ],
    [
        'title' => 'Appointment Scheduling Portal',
        'category' => 'web-application',
        'description' => 'A sample booking portal for a business that offers appointments.',
        'details' => 'This concept shows how a client business could publish service availability, accept booking requests, and manage appointments through a staff calendar.',
        'technologies' => 'PHP, MySQL, JavaScript',
        'image_url' => 'assets/sample-booking.webp',
        'featured' => 1,
    ],
];
