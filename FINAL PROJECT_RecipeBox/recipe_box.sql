DROP DATABASE IF EXISTS recipe_box;

CREATE DATABASE recipe_box;

USE recipe_box;


-- LOOKUP TABLE: CUISINES


CREATE TABLE cuisines (
    cuisine_id INT AUTO_INCREMENT PRIMARY KEY,
    cuisine_name VARCHAR(100) NOT NULL UNIQUE
);


-- MAIN TABLE: RECIPES


CREATE TABLE recipes (
    recipe_id INT AUTO_INCREMENT PRIMARY KEY,
    recipe_name VARCHAR(150) NOT NULL,
    recipe_type ENUM('Main Dish', 'Dessert') NOT NULL,
    description VARCHAR(500) NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    prep_time INT NOT NULL,
    servings INT NOT NULL,
    cuisine_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_recipe_cuisine
        FOREIGN KEY (cuisine_id)
        REFERENCES cuisines(cuisine_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- SAMPLE CUISINES


INSERT INTO cuisines (cuisine_name) VALUES
('Italian'),
('Mexican'),
('American'),
('Asian');

-- SAMPLE RECIPES

INSERT INTO recipes
(recipe_name, recipe_type, description, ingredients,
 instructions, prep_time, servings, cuisine_id)
VALUES

(
    'Spaghetti Bolognese',
    'Main Dish',
    'Traditional Italian pasta with a rich meat sauce.',
    'Spaghetti, ground beef, tomato sauce, onion, garlic.',
    'Cook spaghetti. Prepare the meat sauce in a pan. Combine and serve.',
    40,
    4,
    1
),

(
    'Chicken Tacos',
    'Main Dish',
    'Seasoned chicken served in soft tortillas.',
    'Chicken breast, tortillas, lettuce, tomato, cheese.',
    'Cook seasoned chicken. Prepare toppings and assemble tacos.',
    30,
    3,
    2
),

(
    'Classic Cheeseburger',
    'Main Dish',
    'A homemade beef burger with cheese and fresh toppings.',
    'Ground beef, burger buns, cheese, lettuce, tomato.',
    'Grill the beef patties. Add cheese and assemble the burgers.',
    25,
    2,
    3
),

(
    'Chicken Fried Rice',
    'Main Dish',
    'Asian-inspired fried rice with chicken and vegetables.',
    'Rice, chicken, eggs, carrots, peas, soy sauce.',
    'Cook chicken. Add vegetables, rice, eggs and soy sauce to a pan.',
    35,
    4,
    4
),

(
    'Chocolate Brownies',
    'Dessert',
    'Rich chocolate brownies with a soft centre.',
    'Chocolate, butter, sugar, eggs, flour, cocoa powder.',
    'Mix ingredients. Pour into a baking tray and bake until set.',
    45,
    8,
    3
),

(
    'Tiramisu',
    'Dessert',
    'Classic Italian dessert with coffee-soaked biscuits.',
    'Ladyfingers, coffee, mascarpone, eggs, sugar, cocoa powder.',
    'Layer coffee-soaked ladyfingers with mascarpone mixture. Chill before serving.',
    60,
    6,
    1
);

-- ADMINISTRATOR TABLE

CREATE TABLE administrators (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Replace the placeholder with a real PHP password_hash() value.
INSERT INTO administrators (username, password_hash)
VALUES ('admin', '$2y$12$PAM/peFGqOmaCKRZ9rC1x.sVqwDkY.0qrTDTxJO6p8yDimMcKFQGq');


CREATE USER IF NOT EXISTS
'recipe_user'@'localhost'
IDENTIFIED BY 'ChangeThis_DB_Password_2026!';

ALTER USER 'recipe_user'@'localhost'
IDENTIFIED BY 'ChangeThis_DB_Password_2026!';

GRANT SELECT, INSERT, UPDATE, DELETE
ON recipe_box.*
TO 'recipe_user'@'localhost';

FLUSH PRIVILEGES;