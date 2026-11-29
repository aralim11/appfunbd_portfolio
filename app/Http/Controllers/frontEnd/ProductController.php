<?php

namespace App\Http\Controllers\frontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Central product catalogue used for both the homepage Products
     * section and each product's dedicated SEO landing page.
     */
    public static function catalogue(): array
    {
        return [
            'crm-software' => [
                'code' => 'CRM',
                'image' => 'products/crm-software-bangladesh',
                'image_alt' => 'CRM software in Bangladesh by AppFunBD — sales pipeline dashboard with contacts, deals and follow-up reminders',
                'accent' => '#2563eb',
                'title' => 'CRM — Customer Relationship Management System',
                'h1' => 'CRM Software Development in Bangladesh',
                'meta_title' => 'CRM Software Development in Bangladesh | AppFunBD',
                'meta_description' => 'Custom CRM software built with Laravel & PHP to manage leads, customers, and sales pipelines for businesses in Bangladesh. Get a free demo.',
                'intro' => "AppFunBD builds custom CRM (Customer Relationship Management) software that centralizes your customer data, sales pipeline, and communication history in one dashboard. Built on Laravel and PHP, it's designed to scale with your sales team and integrate with the tools you already use.",
                'features' => [
                    ['title' => 'Contact & Company Management', 'description' => 'Store every customer interaction, contact detail, and company profile in one searchable database.'],
                    ['title' => 'Sales Pipeline Tracking', 'description' => 'Visualize deals by stage, assign owners, and forecast revenue with a drag-and-drop pipeline view.'],
                    ['title' => 'Task & Follow-Up Reminders', 'description' => 'Automatic reminders keep your sales team on top of every follow-up call and email.'],
                    ['title' => 'Reporting Dashboard', 'description' => 'Real-time reports on conversion rates, deal value, and team performance.'],
                    ['title' => 'Customer Interaction History', 'description' => 'Every call, email, WhatsApp message and note with a customer on one timeline.'],
                    ['title' => 'Lead Source Tracking', 'description' => 'Know which channel — Facebook ads, website or referrals — brings each lead and sale.'],
                ],
                'tech' => ['Laravel', 'MySQL', 'jQuery', 'Bootstrap', 'REST API'],
                'faqs' => [
                    ['q' => 'How long does it take to build a custom CRM?', 'a' => 'A standard CRM build typically takes 3–6 weeks depending on the number of modules and integrations required.'],
                    ['q' => 'Can the CRM integrate with WhatsApp or email?', 'a' => 'Yes — we commonly integrate CRMs with WhatsApp Business API, email (SMTP), and n8n automation workflows for lead capture.'],
                    ['q' => 'Is the CRM hosted, or do I own the source code?', 'a' => "You own the full source code and can host it on your own server or ours — there's no vendor lock-in."],
                ],
                'related' => ['lead-management', 'order-management'],
                'demo_link' => null,
            ],
            'lead-management' => [
                'code' => 'LMS',
                'image' => 'products/lead-management-system',
                'image_alt' => 'Lead management system by AppFunBD — lead inbox with Facebook, website and phone leads, auto-assignment and conversion rate',
                'accent' => '#7c3aed',
                'title' => 'Lead Management System',
                'h1' => 'Lead Management System Development',
                'meta_title' => 'Lead Management System Development | AppFunBD',
                'meta_description' => 'Custom lead management software to capture, assign, and track sales leads from multiple channels in one dashboard. Built with Laravel.',
                'intro' => 'Stop losing leads in spreadsheets and inboxes. Our Lead Management System captures leads from your website, Facebook, and WhatsApp, automatically assigns them to your sales team, and tracks every follow-up until the deal closes.',
                'features' => [
                    ['title' => 'Multi-Channel Lead Capture', 'description' => 'Pull leads in from web forms, Facebook Lead Ads, and WhatsApp into one queue.'],
                    ['title' => 'Automatic Assignment', 'description' => 'Route new leads to the right sales rep based on rules you define.'],
                    ['title' => 'Status & Follow-Up Tracking', 'description' => 'See exactly where every lead stands — new, contacted, qualified, or converted.'],
                    ['title' => 'Source & Performance Reports', 'description' => 'Know which channels bring in your best leads.'],
                ],
                'tech' => ['Laravel', 'MySQL', 'jQuery', 'Bootstrap'],
                'faqs' => [
                    ['q' => 'Can it capture leads automatically from Facebook or WhatsApp?', 'a' => 'Yes, using n8n automation and the Facebook/WhatsApp APIs, new leads can be pushed into the system in real time without manual entry.'],
                    ['q' => 'Can multiple sales agents use it at once?', 'a' => 'Yes, the system supports role-based access so managers and agents each see only what they need.'],
                    ['q' => 'Do you provide training after delivery?', 'a' => 'Yes, we include onboarding and documentation so your team can start using it immediately.'],
                ],
                'related' => ['crm-software', 'call-center'],
                'demo_link' => null,
            ],
            'pos-system' => [
                'code' => 'POS',
                'image' => 'products/pos-software-bangladesh',
                'image_alt' => 'POS software in Bangladesh by AppFunBD — point of sale billing dashboard with daily sales, invoices, profit and low-stock alert',
                'accent' => '#059669',
                'title' => 'POS — Point of Sale System',
                'h1' => 'POS (Point of Sale) System Development',
                'meta_title' => 'POS System Development for Retail | AppFunBD',
                'meta_description' => 'Custom point-of-sale (POS) software for retail and shop billing, inventory tracking, and daily sales reports. Fast checkout, built with Laravel.',
                'intro' => "A point-of-sale system built for speed at the counter. Ring up sales, manage inventory in real time, and get a clear daily sales report without juggling paper receipts or spreadsheets.",
                'features' => [
                    ['title' => 'Fast Billing & Checkout', 'description' => 'Barcode-ready billing screen designed for quick, error-free transactions.'],
                    ['title' => 'Real-Time Inventory Sync', 'description' => "Stock levels update automatically with every sale, so you always know what's in the shop."],
                    ['title' => 'Multi-User & Multi-Shop Support', 'description' => 'Run the same POS across multiple counters or branch locations.'],
                    ['title' => 'Daily Sales & Profit Reports', 'description' => 'End-of-day reports on revenue, best-selling items, and profit margins.'],
                ],
                'tech' => ['Laravel', 'MySQL', 'jQuery', 'Bootstrap'],
                'faqs' => [
                    ['q' => 'Does the POS work offline?', 'a' => 'We can build offline-first support that syncs to the server once the connection is back, depending on your requirements.'],
                    ['q' => 'Can it print receipts?', 'a' => 'Yes, it supports thermal receipt printers commonly used in retail shops in Bangladesh.'],
                    ['q' => 'Can I track multiple shop branches from one system?', 'a' => 'Yes, the POS supports multi-branch inventory and sales reporting from a single admin dashboard.'],
                ],
                'related' => ['order-management', 'crm-software'],
                'demo_link' => null,
            ],
            'order-management' => [
                'code' => 'OMS',
                'image' => 'products/order-management-system',
                'image_alt' => 'Order management system by AppFunBD — order tracking dashboard with shipped, packed and delivered orders and SMS alerts',
                'accent' => '#d97706',
                'title' => 'Order Management System',
                'h1' => 'Order Management System Development',
                'meta_title' => 'Order Management System Development | AppFunBD',
                'meta_description' => 'Custom order management software to track orders from placement to delivery, sync inventory, and automate customer notifications.',
                'intro' => "Manage every order from the moment it's placed to the moment it's delivered. Our Order Management System keeps inventory, staff, and customers in sync with real-time status updates and automated notifications.",
                'features' => [
                    ['title' => 'Order Lifecycle Tracking', 'description' => 'Follow every order through pending, processing, shipped, and delivered stages.'],
                    ['title' => 'Inventory Sync', 'description' => 'Stock automatically adjusts as orders are placed, cancelled, or returned.'],
                    ['title' => 'Automated Notifications', 'description' => 'SMS, email, or WhatsApp alerts keep customers and staff updated on order status.'],
                    ['title' => 'Vendor & Supplier Management', 'description' => 'Track purchase orders and supplier deliveries alongside customer orders.'],
                ],
                'tech' => ['Laravel', 'MySQL', 'jQuery', 'Bootstrap', 'Webhook Integration'],
                'faqs' => [
                    ['q' => 'Can it integrate with courier services for delivery tracking?', 'a' => 'Yes, we can integrate local courier APIs (e.g. Pathao, Steadfast) for real-time delivery status.'],
                    ['q' => 'Can customers track their own orders online?', 'a' => "Yes, we can add a customer-facing order tracking page linked to their order ID or phone number."],
                    ['q' => 'Does it work for both retail and wholesale orders?', 'a' => 'Yes, the system can be configured for B2C retail orders, B2B wholesale orders, or both.'],
                ],
                'related' => ['pos-system', 'complaint-management'],
                'demo_link' => null,
            ],
            'call-center' => [
                'code' => 'CCS',
                'image' => 'products/call-center-management-software',
                'image_alt' => 'Call center management software by AppFunBD — live call queue with agent status, ticket escalation and answered-call rate',
                'accent' => '#db2777',
                'title' => 'Call Center Solution',
                'h1' => 'Call Center Management Software',
                'meta_title' => 'Call Center Software Solution | AppFunBD',
                'meta_description' => 'Custom call center management system to log calls, manage agents, and track support tickets for faster resolution. Built with Laravel.',
                'intro' => 'Give your support team one place to log calls, manage agents, and resolve tickets. Our Call Center Solution replaces scattered call logs and spreadsheets with a structured system built around your workflow.',
                'features' => [
                    ['title' => 'Call Logging & History', 'description' => 'Record call details, duration, and outcome against every customer profile.'],
                    ['title' => 'Agent & Queue Management', 'description' => 'Assign calls to available agents and monitor workload in real time.'],
                    ['title' => 'Ticket Escalation', 'description' => 'Escalate unresolved issues to the right department automatically.'],
                    ['title' => 'Performance Dashboards', 'description' => 'Track average handling time, resolution rate, and agent performance.'],
                ],
                'tech' => ['Laravel', 'MySQL', 'jQuery', 'Bootstrap'],
                'faqs' => [
                    ['q' => 'Can it integrate with an IP phone system (VoIP)?', 'a' => 'Yes, we can integrate VoIP/IP-PBX systems to log calls automatically as they happen.'],
                    ['q' => 'Can agents see customer history during a call?', 'a' => 'Yes, the agent screen pulls up full customer and order history the moment a call is logged.'],
                    ['q' => 'Is it suitable for a small support team?', 'a' => 'Yes, the system scales from a 2-person support desk to a full call center floor.'],
                ],
                'related' => ['complaint-management', 'lead-management'],
                'demo_link' => null,
            ],
            'complaint-management' => [
                'code' => 'CMS',
                'image' => 'products/complaint-management-system',
                'image_alt' => 'Complaint management system by AppFunBD — complaint tracking dashboard with priority, status and customer notifications',
                'accent' => '#0ea5e9',
                'title' => 'Complaint Management System',
                'h1' => 'Complaint Management System Development',
                'meta_title' => 'Complaint Management System | AppFunBD',
                'meta_description' => 'Custom complaint management software so customers can submit and track complaints online while your team resolves issues from one dashboard.',
                'intro' => 'Let customers submit complaints online instead of calling repeatedly for updates. Our Complaint Management System gives your team one dashboard to prioritize, assign, and resolve every ticket — with full visibility for the customer.',
                'features' => [
                    ['title' => 'Online Complaint Submission', 'description' => 'Customers submit complaints through a simple web form, no account required.'],
                    ['title' => 'Priority & Status Tracking', 'description' => 'Categorize complaints by urgency and track them from open to resolved.'],
                    ['title' => 'Team Assignment', 'description' => 'Route complaints to the right department or staff member automatically.'],
                    ['title' => 'Customer Status Updates', 'description' => 'Customers can check their complaint status anytime using a reference number.'],
                ],
                'tech' => ['Laravel', 'MySQL', 'jQuery', 'Bootstrap'],
                'faqs' => [
                    ['q' => "Can customers check their complaint status without logging in?", 'a' => "Yes, we build a simple reference-number lookup so customers don't need an account."],
                    ['q' => 'Can it send SMS or email updates automatically?', 'a' => 'Yes, status changes can trigger automatic SMS or email notifications to the customer.'],
                    ['q' => 'Is there a live demo available?', 'a' => 'Yes — you can try the live demo linked on this page.'],
                ],
                'related' => ['call-center', 'order-management'],
                'demo_link' => 'https://soft.appfunbd.com/complain_management/public/',
            ],
            'landing-page-design' => [
                'code' => 'LPD',
                'image' => 'products/landing-page-design-bangladesh',
                'image_alt' => 'Landing page design in Bangladesh by AppFunBD — mobile landing page with order form, WhatsApp button and Facebook Pixel tracking',
                'accent' => '#f97316',
                'title' => 'Landing Page Design',
                'h1' => 'Landing Page Design & Development in Bangladesh',
                'meta_title' => 'Landing Page Design in Bangladesh | AppFunBD',
                'meta_description' => 'High-converting landing page design for product sales, Facebook ads, and lead generation. Fast, mobile-first, SEO-ready pages with order forms in Bangladesh.',
                'intro' => "Running Facebook or Google ads to a slow, generic page wastes your ad budget. AppFunBD designs fast, mobile-first landing pages built around a single goal — a product order, a lead form, or a WhatsApp inquiry — with clear copy, trust signals, and a checkout or order form that works the first time.",
                'features' => [
                    ['title' => 'Conversion-Focused Design', 'description' => 'One clear call to action, benefit-driven sections, reviews, and urgency elements designed to turn visitors into buyers.'],
                    ['title' => 'Mobile-First & Fast Loading', 'description' => 'Most ad traffic in Bangladesh is mobile, so every page is optimized for small screens and loads in under a few seconds.'],
                    ['title' => 'Built-In Order Form', 'description' => 'Collect name, phone, address, and quantity with Cash on Delivery — orders land straight in your dashboard or email.'],
                    ['title' => 'Facebook Pixel & Conversion API', 'description' => 'Meta Pixel, Conversion API, and Google Analytics set up so your ads optimize for real purchases.'],
                    ['title' => 'WhatsApp & Call Buttons', 'description' => 'Floating WhatsApp chat and click-to-call buttons for customers who prefer to talk before ordering.'],
                    ['title' => 'SEO-Ready Structure', 'description' => 'Proper headings, meta tags, schema markup, and image optimization so the page can rank on Google too.'],
                ],
                'tech' => ['Laravel', 'WordPress', 'Elementor', 'HTML5', 'CSS3', 'JavaScript', 'Meta Pixel'],
                'faqs' => [
                    ['q' => 'How long does it take to build a landing page?', 'a' => 'A single product landing page is usually ready in 3–7 days, depending on content and the number of sections.'],
                    ['q' => 'Can the landing page take orders with Cash on Delivery?', 'a' => 'Yes — we add an order form with Cash on Delivery, and can also integrate bKash, Nagad, or SSLCommerz for online payment.'],
                    ['q' => 'Will you set up Facebook Pixel for my ads?', 'a' => 'Yes, we install Meta Pixel and the Conversion API so purchase and lead events are tracked accurately for your ad campaigns.'],
                    ['q' => 'Do you write the content for the landing page?', 'a' => 'We can write sales copy in Bangla or English based on your product details, or use content you provide.'],
                ],
                'related' => ['ecommerce-website', 'order-management'],
                'demo_link' => null,
            ],
            'ecommerce-website' => [
                'code' => 'ECM',
                'image' => 'products/ecommerce-website-bangladesh',
                'image_alt' => 'E-commerce website in Bangladesh by AppFunBD — online shop with product catalogue, cart, bKash payment and courier integration',
                'accent' => '#14b8a6',
                'title' => 'E-Commerce Website',
                'h1' => 'E-Commerce Website Development in Bangladesh',
                'meta_title' => 'E-Commerce Website Development in Bangladesh | AppFunBD',
                'meta_description' => 'Custom e-commerce website with bKash, Nagad & SSLCommerz payment, courier integration, inventory and order management. Launch your online shop in Bangladesh.',
                'intro' => "Sell online with a fast, secure e-commerce website built for the Bangladesh market. From product catalogue and cart to bKash, Nagad, and SSLCommerz payments, courier booking with Pathao or Steadfast, and a full admin panel — we build online shops that are easy for customers to buy from and easy for you to manage.",
                'features' => [
                    ['title' => 'Product Catalogue & Variants', 'description' => 'Unlimited products with categories, size/color variants, stock levels, discounts, and product image galleries.'],
                    ['title' => 'Local Payment Gateways', 'description' => 'Accept payments via bKash, Nagad, Rocket, SSLCommerz cards, and Cash on Delivery.'],
                    ['title' => 'Courier Integration', 'description' => 'Book deliveries and track parcels with Pathao, Steadfast, RedX, or other local courier APIs directly from the admin panel.'],
                    ['title' => 'Order & Inventory Management', 'description' => 'Track every order from placement to delivery, with automatic stock updates and low-stock alerts.'],
                    ['title' => 'Customer Accounts & SMS Alerts', 'description' => 'Customer login, order history, wishlist, plus SMS and email notifications for order confirmation and delivery.'],
                    ['title' => 'SEO & Marketing Tools', 'description' => 'SEO-friendly product URLs, schema markup, coupon codes, Facebook Pixel, and Google Analytics built in.'],
                ],
                'tech' => ['Laravel', 'WordPress', 'WooCommerce', 'MySQL', 'REST API', 'SSLCommerz', 'bKash API'],
                'faqs' => [
                    ['q' => 'How much does an e-commerce website cost in Bangladesh?', 'a' => 'Cost depends on the number of features, payment gateways, and integrations you need. Contact us for a free consultation and a fixed-price quote.'],
                    ['q' => 'Which payment methods can I accept?', 'a' => 'We integrate bKash, Nagad, Rocket, SSLCommerz (cards and mobile banking), and Cash on Delivery.'],
                    ['q' => 'Should I use WooCommerce or a custom Laravel store?', 'a' => 'WooCommerce is faster and more affordable for small to medium shops; a custom Laravel store is better for large catalogues, multi-vendor marketplaces, or unique business logic. We help you choose.'],
                    ['q' => 'Can I manage products and orders myself?', 'a' => 'Yes, you get an easy admin panel to add products, update prices, process orders, and view sales reports — plus training after launch.'],
                ],
                'related' => ['landing-page-design', 'order-management', 'pos-system'],
                'demo_link' => null,
            ],
            'school-management-website' => [
                'code' => 'SCH',
                'image' => 'products/school-management-software-website',
                'image_alt' => 'School management software and school website in Bangladesh by AppFunBD — dashboard with students, attendance, results and fees',
                'accent' => '#4f46e5',
                'title' => 'School Website & Management System',
                'h1' => 'School Website & School Management Software in Bangladesh',
                'meta_title' => 'School Website & Software in Bangladesh | AppFunBD',
                'meta_description' => 'Dynamic school website with student management, online admission, results, fees, attendance and guardian SMS. Built for schools and colleges in Bangladesh.',
                'intro' => "Give your school a professional online presence and a complete digital management system in one. Our school website and management software handles online admission, student records, attendance, exam results, fee collection, and SMS notices to guardians — designed for schools and colleges across Bangladesh.",
                'features' => [
                    ['title' => 'Dynamic School Website', 'description' => 'Notice board, teacher profiles, photo gallery, class routine, and institution information that staff can update anytime.'],
                    ['title' => 'Online Admission', 'description' => 'Students apply online, upload documents, and pay the admission fee — admin reviews and approves from the dashboard.'],
                    ['title' => 'Student & Teacher Management', 'description' => 'Complete student profiles, class/section assignment, teacher records, and ID card generation.'],
                    ['title' => 'Exam & Result Management', 'description' => 'Enter marks, auto-calculate GPA, publish results online, and print mark sheets and tabulation sheets.'],
                    ['title' => 'Fee Collection & Accounts', 'description' => 'Track monthly fees, dues, and payments with bKash/Nagad online payment and printable receipts.'],
                    ['title' => 'Attendance & Guardian SMS', 'description' => 'Daily attendance with automatic SMS to guardians for absence, results, notices, and fee reminders.'],
                ],
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap', 'jQuery', 'SMS API'],
                'faqs' => [
                    ['q' => 'Can teachers and staff update the website themselves?', 'a' => 'Yes, the admin panel lets authorized staff publish notices, update the gallery, and manage content without any coding.'],
                    ['q' => 'Does it support Bangla?', 'a' => 'Yes, the website and management panel fully support Bangla and English content.'],
                    ['q' => 'Can guardians check results and pay fees online?', 'a' => 'Yes, guardians can view results using the student ID and pay fees online through bKash, Nagad, or SSLCommerz.'],
                    ['q' => 'Is SMS notification included?', 'a' => 'Yes, the system integrates with our bulk SMS service to send attendance, result, and notice alerts to guardians.'],
                ],
                'related' => ['madrasa-management-website', 'custom-business-solution'],
                'demo_link' => null,
            ],
            'madrasa-management-website' => [
                'code' => 'MDR',
                'image' => 'products/madrasa-management-software-website',
                'image_alt' => 'Madrasa management software and madrasa website by AppFunBD — dashboard with Hifz progress, exams, boarding fees and donations',
                'accent' => '#15803d',
                'title' => 'Madrasa Website & Management System',
                'h1' => 'Madrasa Website & Madrasa Management Software in Bangladesh',
                'meta_title' => 'Madrasa Website & Software in Bangladesh | AppFunBD',
                'meta_description' => 'Madrasa website and management software for Qawmi & Alia madrasas — admission, Hifz progress, results, fees, donations and guardian SMS in Bangla.',
                'intro' => "A complete digital solution built for Qawmi, Alia, Hafizia, and Nurani madrasas. Manage student admission, Hifz and Kitab class progress, exams, monthly fees, boarding, and donations from one system — with a beautiful website to share notices and information with guardians and the community.",
                'features' => [
                    ['title' => 'Madrasa Website', 'description' => 'Notices, teacher (Ustaz) profiles, department info, photo gallery, and events in Bangla, English, and Arabic.'],
                    ['title' => 'Student Admission & Profiles', 'description' => 'Online or office admission with full student and guardian details for Nurani, Hifz, Kitab, Ibtedayi, Dakhil, and Alim levels.'],
                    ['title' => 'Hifz Progress Tracking', 'description' => 'Track daily Sabak, Sabki, and Manzil, Para completion, and revision progress for every Hifz student.'],
                    ['title' => 'Exam & Result Management', 'description' => 'Custom exam structures for Qawmi Board and Alia curricula, with result publishing and printable mark sheets.'],
                    ['title' => 'Fees, Boarding & Accounts', 'description' => 'Monthly tuition, boarding (hostel) and meal charges, dues tracking, and a complete income-expense ledger.'],
                    ['title' => 'Donation & Zakat Management', 'description' => 'Record and receipt donations, Zakat, Sadaqah, and Lillah funds with online bKash/Nagad collection and donor reports.'],
                ],
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap', 'jQuery', 'SMS API'],
                'faqs' => [
                    ['q' => 'Is this suitable for both Qawmi and Alia madrasas?', 'a' => 'Yes, class levels, subjects, and exam structures are configurable for Qawmi, Alia, Hafizia, and Nurani madrasas.'],
                    ['q' => 'Does the software support Bangla and Arabic?', 'a' => 'Yes, the website and management panel support Bangla, English, and Arabic text.'],
                    ['q' => 'Can we collect donations online?', 'a' => 'Yes, donors can contribute via bKash, Nagad, or SSLCommerz, and every donation is recorded with an automatic receipt.'],
                    ['q' => 'Can guardians get SMS updates?', 'a' => 'Yes, guardians receive SMS for attendance, results, fee dues, and important madrasa notices.'],
                ],
                'related' => ['school-management-website', 'custom-business-solution'],
                'demo_link' => null,
            ],
            'custom-business-solution' => [
                'code' => 'CBS',
                'image' => 'products/custom-business-software-development',
                'image_alt' => 'Custom business software development by AppFunBD — operations dashboard with inventory, HR, accounts and n8n automation modules',
                'accent' => '#ef4444',
                'title' => 'Custom Business Software Solution',
                'h1' => 'Custom Business Software Development',
                'meta_title' => 'Custom Business Software Development | AppFunBD',
                'meta_description' => 'Tailor-made business management software built around your exact workflow using Laravel & PHP — from requirement discovery to launch.',
                'intro' => "Not every business fits a template. If your workflow doesn't match an off-the-shelf CRM, POS, or management system, we design and build custom business software from scratch around exactly how you work.",
                'features' => [
                    ['title' => 'Requirement Discovery', 'description' => 'We map your current workflow before writing a single line of code, so the system fits how you actually work.'],
                    ['title' => 'Custom Modules', 'description' => 'Build only the modules you need — inventory, HR, accounting, scheduling, or anything specific to your industry.'],
                    ['title' => 'Third-Party Integrations', 'description' => 'Connect to payment gateways, SMS gateways, accounting tools, or existing internal systems via REST APIs.'],
                    ['title' => 'Ongoing Support', 'description' => 'Post-launch maintenance and feature additions as your business grows.'],
                ],
                'tech' => ['Laravel', 'PHP', 'MySQL', 'REST API', 'n8n'],
                'faqs' => [
                    ['q' => 'How do you estimate cost and timeline for a custom project?', 'a' => 'We start with a short discovery call to understand your requirements, then provide a fixed-scope quote and timeline before any work begins.'],
                    ['q' => 'Can you rebuild or extend an existing system?', 'a' => 'Yes, we regularly take over, refactor, or extend existing PHP/Laravel systems built by other developers.'],
                    ['q' => 'Do you sign an NDA for custom projects?', 'a' => "Yes, we're happy to sign an NDA before discussing your business requirements in detail."],
                ],
                'related' => ['crm-software', 'order-management'],
                'demo_link' => null,
            ],
        ];
    }

    public function show(Request $request, string $slug)
    {
        $catalogue = self::catalogue();

        abort_unless(isset($catalogue[$slug]), 404);

        $product = $catalogue[$slug] + ['slug' => $slug];

        $relatedProducts = collect($product['related'])
            ->map(fn ($relatedSlug) => ($catalogue[$relatedSlug] ?? null) ? $catalogue[$relatedSlug] + ['slug' => $relatedSlug] : null)
            ->filter()
            ->values()
            ->all();

        return view('frontEnd.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'allProducts' => collect($catalogue)->map(fn ($item, $itemSlug) => $item + ['slug' => $itemSlug])->values()->all(),
        ]);
    }
}
