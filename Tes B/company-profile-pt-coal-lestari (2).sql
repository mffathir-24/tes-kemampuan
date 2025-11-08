-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 08, 2025 at 09:07 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company-profile-pt-coal-lestari`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `title`, `image`, `description`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Pt Lematang Coal Lestari', 'gallery/TDKoRKKeK58P5pL7H66wfoNncipGXPxIkRLwEwA6.jpg', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.', '2025-08-31 02:00:03', '2025-08-31 02:00:03', NULL),
(2, 'Pt Lematang Coal Lestari', 'gallery/LHLnQQLxvJAHbQIOx5jSxB6IbZl9zKEPnbqU7PZc.jpg', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.', '2025-08-31 02:01:15', '2025-08-31 02:01:15', NULL),
(3, 'Pt Lematang Coal Lestari', 'gallery/0N4xQ3sg8QrWdgIbKH1c2NLPrMNKGFKr0AKhQPrc.jpg', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.', '2025-08-31 02:01:29', '2025-10-09 01:19:28', NULL),
(5, 'asdsafsa', 'gallery/z9BG1mYUfUY70JFlD0Qy6FBEAyF8gSYtCvBx4Qh5.jpg', 'fasfasf', '2025-10-28 02:36:55', '2025-10-28 02:36:55', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `category` enum('keluhan','kerjasama','pertanyaan_umum','lainnya') NOT NULL DEFAULT 'lainnya',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `category`, `is_read`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'sekolahan', 'sdas@ss.com', 'sadasd', 'lainnya', 1, '2025-08-28 07:32:33', '2025-09-08 09:02:03', NULL),
(2, 'Pempek Kapal Selam Special', 'akaze@gmai.com', 'dasdasdasd', 'lainnya', 1, '2025-09-08 10:07:58', '2025-09-08 10:22:01', NULL),
(3, 'Pempek Kapal Selam Special', 'akaze@gmai.com', 'dasdasdasd', 'lainnya', 1, '2025-09-08 10:21:45', '2025-09-08 10:21:52', NULL),
(4, 'Eko', 'stekerman09@gmail.com', 'Ini keren', 'lainnya', 1, '2025-09-09 08:23:00', '2025-09-09 08:23:22', NULL),
(5, 'sekolahan', 'sdas@ss.com', 'dsada', 'lainnya', 1, '2025-10-28 02:17:41', '2025-10-28 02:17:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_28_133747_products', 2),
(5, '2025_08_28_133936_galleries', 2),
(6, '2025_08_28_134018_news', 2),
(7, '2025_08_28_134051_messages', 2),
(8, '2025_08_28_134124_chatbot_data', 2);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `image`, `slug`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Pt Lematang Coal Lestari', '@extends(\'layouts.admin\')\r\n\r\n@section(\'title\', isset($news) ? \'Edit News Article\' : \'Create News Article\')\r\n\r\n@section(\'content\')\r\n<div class=\"max-w-4xl mx-auto\">\r\n    <div class=\"bg-white rounded-xl shadow-sm overflow-hidden\">\r\n        <!-- Header -->\r\n        <div class=\"px-6 py-4 bg-gradient-to-r from-blue-50 to-gray-50 border-b border-gray-200\">\r\n            <div class=\"flex items-center\">\r\n                <a href=\"{{ route(\'admin.news.index\') }}\" class=\"text-blue-600 hover:text-blue-800 mr-4\">\r\n                    <i class=\"fas fa-arrow-left\"></i>\r\n                </a>\r\n                <h2 class=\"text-xl font-semibold text-gray-800\">\r\n                    {{ isset($news) ? \'Edit News Article\' : \'Create New Article\' }}\r\n                </h2>\r\n            </div>\r\n        </div>\r\n\r\n        <!-- Form -->\r\n        <form action=\"{{ isset($news) ? route(\'admin.news.update\', $news) : route(\'admin.news.store\') }}\" \r\n              method=\"POST\" enctype=\"multipart/form-data\" class=\"p-6 space-y-6\">\r\n            @csrf\r\n            @if(isset($news)) @method(\'PUT\') @endif\r\n\r\n            <div class=\"grid grid-cols-1 gap-6\">\r\n                <!-- Title -->\r\n                <div>\r\n                    <label for=\"title\" class=\"block text-sm font-medium text-gray-700 mb-1\">Title *</label>\r\n                    <input type=\"text\" name=\"title\" id=\"title\" value=\"{{ old(\'title\', $news->title ?? \'\') }}\" \r\n                        class=\"w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition\"\r\n                        placeholder=\"Enter news article title\" required>\r\n                    @error(\'title\')\r\n                    <p class=\"mt-1 text-sm text-red-600\">{{ $message }}</p>\r\n                    @enderror\r\n                </div>\r\n\r\n                <!-- Slug Preview -->\r\n                <div>\r\n                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Slug Preview</label>\r\n                    <div class=\"px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg\">\r\n                        <span id=\"slug-preview\" class=\"text-sm text-gray-600\">\r\n                            {{ isset($news) ? $news->slug : \'slug-will-appear-here\' }}\r\n                        </span>\r\n                    </div>\r\n                    <p class=\"mt-1 text-xs text-gray-500\">Slug is automatically generated from the title</p>\r\n                </div>\r\n\r\n                <!-- Content -->\r\n                <div>\r\n                    <label for=\"content\" class=\"block text-sm font-medium text-gray-700 mb-1\">Content *</label>\r\n                    <textarea name=\"content\" id=\"content\" rows=\"12\"\r\n                        class=\"w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition\"\r\n                        placeholder=\"Write your news article content here...\" required>{{ old(\'content\', $news->content ?? \'\') }}</textarea>\r\n                    @error(\'content\')\r\n                    <p class=\"mt-1 text-sm text-red-600\">{{ $message }}</p>\r\n                    @enderror\r\n                </div>\r\n\r\n                <!-- Image Upload -->\r\n                <div>\r\n                    <label for=\"image\" class=\"block text-sm font-medium text-gray-700 mb-1\">\r\n                        {{ isset($news) ? \'Change Image\' : \'Upload Image\' }} *\r\n                    </label>\r\n                    \r\n                    @if(isset($news) && $news->image)\r\n                    <div class=\"mb-4\">\r\n                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Current Image</label>\r\n                        <img src=\"{{ asset(\'storage/\' . $news->image) }}\" alt=\"{{ $news->title }}\" \r\n                             class=\"w-full h-48 object-cover rounded-lg border border-gray-200\">\r\n                    </div>\r\n                    @endif\r\n\r\n                    <div class=\"flex items-center justify-center w-full\">\r\n                        <label for=\"image\" class=\"flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition\">\r\n                            <div class=\"flex flex-col items-center justify-center pt-5 pb-6\">\r\n                                <i class=\"fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2\"></i>\r\n                                <p class=\"mb-1 text-sm text-gray-500\">Click to upload or drag and drop</p>\r\n                                <p class=\"text-xs text-gray-500\">SVG, PNG, JPG or GIF (MAX. 2MB)</p>\r\n                            </div>\r\n                            <input id=\"image\" name=\"image\" type=\"file\" class=\"hidden\" \r\n                                {{ !isset($news) ? \'required\' : \'\' }} accept=\"image/*\">\r\n                        </label>\r\n                    </div>\r\n                    @error(\'image\')\r\n                    <p class=\"mt-1 text-sm text-red-600\">{{ $message }}</p>\r\n                    @enderror\r\n                    \r\n                    <!-- Image Preview -->\r\n                    <div id=\"image-preview\" class=\"mt-4 hidden\">\r\n                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Image Preview</label>\r\n                        <div class=\"border border-gray-200 rounded-lg p-2 bg-gray-50\">\r\n                            <img id=\"preview\" class=\"w-full h-48 object-cover rounded-lg\">\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n            <!-- Action Buttons -->\r\n            <div class=\"flex justify-end space-x-3 pt-6 border-t border-gray-200\">\r\n                <a href=\"{{ route(\'admin.news.index\') }}\" \r\n                    class=\"px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition\">\r\n                    Cancel\r\n                </a>\r\n                <button type=\"submit\" \r\n                    class=\"px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg text-sm font-medium text-white hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition flex items-center\">\r\n                    <i class=\"fas fa-save mr-2\"></i> \r\n                    {{ isset($news) ? \'Update Article\' : \'Create Article\' }}\r\n                </button>\r\n            </div>\r\n        </form>\r\n    </div>\r\n</div>\r\n\r\n<script>\r\ndocument.addEventListener(\'DOMContentLoaded\', function() {\r\n    // Slug generation from title\r\n    const titleInput = document.getElementById(\'title\');\r\n    const slugPreview = document.getElementById(\'slug-preview\');\r\n\r\n    titleInput.addEventListener(\'input\', function() {\r\n        const title = this.value;\r\n        const slug = title.toLowerCase()\r\n            .replace(/[^\\w ]+/g, \'\')\r\n            .replace(/ +/g, \'-\');\r\n        slugPreview.textContent = slug;\r\n    });\r\n\r\n    // Image preview functionality\r\n    const imageInput = document.getElementById(\'image\');\r\n    const imagePreview = document.getElementById(\'image-preview\');\r\n    const preview = document.getElementById(\'preview\');\r\n    \r\n    imageInput.addEventListener(\'change\', function() {\r\n        const file = this.files[0];\r\n        if (file) {\r\n            const reader = new FileReader();\r\n            \r\n            reader.addEventListener(\'load\', function() {\r\n                preview.setAttribute(\'src\', this.result);\r\n                imagePreview.classList.remove(\'hidden\');\r\n            });\r\n            \r\n            reader.readAsDataURL(file);\r\n        } else {\r\n            imagePreview.classList.add(\'hidden\');\r\n        }\r\n    });\r\n\r\n    // Drag and drop functionality\r\n    const dropArea = document.querySelector(\'label[for=\"image\"]\');\r\n    \r\n    [\'dragenter\', \'dragover\', \'dragleave\', \'drop\'].forEach(eventName => {\r\n        dropArea.addEventListener(eventName, preventDefaults, false);\r\n    });\r\n    \r\n    function preventDefaults(e) {\r\n        e.preventDefault();\r\n        e.stopPropagation();\r\n    }\r\n    \r\n    [\'dragenter\', \'dragover\'].forEach(eventName => {\r\n        dropArea.addEventListener(eventName, highlight, false);\r\n    });\r\n    \r\n    [\'dragleave\', \'drop\'].forEach(eventName => {\r\n        dropArea.addEventListener(eventName, unhighlight, false);\r\n    });\r\n    \r\n    function highlight() {\r\n        dropArea.classList.add(\'border-blue-400\', \'bg-blue-50\');\r\n    }\r\n    \r\n    function unhighlight() {\r\n        dropArea.classList.remove(\'border-blue-400\', \'bg-blue-50\');\r\n    }\r\n    \r\n    dropArea.addEventListener(\'drop\', handleDrop, false);\r\n    \r\n    function handleDrop(e) {\r\n        const dt = e.dataTransfer;\r\n        const files = dt.files;\r\n        imageInput.files = files;\r\n        \r\n        // Trigger change event manually\r\n        const event = new Event(\'change\');\r\n        imageInput.dispatchEvent(event);\r\n    }\r\n\r\n    // Simple text editor enhancements (could be replaced with a proper rich text editor)\r\n    const contentTextarea = document.getElementById(\'content\');\r\n    contentTextarea.addEventListener(\'keydown\', function(e) {\r\n        if (e.key === \'Tab\') {\r\n            e.preventDefault();\r\n            const start = this.selectionStart;\r\n            const end = this.selectionEnd;\r\n            \r\n            this.value = this.value.substring(0, start) + \'    \' + this.value.substring(end);\r\n            this.selectionStart = this.selectionEnd = start + 4;\r\n        }\r\n    });\r\n});\r\n</script>\r\n\r\n<style>\r\n.transition {\r\n    transition: all 0.2s ease-in-out;\r\n}\r\n\r\nlabel[for=\"image\"]:hover {\r\n    border-color: #3b82f6;\r\n    background-color: #f8fafc;\r\n}\r\n\r\n#slug-preview {\r\n    font-family: ui-monospace, SFMono-Regular, \"SF Mono\", Consolas, \"Liberation Mono\", Menlo, monospace;\r\n}\r\n</style>\r\n@endsection', 'news/7JkGgJuh1MXY0f5EU5mJYb8CmxPGFEI3CEVZKdLF.jpg', 'pt-lematang-coal-lestari', '2025-08-31 02:21:03', '2025-08-31 02:21:03', NULL),
(2, 'Pelajar', '@extends(\'layouts.admin\')\r\n\r\n@section(\'title\', isset($news) ? \'Edit News Article\' : \'Create News Article\')\r\n\r\n@section(\'content\')\r\n<div class=\"max-w-4xl mx-auto\">\r\n    <div class=\"bg-white rounded-xl shadow-sm overflow-hidden\">\r\n        <!-- Header -->\r\n        <div class=\"px-6 py-4 bg-gradient-to-r from-blue-50 to-gray-50 border-b border-gray-200\">\r\n            <div class=\"flex items-center\">\r\n                <a href=\"{{ route(\'admin.news.index\') }}\" class=\"text-blue-600 hover:text-blue-800 mr-4\">\r\n                    <i class=\"fas fa-arrow-left\"></i>\r\n                </a>\r\n                <h2 class=\"text-xl font-semibold text-gray-800\">\r\n                    {{ isset($news) ? \'Edit News Article\' : \'Create New Article\' }}\r\n                </h2>\r\n            </div>\r\n        </div>\r\n\r\n        <!-- Form -->\r\n        <form action=\"{{ isset($news) ? route(\'admin.news.update\', $news) : route(\'admin.news.store\') }}\" \r\n              method=\"POST\" enctype=\"multipart/form-data\" class=\"p-6 space-y-6\">\r\n            @csrf\r\n            @if(isset($news)) @method(\'PUT\') @endif\r\n\r\n            <div class=\"grid grid-cols-1 gap-6\">\r\n                <!-- Title -->\r\n                <div>\r\n                    <label for=\"title\" class=\"block text-sm font-medium text-gray-700 mb-1\">Title *</label>\r\n                    <input type=\"text\" name=\"title\" id=\"title\" value=\"{{ old(\'title\', $news->title ?? \'\') }}\" \r\n                        class=\"w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition\"\r\n                        placeholder=\"Enter news article title\" required>\r\n                    @error(\'title\')\r\n                    <p class=\"mt-1 text-sm text-red-600\">{{ $message }}</p>\r\n                    @enderror\r\n                </div>\r\n\r\n                <!-- Slug Preview -->\r\n                <div>\r\n                    <label class=\"block text-sm font-medium text-gray-700 mb-1\">Slug Preview</label>\r\n                    <div class=\"px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg\">\r\n                        <span id=\"slug-preview\" class=\"text-sm text-gray-600\">\r\n                            {{ isset($news) ? $news->slug : \'slug-will-appear-here\' }}\r\n                        </span>\r\n                    </div>\r\n                    <p class=\"mt-1 text-xs text-gray-500\">Slug is automatically generated from the title</p>\r\n                </div>\r\n\r\n                <!-- Content -->\r\n                <div>\r\n                    <label for=\"content\" class=\"block text-sm font-medium text-gray-700 mb-1\">Content *</label>\r\n                    <textarea name=\"content\" id=\"content\" rows=\"12\"\r\n                        class=\"w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition\"\r\n                        placeholder=\"Write your news article content here...\" required>{{ old(\'content\', $news->content ?? \'\') }}</textarea>\r\n                    @error(\'content\')\r\n                    <p class=\"mt-1 text-sm text-red-600\">{{ $message }}</p>\r\n                    @enderror\r\n                </div>\r\n\r\n                <!-- Image Upload -->\r\n                <div>\r\n                    <label for=\"image\" class=\"block text-sm font-medium text-gray-700 mb-1\">\r\n                        {{ isset($news) ? \'Change Image\' : \'Upload Image\' }} *\r\n                    </label>\r\n                    \r\n                    @if(isset($news) && $news->image)\r\n                    <div class=\"mb-4\">\r\n                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Current Image</label>\r\n                        <img src=\"{{ asset(\'storage/\' . $news->image) }}\" alt=\"{{ $news->title }}\" \r\n                             class=\"w-full h-48 object-cover rounded-lg border border-gray-200\">\r\n                    </div>\r\n                    @endif\r\n\r\n                    <div class=\"flex items-center justify-center w-full\">\r\n                        <label for=\"image\" class=\"flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition\">\r\n                            <div class=\"flex flex-col items-center justify-center pt-5 pb-6\">\r\n                                <i class=\"fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2\"></i>\r\n                                <p class=\"mb-1 text-sm text-gray-500\">Click to upload or drag and drop</p>\r\n                                <p class=\"text-xs text-gray-500\">SVG, PNG, JPG or GIF (MAX. 2MB)</p>\r\n                            </div>\r\n                            <input id=\"image\" name=\"image\" type=\"file\" class=\"hidden\" \r\n                                {{ !isset($news) ? \'required\' : \'\' }} accept=\"image/*\">\r\n                        </label>\r\n                    </div>\r\n                    @error(\'image\')\r\n                    <p class=\"mt-1 text-sm text-red-600\">{{ $message }}</p>\r\n                    @enderror\r\n                    \r\n                    <!-- Image Preview -->\r\n                    <div id=\"image-preview\" class=\"mt-4 hidden\">\r\n                        <label class=\"block text-sm font-medium text-gray-700 mb-2\">Image Preview</label>\r\n                        <div class=\"border border-gray-200 rounded-lg p-2 bg-gray-50\">\r\n                            <img id=\"preview\" class=\"w-full h-48 object-cover rounded-lg\">\r\n                        </div>\r\n                    </div>\r\n                </div>\r\n            </div>\r\n\r\n            <!-- Action Buttons -->\r\n            <div class=\"flex justify-end space-x-3 pt-6 border-t border-gray-200\">\r\n                <a href=\"{{ route(\'admin.news.index\') }}\" \r\n                    class=\"px-5 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition\">\r\n                    Cancel\r\n                </a>\r\n                <button type=\"submit\" \r\n                    class=\"px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg text-sm font-medium text-white hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition flex items-center\">\r\n                    <i class=\"fas fa-save mr-2\"></i> \r\n                    {{ isset($news) ? \'Update Article\' : \'Create Article\' }}\r\n                </button>\r\n            </div>\r\n        </form>\r\n    </div>\r\n</div>\r\n\r\n<script>\r\ndocument.addEventListener(\'DOMContentLoaded\', function() {\r\n    // Slug generation from title\r\n    const titleInput = document.getElementById(\'title\');\r\n    const slugPreview = document.getElementById(\'slug-preview\');\r\n\r\n    titleInput.addEventListener(\'input\', function() {\r\n        const title = this.value;\r\n        const slug = title.toLowerCase()\r\n            .replace(/[^\\w ]+/g, \'\')\r\n            .replace(/ +/g, \'-\');\r\n        slugPreview.textContent = slug;\r\n    });\r\n\r\n    // Image preview functionality\r\n    const imageInput = document.getElementById(\'image\');\r\n    const imagePreview = document.getElementById(\'image-preview\');\r\n    const preview = document.getElementById(\'preview\');\r\n    \r\n    imageInput.addEventListener(\'change\', function() {\r\n        const file = this.files[0];\r\n        if (file) {\r\n            const reader = new FileReader();\r\n            \r\n            reader.addEventListener(\'load\', function() {\r\n                preview.setAttribute(\'src\', this.result);\r\n                imagePreview.classList.remove(\'hidden\');\r\n            });\r\n            \r\n            reader.readAsDataURL(file);\r\n        } else {\r\n            imagePreview.classList.add(\'hidden\');\r\n        }\r\n    });\r\n\r\n    // Drag and drop functionality\r\n    const dropArea = document.querySelector(\'label[for=\"image\"]\');\r\n    \r\n    [\'dragenter\', \'dragover\', \'dragleave\', \'drop\'].forEach(eventName => {\r\n        dropArea.addEventListener(eventName, preventDefaults, false);\r\n    });\r\n    \r\n    function preventDefaults(e) {\r\n        e.preventDefault();\r\n        e.stopPropagation();\r\n    }\r\n    \r\n    [\'dragenter\', \'dragover\'].forEach(eventName => {\r\n        dropArea.addEventListener(eventName, highlight, false);\r\n    });\r\n    \r\n    [\'dragleave\', \'drop\'].forEach(eventName => {\r\n        dropArea.addEventListener(eventName, unhighlight, false);\r\n    });\r\n    \r\n    function highlight() {\r\n        dropArea.classList.add(\'border-blue-400\', \'bg-blue-50\');\r\n    }\r\n    \r\n    function unhighlight() {\r\n        dropArea.classList.remove(\'border-blue-400\', \'bg-blue-50\');\r\n    }\r\n    \r\n    dropArea.addEventListener(\'drop\', handleDrop, false);\r\n    \r\n    function handleDrop(e) {\r\n        const dt = e.dataTransfer;\r\n        const files = dt.files;\r\n        imageInput.files = files;\r\n        \r\n        // Trigger change event manually\r\n        const event = new Event(\'change\');\r\n        imageInput.dispatchEvent(event);\r\n    }\r\n\r\n    // Simple text editor enhancements (could be replaced with a proper rich text editor)\r\n    const contentTextarea = document.getElementById(\'content\');\r\n    contentTextarea.addEventListener(\'keydown\', function(e) {\r\n        if (e.key === \'Tab\') {\r\n            e.preventDefault();\r\n            const start = this.selectionStart;\r\n            const end = this.selectionEnd;\r\n            \r\n            this.value = this.value.substring(0, start) + \'    \' + this.value.substring(end);\r\n            this.selectionStart = this.selectionEnd = start + 4;\r\n        }\r\n    });\r\n});\r\n</script>\r\n\r\n<style>\r\n.transition {\r\n    transition: all 0.2s ease-in-out;\r\n}\r\n\r\nlabel[for=\"image\"]:hover {\r\n    border-color: #3b82f6;\r\n    background-color: #f8fafc;\r\n}\r\n\r\n#slug-preview {\r\n    font-family: ui-monospace, SFMono-Regular, \"SF Mono\", Consolas, \"Liberation Mono\", Menlo, monospace;\r\n}\r\n</style>\r\n@endsection', 'news/O9Xzt8gwmo1SmVcP5tjvjKY4FcW5Na8y4FGN0jig.jpg', 'pelajar', '2025-08-31 02:21:49', '2025-08-31 02:21:49', NULL),
(4, 'Pt Lematang Coal Lestarifasd', 'sadlkasldk', 'news/iN3hL2w5WKWLUyWfHsxkpvd9tNEAnVUuRtTWECGF.jpg', 'pt-lematang-coal-lestarifasd', '2025-08-31 04:19:28', '2025-08-31 04:19:28', NULL),
(6, 'adasfgds', 'asdasfsaf', 'news/MSdXjOteiaJ9X7Qf2sYYzWNiRPMxbMhTsvO2COdO.jpg', 'adasfgds', '2025-10-28 02:36:22', '2025-10-28 02:36:22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `image`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Batu Bara Baru', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.', 'products/JdkUtKRgpfyMeSUHhUVQ1PDdi9z6knV5nvnMtmW1.jpg', '2025-08-31 02:37:28', '2025-08-31 02:37:28', NULL),
(2, 'Batu Bara Lama', 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.\r\n\r\nLorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.', 'products/fWe65srYlE0HTElYJnyUYvuV4tWxKgL6EXMM6YKZ.jpg', '2025-08-31 02:37:55', '2025-08-31 02:37:55', NULL),
(3, 'Batu Bara Olah', 'dasdadasd', 'products/Qtr0XwtF3HVHWI5US7Grld2SQt1ytpc5cSYlny5L.jpg', '2025-10-28 02:20:01', '2025-10-28 02:20:01', NULL),
(6, 'asdasd', 'adasd', 'products/AaVBakysM5UWtgpHHniBz6XxRLDFbAt7k30mha4a.jpg', '2025-10-28 02:35:51', '2025-10-28 02:35:51', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2ernTDzgfd88yAcxHM5DoYIEAMsGvNeOYUIutqGF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieUhJczNTRVJ5UEgzR1pBRUdTcHNZeE9KaUZBRk5Uc3VzUXY3T1dWOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1762586463),
('pP2mDYJjkwJAZ4pDjpcpp8leHAQJq2laBaQgLN9z', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicThnYjFEaXVNS01lQmE0ZUhEcnRxNE9aSlhlY0syelB5WU9YWldkVCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1761644219),
('xvrzpPJrjob3IIyPU9XPivRfctv2exTsYwpEqFX1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 Edg/141.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid0x4NTFKSVB0R2VrcHFzenZjQzhpTGxWTklnY0wwSnFiR2JvcUIzVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1761900321);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@lematangcoal.com', NULL, '$2y$12$Sb2F0cMi4QYGEQqXnkCQ6eoIqUuHPx879ewfZUGkmH6PzCKiCfv02', 'admin', NULL, '2025-08-31 00:26:34', '2025-08-31 00:26:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_galleries_user` (`user_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_messages_user` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_slug_unique` (`slug`),
  ADD KEY `fk_news_user` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_user` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `galleries`
--
ALTER TABLE `galleries`
  ADD CONSTRAINT `fk_galleries_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `fk_news_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
