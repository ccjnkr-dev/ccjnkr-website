<?php
declare(strict_types=1);

const FOUNDERS = [
    'Albert Kent Parantar' => ['role' => 'Founder'],
    'Ralph Ian Noynay' => ['role' => 'Co-Founder'],
    'Charles Tayco' => ['role' => 'Co-Founder'],
    'Cyrus Kent Degamo' => [
        'role' => 'Co-Founder',
        'linkedin' => 'https://www.linkedin.com/in/cyrus-degamo-b2687a402/',
        'photo' => 'cyrus-kent-degamo.webp',
    ],
    'Nathaniel Padillo' => ['role' => 'Co-Founder'],
    'John Rafhael Malicay' => ['role' => 'Co-Founder'],
];

const SERVICES = [
    'website-development' => [
        'name' => 'Website Development',
        'icon' => 'web',
        'image' => 'web-development.webp',
        'image_alt' => 'Website layouts displayed on a laptop and phone',
        'description' => 'We build and maintain business websites, online stores, booking systems and custom web applications.',
        'features' => [
            'Business Website Development', 'E-commerce Website Development',
            'Custom Web Applications', 'Online Systems Development',
            'Appointment and Booking System Development', 'Website Maintenance',
        ],
        'benefits' => [
            'Help customers find your services and contact details online.',
            'Build online tools around the way your business handles bookings, orders and inquiries.',
            'Give visitors a website they can use on phones, tablets and computers.',
        ],
    ],
    'it-support' => [
        'name' => 'Computer and IT Support',
        'icon' => 'support',
        'image' => 'it-support.webp',
        'image_alt' => 'Hands working on a desktop computer at a technical workbench',
        'description' => 'We troubleshoot computer problems, upgrade hardware, install software and operating systems, and maintain computers.',
        'features' => [
            'Computer Troubleshooting', 'Hardware Installation and Upgrades',
            'Software Installation', 'Operating System Installation',
            'Computer Maintenance', 'Technical Support',
        ],
        'benefits' => [
            'Find out what is causing a computer problem and what it takes to fix it.',
            'Choose hardware upgrades and software that suit how you use your computer.',
            'Keep your computers running reliably with regular maintenance.',
        ],
    ],
];

const INQUIRY_SERVICES = [
    'website-development' => 'Website Development',
    'it-support' => 'Computer and IT Support',
    'other' => 'Other Inquiry',
];

const ADVANTAGES = [
    'Upfront Estimates' => 'We explain the work involved and the estimated cost before we start.',
    'Clear Advice' => 'Ask questions about your website, software or hardware and get explanations in plain language.',
    'Planning Around Your Budget' => 'We plan your website or computer upgrade around your requirements and budget.',
    'Diagnosis Before Upgrades' => 'We check hardware and software to identify problems before recommending changes.',
    'Review Before Handover' => 'We test the work and review what is ready to deliver with you.',
];

const PROCESS = [
    'Inquiry' => 'Tell us about the site you want to build or the computer issue you need help with.',
    'Consultation' => 'We discuss what your project needs and answer your questions.',
    'Planning and Quote' => 'You receive an outline of the work and an estimated cost.',
    'Implementation' => 'Once we agree on the work, we start building or troubleshooting.',
    'Testing and Delivery' => 'Before handover, we test the website or computer and review the results with you.',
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
        'description' => 'A small business website with service pages and a contact form.',
        'details' => 'Visitors could browse a homepage and service catalog on a phone or desktop, then send an inquiry using the contact form.',
        'technologies' => 'HTML, CSS, JavaScript',
        'image_url' => 'assets/web-development.webp',
        'featured' => 1,
    ],
    [
        'title' => 'Service Request Portal',
        'category' => 'web-application',
        'description' => 'An online portal for customers to submit service requests and track their status.',
        'details' => 'Customers could send their requests through a web form. Staff could review and manage them from an internal queue.',
        'technologies' => 'PHP, MySQL, JavaScript',
        'image_url' => 'assets/technology-hero.webp',
        'featured' => 1,
    ],
    [
        'title' => 'Inventory Management System',
        'category' => 'custom-system',
        'description' => 'An inventory system for tracking products, stock levels and changes.',
        'details' => 'Staff could manage item records, track stock changes and see which products are running low through a dashboard.',
        'technologies' => 'PHP, MySQL',
        'image_url' => 'assets/web-development.webp',
        'featured' => 0,
    ],
    [
        'title' => 'Workstation Diagnostics and Upgrade',
        'category' => 'it-support',
        'description' => 'Example of a computer diagnostic and hardware upgrade.',
        'details' => 'We would check the computer’s components, review suitable upgrade options, install the agreed hardware and test the computer.',
        'technologies' => 'PC hardware, storage diagnostics, operating system tools',
        'image_url' => 'assets/it-support.webp',
        'featured' => 1,
    ],
];

const ADDITIONAL_SAMPLE_PROJECTS = [
    [
        'title' => 'Online Storefront',
        'category' => 'business-website',
        'description' => 'An online shop with product pages, a shopping cart and checkout for a small retailer.',
        'details' => 'Customers could browse the catalog, check availability and place orders. Stock tracking and order management could be built around the retailer’s process.',
        'technologies' => 'PHP, MySQL, JavaScript',
        'image_url' => 'assets/sample-storefront.webp',
        'featured' => 1,
    ],
    [
        'title' => 'Appointment Scheduling Portal',
        'category' => 'web-application',
        'description' => 'A booking website where customers can request appointments.',
        'details' => 'The business could publish available appointment times and accept bookings online. Staff could then manage appointments through a calendar.',
        'technologies' => 'PHP, MySQL, JavaScript',
        'image_url' => 'assets/sample-booking.webp',
        'featured' => 1,
    ],
];
