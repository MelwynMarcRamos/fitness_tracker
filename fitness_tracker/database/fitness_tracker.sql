CREATE DATABASE IF NOT EXISTS fitness_tracker;
USE fitness_tracker;

-- Drop existing tables to allow re-importing
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS achievements;
DROP TABLE IF EXISTS goals;
DROP TABLE IF EXISTS water_logs;
DROP TABLE IF EXISTS weight_logs;
DROP TABLE IF EXISTS meal_logs;
DROP TABLE IF EXISTS nutrition_logs;
DROP TABLE IF EXISTS workout_history;
DROP TABLE IF EXISTS exercise_library;
DROP TABLE IF EXISTS workouts;
DROP TABLE IF EXISTS profiles;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(80) NOT NULL UNIQUE,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  gender VARCHAR(20) DEFAULT NULL,
  age INT DEFAULT NULL,
  height DECIMAL(5,2) DEFAULT NULL,
  weight DECIMAL(5,2) DEFAULT NULL,
  goal VARCHAR(80) DEFAULT NULL,
  role VARCHAR(20) DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE profiles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  target_weight DECIMAL(5,2) DEFAULT NULL,
  body_fat DECIMAL(5,2) DEFAULT NULL,
  bmi DECIMAL(5,2) DEFAULT NULL,
  muscle_mass DECIMAL(5,2) DEFAULT NULL,
  waist DECIMAL(5,2) DEFAULT NULL,
  chest DECIMAL(5,2) DEFAULT NULL,
  arms DECIMAL(5,2) DEFAULT NULL,
  legs DECIMAL(5,2) DEFAULT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE workouts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT,
  category VARCHAR(80) DEFAULT NULL,
  difficulty VARCHAR(40) DEFAULT NULL,
  duration INT DEFAULT 0,
  calories INT DEFAULT 0,
  equipment VARCHAR(120) DEFAULT NULL,
  exercises INT DEFAULT 0,
  rest_time INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE exercise_library (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  target_muscle VARCHAR(80) DEFAULT NULL,
  difficulty VARCHAR(40) DEFAULT NULL,
  description TEXT,
  sets INT DEFAULT 0,
  reps INT DEFAULT 0,
  duration INT DEFAULT 0,
  equipment VARCHAR(120) DEFAULT NULL,
  calories INT DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL
);

CREATE TABLE workout_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  workout_id INT DEFAULT NULL,
  status VARCHAR(40) DEFAULT 'completed',
  duration INT DEFAULT 0,
  calories INT DEFAULT 0,
  completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (workout_id) REFERENCES workouts(id) ON DELETE SET NULL
);

CREATE TABLE nutrition_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  meal_name VARCHAR(120) NOT NULL,
  category VARCHAR(40) DEFAULT NULL,
  calories INT DEFAULT 0,
  protein INT DEFAULT 0,
  carbohydrates INT DEFAULT 0,
  fat INT DEFAULT 0,
  sugar INT DEFAULT 0,
  fiber INT DEFAULT 0,
  serving_size VARCHAR(80) DEFAULT NULL,
  logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE meal_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  meal_name VARCHAR(120) NOT NULL,
  calories INT DEFAULT 0,
  protein INT DEFAULT 0,
  carbohydrates INT DEFAULT 0,
  fat INT DEFAULT 0,
  category VARCHAR(40) DEFAULT NULL,
  logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE weight_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  weight DECIMAL(5,2) NOT NULL,
  logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE water_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  amount INT DEFAULT 0,
  logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE goals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(160) NOT NULL,
  target_value INT DEFAULT 0,
  current_value INT DEFAULT 0,
  unit VARCHAR(40) DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE achievements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT,
  earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(160) NOT NULL,
  message TEXT,
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(160) NOT NULL,
  summary TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE sessions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  session_id VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (full_name, username, email, password, gender, age, height, weight, goal, role) VALUES
('Admin User', 'admin', 'admin@example.com', '$2y$10$pvnZZi5la4ZHXAgcirUk6eTM/csTV1A1BO7nNMB64WINhrL7lswsC', 'Male', 34, 180.00, 82.00, 'Stay Fit', 'admin');

SET @admin_id = LAST_INSERT_ID();
INSERT INTO profiles (user_id, target_weight, body_fat, bmi, muscle_mass, waist, chest, arms, legs) VALUES (@admin_id, 78.00, 15.50, 25.30, 42.00, 86.00, 108.00, 35.00, 58.00);
INSERT INTO workouts (name, description, category, difficulty, duration, calories, equipment, exercises, rest_time) VALUES
('Beginner Burn', 'Gentle cardio and mobility flow.', 'Cardio', 'Beginner', 25, 220, 'Mat', 8, 30),
('Strength Foundations', 'Core strength training with dumbbells.', 'Strength', 'Beginner', 35, 280, 'Dumbbells', 10, 45),
('HIIT Ignite', 'Fast interval training to elevate fitness.', 'HIIT', 'Intermediate', 20, 320, 'Bodyweight', 8, 20),
('Power Flow', 'Flexibility and balance sequence.', 'Yoga', 'Intermediate', 30, 180, 'Mat', 9, 20),
('Upper Body Blast', 'Push and pull strength circuit.', 'Upper Body', 'Advanced', 40, 360, 'Bench', 10, 45);

INSERT INTO exercise_library (name, target_muscle, difficulty, description, sets, reps, duration, equipment, calories) VALUES
('Goblet Squat', 'Legs', 'Beginner', 'Lower-body strength movement.', 3, 12, 12, 'Dumbbell', 90),
('Push-Up', 'Chest', 'Beginner', 'Classic upper-body push.', 3, 12, 10, 'Bodyweight', 70),
('Burpee', 'Full Body', 'Intermediate', 'Explosive conditioning.', 3, 10, 8, 'Bodyweight', 110),
('Plank', 'Core', 'Beginner', 'Core stability hold.', 3, 1, 8, 'Mat', 40),
('Mountain Climber', 'Core', 'Intermediate', 'Cardio strength drill.', 3, 20, 10, 'Mat', 80),
('Deadlift', 'Back', 'Intermediate', 'Hip hinge pattern.', 4, 8, 14, 'Barbell', 120),
('Lateral Raise', 'Shoulders', 'Beginner', 'Shoulder isolation.', 3, 15, 12, 'Dumbbells', 70),
('Romanian Deadlift', 'Hamstrings', 'Intermediate', 'Posterior chain focus.', 4, 10, 15, 'Barbell', 130),
('Jump Rope', 'Cardio', 'Beginner', 'Rhythmic conditioning.', 3, 60, 10, 'Rope', 100),
('Glute Bridge', 'Glutes', 'Beginner', 'Hip extension movement.', 3, 15, 10, 'Bodyweight', 60);

INSERT INTO nutrition_logs (user_id, meal_name, category, calories, protein, carbohydrates, fat, sugar, fiber, serving_size) VALUES
(@admin_id, 'Greek Yogurt Bowl', 'Breakfast', 260, 20, 20, 10, 8, 4, '1 bowl'),
(@admin_id, 'Chicken Wrap', 'Lunch', 420, 35, 40, 14, 5, 6, '1 wrap'),
(@admin_id, 'Salmon Rice Plate', 'Dinner', 560, 38, 45, 24, 3, 5, '1 plate');

INSERT INTO weight_logs (user_id, weight) VALUES (@admin_id, 82.0), (@admin_id, 81.2), (@admin_id, 80.4);
INSERT INTO water_logs (user_id, amount) VALUES (@admin_id, 1500), (@admin_id, 2200), (@admin_id, 2800);
INSERT INTO goals (user_id, title, target_value, current_value, unit) VALUES (@admin_id, 'Daily Steps', 10000, 8200, 'steps'), (@admin_id, 'Water Intake', 3000, 2800, 'ml'), (@admin_id, 'Workout Sessions', 5, 3, 'days');
INSERT INTO achievements (user_id, name, description) VALUES (@admin_id, 'First Steps', 'Completed your first workout.'), (@admin_id, 'Hydration Hero', 'Reached your water goal for 3 days.');
INSERT INTO notifications (user_id, title, message) VALUES (@admin_id, 'Workout Reminder', 'Your strength session is due today.'), (@admin_id, 'Goal Update', 'You are 90% to your water goal.');
INSERT INTO reports (user_id, title, summary) VALUES (@admin_id, 'Weekly Report', 'Excellent consistency this week.');
INSERT INTO admins (user_id) VALUES (@admin_id);
