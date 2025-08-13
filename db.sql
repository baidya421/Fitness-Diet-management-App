CREATE TABLE users (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    email VARCHAR(100),
    password VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- health_data table
CREATE TABLE health_data (
    dataID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT,
    weight DECIMAL(5,2),
    height DECIMAL(5,2),
    blood_pressure VARCHAR(20),
    date DATE,
    FOREIGN KEY (userID) REFERENCES users(userID)
);

-- workout_logs table
CREATE TABLE workout_logs (
    logID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT,
    workout_type VARCHAR(50),
    duration INT,
    calories_burned INT,
    date DATE,
    FOREIGN KEY (userID) REFERENCES users(userID)
);

-- meal_plans table
CREATE TABLE meal_plans (
    mealID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT,
    meal_name VARCHAR(100),
    calories INT,
    date DATE,
    meal_description TEXT,
    FOREIGN KEY (userID) REFERENCES users(userID)
);

