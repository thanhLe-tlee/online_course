-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 12:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online_course_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `careers`
--

CREATE TABLE `careers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `careers`
--

INSERT INTO `careers` (`id`, `name`, `created_at`) VALUES
(1, 'Data Analyst', '2026-05-03 01:34:30'),
(2, 'Project Manager', '2026-05-03 01:34:30'),
(3, 'Cyber Security Analyst', '2026-05-03 01:34:30'),
(4, 'Data Scientist', '2026-05-03 01:34:30'),
(5, 'Business Intelligence Analyst', '2026-05-03 01:34:30'),
(6, 'Digital Marketing Specialist', '2026-05-03 01:34:30'),
(7, 'UI/UX Designer', '2026-05-03 01:34:30'),
(8, 'Machine Learning Engineer', '2026-05-03 01:34:30'),
(9, 'Social Media Specialist', '2026-05-03 01:34:30'),
(10, 'Computer Support Specialist', '2026-05-03 01:34:30'),
(11, 'Full-Stack Developer', '2026-05-03 01:34:30'),
(12, 'Business Manager', '2026-05-03 01:34:30');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Data Science', '2026-05-02 15:23:24'),
(2, 'Web Development', '2026-05-02 15:23:24'),
(3, 'AI & Machine Learning', '2026-05-02 15:23:24'),
(4, 'Business', '2026-05-02 15:23:24'),
(5, 'Cybersecurity', '2026-05-03 04:33:11'),
(6, 'Cloud Computing', '2026-05-03 04:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rating` decimal(3,2) DEFAULT 0.00,
  `category_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `enroll_count` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `price`, `rating`, `category_id`, `location_id`, `instructor_id`, `created_at`, `updated_at`, `thumbnail_url`, `enroll_count`) VALUES
(1, 'Google Data Analytics', 'Learn data analysis from the ground up and build a portfolio.', 29.99, 4.80, 1, 1, 1, '2026-05-02 15:23:24', '2026-05-02 15:42:55', 'images/courses/data-analytics.jpg', 1820),
(2, 'Foundations: Data, Data, Everywhere', 'Build your data foundations with modern tools.', 19.99, 4.70, 1, 2, 1, '2026-05-02 15:23:24', '2026-05-02 15:43:04', 'images/courses/data-foundations.jpg', 1640),
(3, 'Modern React Patterns', 'Build scalable interfaces with modern React patterns.', 39.99, 4.90, 2, 1, 1, '2026-05-02 15:23:24', '2026-05-02 15:43:10', 'images/courses/react-patterns.jpg', 980),
(4, 'Full-Stack Web Development', 'Learn HTML, CSS, JavaScript, and backend fundamentals.', 49.99, 4.80, 2, 3, 1, '2026-05-02 15:23:24', '2026-05-02 15:43:16', 'images/courses/fullstack.png', 1420),
(5, 'AI Essentials', 'Understand AI concepts and practical applications.', 59.99, 4.60, 3, 2, 1, '2026-05-02 15:23:24', '2026-05-02 15:43:21', 'images/courses/ai-essentials.jpg', 2110),
(6, 'Business Strategy Basics', 'Master the building blocks of modern business strategy.', 34.99, 4.50, 4, 1, 1, '2026-05-02 15:23:24', '2026-05-02 15:43:26', 'images/courses/business-strategy.jpeg', 870),
(7, 'Python Data Cleaning Lab', 'Clean messy datasets with pandas and practical workflows.', 39.99, 4.60, 1, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/python-data-cleaning-lab.jpg', 410),
(8, 'SQL for Data Reporting', 'Build business reports with joins, subqueries, and CTEs.', 34.99, 4.50, 1, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/sql-for-data-reporting.jpg', 520),
(9, 'Statistics for Product Teams', 'Apply descriptive and inferential statistics to product decisions.', 44.99, 4.70, 1, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/statistics-for-product-teams.jpg', 300),
(10, 'Excel to Power BI Journey', 'Transform Excel skills into modern dashboard building with Power BI.', 29.99, 4.40, 1, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/excel-to-powerbi-journey.jpg', 650),
(11, 'Data Visualization Storytelling', 'Design charts that communicate trends and insights clearly.', 42.99, 4.80, 1, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/data-visualization-storytelling.jpg', 280),
(12, 'Customer Analytics Fundamentals', 'Analyze acquisition, retention, and churn with real metrics.', 46.99, 4.60, 1, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/customer-analytics-fundamentals.jpg', 230),
(13, 'A B Testing from Scratch', 'Plan, run, and evaluate reliable product experiments.', 41.99, 4.70, 1, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ab-testing-from-scratch.jpg', 360),
(14, 'Predictive Modeling with Python', 'Train baseline predictive models for tabular business data.', 59.99, 4.80, 1, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/predictive-modeling-with-python.jpg', 210),
(15, 'Feature Engineering Workshop', 'Create better model inputs using practical feature techniques.', 54.99, 4.70, 1, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/feature-engineering-workshop.jpg', 195),
(16, 'Data Quality Monitoring', 'Build data checks, alerts, and quality scorecards.', 37.99, 4.50, 1, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/data-quality-monitoring.jpg', 340),
(17, 'Time Series Forecasting Basics', 'Forecast demand and seasonality with proven methods.', 49.99, 4.60, 1, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/time-series-forecasting-basics.jpg', 290),
(18, 'Business Metrics Deep Dive', 'Master KPI trees, north star metrics, and analytical guardrails.', 33.99, 4.40, 1, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/business-metrics-deep-dive.jpg', 470),
(19, 'Google Sheets for Analysts', 'Use formulas, pivots, and automation in Google Sheets.', 24.99, 4.30, 1, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/google-sheets-for-analysts.jpg', 720),
(20, 'R for Exploratory Data Analysis', 'Perform fast EDA with R scripts and visual summaries.', 38.99, 4.50, 1, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/r-for-exploratory-data-analysis.jpg', 260),
(21, 'Data Governance Essentials', 'Define ownership, standards, and lifecycle for data assets.', 36.99, 4.40, 1, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/data-governance-essentials.jpg', 185),
(22, 'Marketing Attribution Analytics', 'Measure campaign impact with channel attribution models.', 43.99, 4.60, 1, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/marketing-attribution-analytics.jpg', 240),
(23, 'Cohort Analysis for Growth', 'Track behavioral patterns over time with cohort techniques.', 35.99, 4.50, 1, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/cohort-analysis-for-growth.jpg', 310),
(24, 'HTML CSS Foundations', 'Build responsive web pages using semantic HTML and modern CSS.', 19.99, 4.40, 2, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/html-css-foundations.jpg', 1050),
(25, 'JavaScript Essentials Bootcamp', 'Learn variables, functions, objects, and DOM manipulation.', 26.99, 4.50, 2, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/javascript-essentials-bootcamp.jpg', 930),
(26, 'Advanced JavaScript Patterns', 'Write cleaner JavaScript using modules and design patterns.', 39.99, 4.70, 2, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/advanced-javascript-patterns.jpg', 430),
(27, 'React Component Architecture', 'Design scalable React apps with reusable component systems.', 52.99, 4.80, 2, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/react-component-architecture.jpg', 410),
(28, 'Next JS Production Workflow', 'Ship full stack React applications with Next JS features.', 58.99, 4.70, 2, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/nextjs-production-workflow.jpg', 280),
(29, 'Vue 3 Practical Projects', 'Create modern front end apps with Vue 3 and composition API.', 45.99, 4.60, 2, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/vue3-practical-projects.jpg', 310),
(30, 'TypeScript for Frontend Teams', 'Adopt type safe development in real front end codebases.', 47.99, 4.70, 2, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/typescript-for-frontend-teams.jpg', 390),
(31, 'Node JS API Development', 'Build REST APIs with Node JS and Express best practices.', 49.99, 4.60, 2, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/nodejs-api-development.jpg', 560),
(32, 'Laravel from Zero to Deploy', 'Create a complete Laravel app and deploy to production.', 54.99, 4.70, 2, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/laravel-from-zero-to-deploy.jpg', 420),
(33, 'PHP MVC Architecture', 'Understand routing, controllers, models, and reusable views.', 37.99, 4.50, 2, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/php-mvc-architecture.jpg', 480),
(34, 'REST API Design Standards', 'Design consistent and maintainable APIs for team usage.', 41.99, 4.60, 2, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/rest-api-design-standards.jpg', 300),
(35, 'GraphQL Fundamentals', 'Query and mutate data efficiently with GraphQL schemas.', 43.99, 4.50, 2, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/graphql-fundamentals.jpg', 270),
(36, 'Web Performance Optimization', 'Improve loading speed and Core Web Vitals results.', 35.99, 4.60, 2, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/web-performance-optimization.jpg', 350),
(37, 'Testing JavaScript Applications', 'Write unit and integration tests with modern tooling.', 32.99, 4.40, 2, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/testing-javascript-applications.jpg', 390),
(38, 'Tailwind CSS Design Systems', 'Create scalable UI systems with utility first CSS.', 29.99, 4.50, 2, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/tailwind-css-design-systems.jpg', 460),
(39, 'Progressive Web App Build', 'Build installable web apps with offline capability.', 44.99, 4.60, 2, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/progressive-web-app-build.jpg', 250),
(40, 'Full Stack Capstone Project', 'Combine frontend and backend into one deployable project.', 62.99, 4.80, 2, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/full-stack-capstone-project.jpg', 210),
(41, 'Machine Learning Starter Kit', 'Understand supervised learning with hands on examples.', 55.99, 4.70, 3, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/machine-learning-starter-kit.jpg', 520),
(42, 'Deep Learning with TensorFlow', 'Train and evaluate neural networks for real use cases.', 69.99, 4.80, 3, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/deep-learning-with-tensorflow.jpg', 330),
(43, 'Computer Vision Fundamentals', 'Build image classifiers and object detection pipelines.', 64.99, 4.70, 3, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/computer-vision-fundamentals.jpg', 260),
(44, 'Natural Language Processing Basics', 'Process text data with embeddings and classification models.', 59.99, 4.70, 3, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/nlp-basics.jpg', 285),
(45, 'Prompt Engineering in Practice', 'Design prompts for reliable and measurable AI outputs.', 36.99, 4.60, 3, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/prompt-engineering-practice.jpg', 640),
(46, 'LLM Application Development', 'Build AI powered apps with retrieval and tool calling.', 72.99, 4.80, 3, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/llm-application-development.jpg', 190),
(47, 'AI Product Management', 'Translate model capabilities into valuable product features.', 47.99, 4.50, 3, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ai-product-management.jpg', 300),
(48, 'Ethics in Artificial Intelligence', 'Evaluate fairness, bias, safety, and accountability in AI.', 31.99, 4.40, 3, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ethics-in-artificial-intelligence.jpg', 380),
(49, 'Reinforcement Learning Basics', 'Explore agents, rewards, and training environments.', 66.99, 4.60, 3, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/reinforcement-learning-basics.jpg', 170),
(50, 'MLOps Pipeline Foundations', 'Version, deploy, and monitor machine learning workflows.', 61.99, 4.70, 3, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/mlops-pipeline-foundations.jpg', 220),
(51, 'Generative AI for Creators', 'Use generative models for text, image, and media workflows.', 45.99, 4.60, 3, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/generative-ai-for-creators.jpg', 410),
(52, 'Speech AI and Audio Models', 'Develop speech recognition and basic audio intelligence systems.', 57.99, 4.50, 3, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/speech-ai-and-audio-models.jpg', 155),
(53, 'AI Evaluation Techniques', 'Measure model quality with robust evaluation frameworks.', 53.99, 4.60, 3, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ai-evaluation-techniques.jpg', 235),
(54, 'Neural Network Interpretability', 'Understand model behavior with interpretability tools.', 58.99, 4.60, 3, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/neural-network-interpretability.jpg', 145),
(55, 'Practical Recommendation Systems', 'Build ranking and recommendation engines for products.', 63.99, 4.70, 3, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/practical-recommendation-systems.jpg', 205),
(56, 'AI for Customer Support', 'Automate support workflows with AI assistants and routing.', 40.99, 4.50, 3, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ai-for-customer-support.jpg', 320),
(57, 'Edge AI Deployment Basics', 'Run lightweight AI models on edge and mobile devices.', 56.99, 4.50, 3, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/edge-ai-deployment-basics.jpg', 120),
(58, 'Business Communication Mastery', 'Improve workplace communication for teams and stakeholders.', 28.99, 4.40, 4, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/business-communication-mastery.jpg', 760),
(59, 'Project Management Fundamentals', 'Learn planning, execution, and project closure essentials.', 34.99, 4.50, 4, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/project-management-fundamentals.jpg', 690),
(60, 'Agile and Scrum in Action', 'Apply agile frameworks with practical sprint simulations.', 38.99, 4.60, 4, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/agile-and-scrum-in-action.jpg', 520),
(61, 'Product Roadmap Strategy', 'Create and communicate effective product roadmaps.', 46.99, 4.60, 4, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/product-roadmap-strategy.jpg', 280),
(62, 'Digital Marketing Essentials', 'Run campaigns across SEO, social, and paid channels.', 32.99, 4.40, 4, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/digital-marketing-essentials.jpg', 840),
(63, 'Performance Marketing Analytics', 'Optimize campaigns using data driven media decisions.', 44.99, 4.60, 4, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/performance-marketing-analytics.jpg', 320),
(64, 'Startup Finance for Founders', 'Understand runway, burn rate, and fundraising basics.', 49.99, 4.50, 4, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/startup-finance-for-founders.jpg', 210),
(65, 'Accounting for Non Accountants', 'Read financial statements and track core finance metrics.', 29.99, 4.30, 4, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/accounting-for-non-accountants.jpg', 430),
(66, 'Negotiation Skills Workshop', 'Use frameworks to negotiate better outcomes confidently.', 35.99, 4.50, 4, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/negotiation-skills-workshop.jpg', 390),
(67, 'Leadership for New Managers', 'Build management habits for coaching and team growth.', 42.99, 4.60, 4, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/leadership-for-new-managers.jpg', 350),
(68, 'Business Model Innovation', 'Design, test, and evolve business models with confidence.', 47.99, 4.60, 4, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/business-model-innovation.jpg', 240),
(69, 'Operations Management Basics', 'Improve process efficiency, quality, and delivery speed.', 36.99, 4.40, 4, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/operations-management-basics.jpg', 310),
(70, 'Ecommerce Growth Playbook', 'Scale online stores with conversion and retention tactics.', 40.99, 4.50, 4, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ecommerce-growth-playbook.jpg', 410),
(71, 'B2B Sales Strategy', 'Build repeatable B2B pipelines and close larger deals.', 45.99, 4.50, 4, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/b2b-sales-strategy.jpg', 280),
(72, 'Customer Success Operations', 'Increase product adoption and long term customer value.', 39.99, 4.40, 4, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/customer-success-operations.jpg', 330),
(73, 'Brand Strategy from Scratch', 'Develop a clear brand story and positioning framework.', 37.99, 4.50, 4, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/brand-strategy-from-scratch.jpg', 360),
(74, 'Cybersecurity Basics for Everyone', 'Understand digital threats and personal security hygiene.', 25.99, 4.40, 5, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/cybersecurity-basics-for-everyone.jpg', 980),
(75, 'Network Security Fundamentals', 'Protect networks with segmentation and secure architecture.', 48.99, 4.60, 5, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/network-security-fundamentals.jpg', 340),
(76, 'Ethical Hacking Starter', 'Learn legal penetration testing and vulnerability discovery.', 56.99, 4.70, 5, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ethical-hacking-starter.jpg', 290),
(77, 'Web Application Security', 'Identify and prevent common web application vulnerabilities.', 52.99, 4.70, 5, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/web-application-security.jpg', 260),
(78, 'Security Operations Center 101', 'Handle incidents and triage alerts in SOC workflows.', 46.99, 4.50, 5, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/security-operations-center-101.jpg', 220),
(79, 'Digital Forensics Foundations', 'Collect and analyze digital evidence with forensic process.', 58.99, 4.60, 5, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/digital-forensics-foundations.jpg', 170),
(80, 'Identity and Access Management', 'Implement least privilege and identity lifecycle controls.', 43.99, 4.50, 5, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/identity-and-access-management.jpg', 240),
(81, 'Cloud Security Essentials', 'Secure cloud workloads with policy and architecture controls.', 51.99, 4.60, 5, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/cloud-security-essentials.jpg', 270),
(82, 'Zero Trust Architecture Intro', 'Adopt zero trust principles in modern enterprise networks.', 49.99, 4.50, 5, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/zero-trust-architecture-intro.jpg', 210),
(83, 'Security Compliance Checklist', 'Map controls to common compliance and audit requirements.', 34.99, 4.30, 5, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/security-compliance-checklist.jpg', 300),
(84, 'Threat Modeling Workshop', 'Model threats and prioritize mitigation in product design.', 44.99, 4.50, 5, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/threat-modeling-workshop.jpg', 190),
(85, 'Ransomware Defense Strategies', 'Prepare response plans and resilient backup recovery.', 47.99, 4.60, 5, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ransomware-defense-strategies.jpg', 165),
(86, 'SIEM and Log Analysis', 'Analyze logs and create detection rules using SIEM concepts.', 53.99, 4.60, 5, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/siem-and-log-analysis.jpg', 180),
(87, 'Mobile App Security Basics', 'Secure mobile apps against reverse engineering and abuse.', 41.99, 4.40, 5, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/mobile-app-security-basics.jpg', 140),
(88, 'API Security Best Practices', 'Protect APIs with authentication, authorization, and throttling.', 45.99, 4.50, 5, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/api-security-best-practices.jpg', 260),
(89, 'Security Awareness Program Design', 'Build company wide security training and awareness plans.', 33.99, 4.30, 5, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/security-awareness-program-design.jpg', 275),
(90, 'AWS Cloud Practitioner Prep', 'Prepare for cloud fundamentals and architecture concepts.', 39.99, 4.50, 6, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/aws-cloud-practitioner-prep.jpg', 620),
(91, 'Azure Administrator Starter', 'Manage virtual resources, networking, and identities in Azure.', 52.99, 4.60, 6, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/azure-administrator-starter.jpg', 300),
(92, 'Google Cloud Essentials', 'Build and operate workloads on Google Cloud services.', 49.99, 4.60, 6, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/google-cloud-essentials.jpg', 290),
(93, 'Docker and Container Basics', 'Package applications and run containers with Docker.', 36.99, 4.50, 6, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/docker-and-container-basics.jpg', 710),
(94, 'Kubernetes for Developers', 'Deploy and scale apps with Kubernetes core concepts.', 64.99, 4.70, 6, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/kubernetes-for-developers.jpg', 260),
(95, 'Infrastructure as Code Terraform', 'Provision cloud infrastructure using reusable Terraform code.', 57.99, 4.70, 6, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/infrastructure-as-code-terraform.jpg', 240),
(96, 'CI CD Pipeline Engineering', 'Automate build, test, and deployment workflows effectively.', 46.99, 4.60, 6, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/ci-cd-pipeline-engineering.jpg', 330),
(97, 'Serverless Application Design', 'Create event driven serverless systems for fast delivery.', 55.99, 4.60, 6, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/serverless-application-design.jpg', 220),
(98, 'Cloud Cost Optimization', 'Control cloud spending with tagging and rightsizing methods.', 42.99, 4.50, 6, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/cloud-cost-optimization.jpg', 310),
(99, 'Cloud Architecture Patterns', 'Use proven architecture patterns for resilient services.', 59.99, 4.70, 6, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/cloud-architecture-patterns.jpg', 210),
(100, 'DevOps Foundations', 'Align teams and tools for continuous delivery culture.', 38.99, 4.50, 6, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/devops-foundations.jpg', 540),
(101, 'SRE Principles in Practice', 'Improve reliability with SLOs, SLIs, and error budgets.', 61.99, 4.60, 6, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/sre-principles-in-practice.jpg', 185),
(102, 'Microservices on Cloud', 'Design and deploy microservices with observability and scaling.', 58.99, 4.60, 6, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/microservices-on-cloud.jpg', 205),
(103, 'Cloud Monitoring and Alerting', 'Build dashboards and alerts for proactive operations.', 43.99, 4.50, 6, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/cloud-monitoring-and-alerting.jpg', 275),
(104, 'Disaster Recovery Planning', 'Plan backup and recovery strategies for mission critical systems.', 50.99, 4.50, 6, 2, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/disaster-recovery-planning.jpg', 160),
(105, 'Platform Engineering Basics', 'Create internal developer platforms and golden paths.', 54.99, 4.60, 6, 3, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/platform-engineering-basics.jpg', 145),
(106, 'Hybrid Cloud Deployment Lab', 'Operate workloads across private and public cloud environments.', 56.99, 4.60, 6, 1, 1, '2026-05-03 04:33:11', '2026-05-03 04:33:11', 'images/courses/hybrid-cloud-deployment-lab.jpg', 130);

-- --------------------------------------------------------

--
-- Table structure for table `course_careers`
--

CREATE TABLE `course_careers` (
  `course_id` int(11) NOT NULL,
  `career_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_careers`
--

INSERT INTO `course_careers` (`course_id`, `career_id`) VALUES
(1, 1),
(1, 5),
(2, 1),
(2, 4),
(3, 7),
(3, 11),
(4, 10),
(4, 11),
(5, 4),
(5, 8),
(6, 2),
(6, 6),
(6, 12);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `map_link` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `address`, `map_link`, `created_at`) VALUES
(1, 'Ho Chi Minh City, Vietnam', 'https://maps.google.com/?q=Ho%20Chi%20Minh%20City', '2026-05-02 15:23:24'),
(2, 'Hanoi, Vietnam', 'https://maps.google.com/?q=Ha%20Noi', '2026-05-02 15:23:24'),
(3, 'Da Nang, Vietnam', 'https://maps.google.com/?q=Da%20Nang', '2026-05-02 15:23:24'),
(4, 'Ho Chi Minh City, Vietnam', 'https://maps.google.com/?q=Ho%20Chi%20Minh%20City', '2026-05-03 04:33:11'),
(5, 'Hanoi, Vietnam', 'https://maps.google.com/?q=Ha%20Noi', '2026-05-03 04:33:11'),
(6, 'Da Nang, Vietnam', 'https://maps.google.com/?q=Da%20Nang', '2026-05-03 04:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','instructor','student') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `role`, `created_at`, `updated_at`) VALUES
(1, 'instructor@eduvn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'instructor', '2026-05-02 15:23:24', '2026-05-02 15:23:24'),
(2, 'student@eduvn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '2026-05-02 15:23:24', '2026-05-02 15:23:24'),
(3, 'chitathanh@gmail.com', '$2y$10$GRmqtacN/s14HZg1qZ337Ogp/er1HyWjkRLhukv9ielzoacg4wQNW', 'student', '2026-05-02 19:18:15', '2026-05-03 01:59:45'),
(4, 'chitathanh1@gmail.com', '$2y$10$8hnAdN8QWyPDCiocla5kkeY7T7AwoBqdrZnwLaIqGQ1MzfrNUo.he', 'student', '2026-05-03 03:01:36', '2026-05-03 05:31:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `careers`
--
ALTER TABLE `careers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_courses_category` (`category_id`),
  ADD KEY `idx_courses_location` (`location_id`),
  ADD KEY `idx_courses_instructor` (`instructor_id`),
  ADD KEY `idx_courses_enroll_count` (`enroll_count`);

--
-- Indexes for table `course_careers`
--
ALTER TABLE `course_careers`
  ADD PRIMARY KEY (`course_id`,`career_id`),
  ADD KEY `idx_course_careers_career` (`career_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `careers`
--
ALTER TABLE `careers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  ADD CONSTRAINT `courses_ibfk_3` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `course_careers`
--
ALTER TABLE `course_careers`
  ADD CONSTRAINT `course_careers_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_careers_ibfk_2` FOREIGN KEY (`career_id`) REFERENCES `careers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
