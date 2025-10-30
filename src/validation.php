<?php
/**
 * Validation Functions
 */

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }
    
    if (!preg_match("/[a-z]/", $password)) {
        $errors[] = "Password must contain at least one lowercase letter";
    }
    
    if (!preg_match("/[A-Z]/", $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
    }
    
    if (!preg_match("/[0-9]/", $password)) {
        $errors[] = "Password must contain at least one number";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Validate registration data
 */
function validateRegistration($name, $email, $password, $confirmPassword) {
    $errors = [];
    
    // Validate name
    if (empty(trim($name))) {
        $errors[] = "Name is required";
    } elseif (strlen(trim($name)) < 2) {
        $errors[] = "Name must be at least 2 characters long";
    } elseif (strlen(trim($name)) > 100) {
        $errors[] = "Name must not exceed 100 characters";
    }
    
    // Validate email
    if (empty(trim($email))) {
        $errors[] = "Email is required";
    } elseif (!validateEmail($email)) {
        $errors[] = "Please enter a valid email address";
    }
    
    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required";
    } else {
        $passwordValidation = validatePassword($password);
        if (!$passwordValidation['valid']) {
            $errors = array_merge($errors, $passwordValidation['errors']);
        }
    }
    
    // Validate password confirmation
    if (empty($confirmPassword)) {
        $errors[] = "Password confirmation is required";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Validate course data
 */
function validateCourse($title, $description, $category = '', $level = '') {
    $errors = [];
    
    if (empty(trim($title))) {
        $errors[] = "Course title is required";
    } elseif (strlen(trim($title)) < 3) {
        $errors[] = "Course title must be at least 3 characters long";
    } elseif (strlen(trim($title)) > 200) {
        $errors[] = "Course title must not exceed 200 characters";
    }
    
    if (empty(trim($description))) {
        $errors[] = "Course description is required";
    } elseif (strlen(trim($description)) < 10) {
        $errors[] = "Course description must be at least 10 characters long";
    } elseif (strlen(trim($description)) > 2000) {
        $errors[] = "Course description must not exceed 2000 characters";
    }
    
    $validCategories = ['programming', 'design', 'business', 'mathematics', 'science', 'other'];
    if (!empty($category) && !in_array($category, $validCategories)) {
        $errors[] = "Invalid category selected";
    }
    
    $validLevels = ['beginner', 'intermediate', 'advanced'];
    if (!empty($level) && !in_array($level, $validLevels)) {
        $errors[] = "Invalid level selected";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Validate lesson data
 */
function validateLesson($title, $content, $videoUrl = '', $duration = 0, $lessonOrder = 1) {
    $errors = [];
    
    if (empty(trim($title))) {
        $errors[] = "Lesson title is required";
    } elseif (strlen(trim($title)) < 3) {
        $errors[] = "Lesson title must be at least 3 characters long";
    } elseif (strlen(trim($title)) > 200) {
        $errors[] = "Lesson title must not exceed 200 characters";
    }
    
    if (empty(trim($content))) {
        $errors[] = "Lesson content is required";
    } elseif (strlen(trim($content)) < 10) {
        $errors[] = "Lesson content must be at least 10 characters long";
    }
    
    if (!empty($videoUrl) && !filter_var($videoUrl, FILTER_VALIDATE_URL)) {
        $errors[] = "Please enter a valid video URL";
    }
    
    if ($duration < 0 || $duration > 1440) { // Max 24 hours
        $errors[] = "Duration must be between 0 and 1440 minutes";
    }
    
    if ($lessonOrder < 1) {
        $errors[] = "Lesson order must be at least 1";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Validate quiz data
 */
function validateQuiz($title, $description, $duration = 30) {
    $errors = [];
    
    if (empty(trim($title))) {
        $errors[] = "Quiz title is required";
    } elseif (strlen(trim($title)) < 3) {
        $errors[] = "Quiz title must be at least 3 characters long";
    } elseif (strlen(trim($title)) > 200) {
        $errors[] = "Quiz title must not exceed 200 characters";
    }
    
    if (empty(trim($description))) {
        $errors[] = "Quiz description is required";
    } elseif (strlen(trim($description)) < 10) {
        $errors[] = "Quiz description must be at least 10 characters long";
    } elseif (strlen(trim($description)) > 1000) {
        $errors[] = "Quiz description must not exceed 1000 characters";
    }
    
    if ($duration < 5 || $duration > 180) { // 5 minutes to 3 hours
        $errors[] = "Quiz duration must be between 5 and 180 minutes";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}

/**
 * Validate file upload
 */
function validateFileUpload($file) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $errors[] = "File is too large";
                break;
            case UPLOAD_ERR_PARTIAL:
                $errors[] = "File was only partially uploaded";
                break;
            case UPLOAD_ERR_NO_FILE:
                $errors[] = "No file was uploaded";
                break;
            default:
                $errors[] = "File upload error";
        }
        
        return ['valid' => false, 'errors' => $errors];
    }
    
    // Check file size
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        $errors[] = "File size exceeds maximum allowed size";
    }
    
    // Check file type
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, ALLOWED_FILE_TYPES)) {
        $errors[] = "File type not allowed. Allowed types: " . implode(', ', ALLOWED_FILE_TYPES);
    }
    
    // Additional security checks
    $mimeType = mime_content_type($file['tmp_name']);
    $allowedMimeTypes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'image/jpeg',
        'image/png',
        'image/gif'
    ];
    
    if (!in_array($mimeType, $allowedMimeTypes)) {
        $errors[] = "File type validation failed";
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'extension' => $fileExtension,
        'mime_type' => $mimeType
    ];
}

/**
 * Sanitize filename
 */
function sanitizeFilename($filename) {
    // Remove any path info
    $filename = basename($filename);
    
    // Replace invalid characters
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    
    // Remove multiple consecutive underscores
    $filename = preg_replace('/_+/', '_', $filename);
    
    // Trim underscores from ends
    $filename = trim($filename, '_');
    
    // Ensure we have a filename
    if (empty($filename)) {
        $filename = 'file_' . time();
    }
    
    return $filename;
}

/**
 * Validate search query
 */
function validateSearchQuery($query) {
    $query = trim($query);
    
    if (strlen($query) < 2) {
        return ['valid' => false, 'error' => 'Search query must be at least 2 characters long'];
    }
    
    if (strlen($query) > 100) {
        return ['valid' => false, 'error' => 'Search query must not exceed 100 characters'];
    }
    
    // Remove potentially dangerous characters
    $sanitizedQuery = preg_replace('/[<>"\']/', '', $query);
    
    return [
        'valid' => true,
        'query' => $sanitizedQuery
    ];
}