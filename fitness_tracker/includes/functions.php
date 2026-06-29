<?php
require_once __DIR__ . '/config.php';

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function verifyCsrf() {
    return !empty($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

function getWorkoutPlans() {
    return [
        ['name' => 'Beginner Burn', 'type' => 'Cardio', 'difficulty' => 'Beginner', 'duration' => 25, 'calories' => 220, 'description' => 'A quick full-body introduction to movement and endurance.'],
        ['name' => 'Strength Foundations', 'type' => 'Strength', 'difficulty' => 'Beginner', 'duration' => 35, 'calories' => 280, 'description' => 'Learn core lifts with controlled movement and proper form.'],
        ['name' => 'HIIT Ignite', 'type' => 'HIIT', 'difficulty' => 'Intermediate', 'duration' => 20, 'calories' => 320, 'description' => 'Fast paced intervals to raise your heart rate and boost endurance.'],
        ['name' => 'Power Flow', 'type' => 'Yoga', 'difficulty' => 'Intermediate', 'duration' => 30, 'calories' => 180, 'description' => 'Balance strength and mobility in a calming flow.'],
        ['name' => 'Upper Body Blast', 'type' => 'Upper Body', 'difficulty' => 'Advanced', 'duration' => 40, 'calories' => 360, 'description' => 'A focused upper-body session with push and pull emphasis.']
    ];
}

function getExercises() {
    return [
        ['name' => 'Goblet Squat', 'muscle' => 'Legs', 'difficulty' => 'Beginner', 'duration' => 12, 'calories' => 90, 'equipment' => 'Dumbbell', 'description' => 'Build lower-body strength with controlled depth and posture.'],
        ['name' => 'Push-Up', 'muscle' => 'Chest', 'difficulty' => 'Beginner', 'duration' => 10, 'calories' => 70, 'equipment' => 'Bodyweight', 'description' => 'Classic bodyweight chest and triceps movement.'],
        ['name' => 'Burpee', 'muscle' => 'Full Body', 'difficulty' => 'Intermediate', 'duration' => 8, 'calories' => 110, 'equipment' => 'Bodyweight', 'description' => 'Excellent conditioning and explosive power combination.'],
        ['name' => 'Plank', 'muscle' => 'Core', 'difficulty' => 'Beginner', 'duration' => 8, 'calories' => 40, 'equipment' => 'Mat', 'description' => 'Core stability and posture support.'],
        ['name' => 'Mountain Climber', 'muscle' => 'Core', 'difficulty' => 'Intermediate', 'duration' => 10, 'calories' => 80, 'equipment' => 'Mat', 'description' => 'Cardio and core endurance in one drill.']
    ];
}

function getMeals() {
    return [
        ['name' => 'Greek Yogurt Bowl', 'calories' => 260, 'protein' => 20, 'carbs' => 20, 'fat' => 10, 'category' => 'Breakfast'],
        ['name' => 'Chicken Wrap', 'calories' => 420, 'protein' => 35, 'carbs' => 40, 'fat' => 14, 'category' => 'Lunch'],
        ['name' => 'Salmon Rice Plate', 'calories' => 560, 'protein' => 38, 'carbs' => 45, 'fat' => 24, 'category' => 'Dinner'],
        ['name' => 'Trail Mix', 'calories' => 180, 'protein' => 5, 'carbs' => 16, 'fat' => 10, 'category' => 'Snacks']
    ];
}

function getAchievements() {
    return [
        ['name' => 'First Steps', 'description' => 'Completed your first workout.'],
        ['name' => 'Hydration Hero', 'description' => 'Reached your water goal for 3 days.'],
        ['name' => 'Consistency King', 'description' => 'Maintained a 7-day streak.']
    ];
}

function getGoalProgress($current, $target) {
    if ($target <= 0) {
        return 0;
    }
    return min(100, (int) round(($current / $target) * 100));
}
?>
