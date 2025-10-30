<?php
/**
 * Content Management Utilities
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/helpers.php';

/**
 * Get course statistics
 */
function getCourseStats($courseId) {
    global $pdo;
    
    try {
        // Get lesson count
        $stmt = $pdo->prepare("SELECT COUNT(*) as lesson_count FROM lessons WHERE course_id = ?");
        $stmt->execute([$courseId]);
        $lessonCount = $stmt->fetch()['lesson_count'];
        
        // Get enrollment count
        $stmt = $pdo->prepare("SELECT COUNT(*) as enrollment_count FROM enrollments WHERE course_id = ?");
        $stmt->execute([$courseId]);
        $enrollmentCount = $stmt->fetch()['enrollment_count'];
        
        // Get quiz count
        $stmt = $pdo->prepare("SELECT COUNT(*) as quiz_count FROM quizzes WHERE course_id = ?");
        $stmt->execute([$courseId]);
        $quizCount = $stmt->fetch()['quiz_count'];
        
        // Get average progress
        $stmt = $pdo->prepare("SELECT AVG(progress) as avg_progress FROM enrollments WHERE course_id = ?");
        $stmt->execute([$courseId]);
        $avgProgress = $stmt->fetch()['avg_progress'] ?? 0;
        
        return [
            'lesson_count' => $lessonCount,
            'enrollment_count' => $enrollmentCount,
            'quiz_count' => $quizCount,
            'avg_progress' => round($avgProgress, 2)
        ];
    } catch (Exception $e) {
        return [
            'lesson_count' => 0,
            'enrollment_count' => 0,
            'quiz_count' => 0,
            'avg_progress' => 0
        ];
    }
}

/**
 * Get user learning statistics
 */
function getUserLearningStats($userId) {
    global $pdo;
    
    try {
        // Get enrolled courses count
        $stmt = $pdo->prepare("SELECT COUNT(*) as enrolled_count FROM enrollments WHERE user_id = ?");
        $stmt->execute([$userId]);
        $enrolledCount = $stmt->fetch()['enrolled_count'];
        
        // Get completed courses count
        $stmt = $pdo->prepare("SELECT COUNT(*) as completed_count FROM enrollments WHERE user_id = ? AND progress >= 100");
        $stmt->execute([$userId]);
        $completedCount = $stmt->fetch()['completed_count'];
        
        // Get quiz attempts count
        $stmt = $pdo->prepare("SELECT COUNT(*) as quiz_attempts FROM quiz_results WHERE user_id = ?");
        $stmt->execute([$userId]);
        $quizAttempts = $stmt->fetch()['quiz_attempts'] ?? 0;
        
        // Get average score
        $stmt = $pdo->prepare("SELECT AVG(score) as avg_score FROM quiz_results WHERE user_id = ?");
        $stmt->execute([$userId]);
        $avgScore = $stmt->fetch()['avg_score'] ?? 0;
        
        return [
            'enrolled_courses' => $enrolledCount,
            'completed_courses' => $completedCount,
            'quiz_attempts' => $quizAttempts,
            'average_score' => round($avgScore, 2)
        ];
    } catch (Exception $e) {
        return [
            'enrolled_courses' => 0,
            'completed_courses' => 0,
            'quiz_attempts' => 0,
            'average_score' => 0
        ];
    }
}

/**
 * Search courses
 */
function searchCourses($query, $category = '', $level = '', $limit = 10, $offset = 0) {
    global $pdo;
    
    $conditions = [];
    $params = [];
    
    if (!empty($query)) {
        $conditions[] = "(c.title LIKE ? OR c.description LIKE ?)";
        $params[] = "%$query%";
        $params[] = "%$query%";
    }
    
    if (!empty($category)) {
        $conditions[] = "c.category = ?";
        $params[] = $category;
    }
    
    if (!empty($level)) {
        $conditions[] = "c.level = ?";
        $params[] = $level;
    }
    
    $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";
    
    try {
        $sql = "SELECT c.*, u.name as instructor_name 
                FROM courses c 
                JOIN users u ON c.instructor_id = u.id 
                $whereClause
                ORDER BY c.created_at DESC 
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get popular courses
 */
function getPopularCourses($limit = 5) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.name as instructor_name, COUNT(e.id) as enrollment_count
            FROM courses c 
            JOIN users u ON c.instructor_id = u.id 
            LEFT JOIN enrollments e ON c.id = e.course_id
            GROUP BY c.id
            ORDER BY enrollment_count DESC, c.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get recent courses
 */
function getRecentCourses($limit = 5) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, u.name as instructor_name
            FROM courses c 
            JOIN users u ON c.instructor_id = u.id 
            ORDER BY c.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get course categories with counts
 */
function getCourseCategories() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("
            SELECT category, COUNT(*) as count 
            FROM courses 
            WHERE category IS NOT NULL AND category != ''
            GROUP BY category 
            ORDER BY count DESC
        ");
        
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get learning progress for user
 */
function getUserProgress($userId, $courseId = null) {
    global $pdo;
    
    try {
        if ($courseId) {
            // Get progress for specific course
            $stmt = $pdo->prepare("
                SELECT c.title, e.progress, e.enrolled_at, e.last_accessed
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.user_id = ? AND e.course_id = ?
            ");
            $stmt->execute([$userId, $courseId]);
            
            return $stmt->fetch();
        } else {
            // Get progress for all courses
            $stmt = $pdo->prepare("
                SELECT c.title, c.id, e.progress, e.enrolled_at, e.last_accessed
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE e.user_id = ?
                ORDER BY e.last_accessed DESC
            ");
            $stmt->execute([$userId]);
            
            return $stmt->fetchAll();
        }
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Update user progress
 */
function updateUserProgress($userId, $courseId, $progress) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE enrollments 
            SET progress = ?, last_accessed = NOW() 
            WHERE user_id = ? AND course_id = ?
        ");
        
        return $stmt->execute([$progress, $userId, $courseId]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get course completion certificate data
 */
function getCertificateData($userId, $courseId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT u.name as student_name, c.title as course_title, 
                   c.description, instructor.name as instructor_name,
                   e.progress, e.enrolled_at, e.completed_at
            FROM enrollments e
            JOIN users u ON e.user_id = u.id
            JOIN courses c ON e.course_id = c.id
            JOIN users instructor ON c.instructor_id = instructor.id
            WHERE e.user_id = ? AND e.course_id = ? AND e.progress >= 100
        ");
        $stmt->execute([$userId, $courseId]);
        
        return $stmt->fetch();
    } catch (Exception $e) {
        return null;
    }
}

/**
 * Generate content statistics
 */
function getContentStatistics() {
    global $pdo;
    
    try {
        $stats = [];
        
        // Total courses
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM courses");
        $stats['total_courses'] = $stmt->fetch()['count'];
        
        // Total lessons
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM lessons");
        $stats['total_lessons'] = $stmt->fetch()['count'];
        
        // Total enrollments
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM enrollments");
        $stats['total_enrollments'] = $stmt->fetch()['count'];
        
        // Total users
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
        $stats['total_students'] = $stmt->fetch()['count'];
        
        // Total instructors
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'instructor'");
        $stats['total_instructors'] = $stmt->fetch()['count'];
        
        return $stats;
    } catch (Exception $e) {
        return [
            'total_courses' => 0,
            'total_lessons' => 0,
            'total_enrollments' => 0,
            'total_students' => 0,
            'total_instructors' => 0
        ];
    }
}