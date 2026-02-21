# 🌸 Skin Type Analysis System (Expert System)

A web-based expert system designed to analyze skin types and provide personalized skincare recommendations using **PHP** and **Prolog-based logic**.

---

## 🚀 System Overview
This project combines a classic web interface with a logic programming backend to deliver accurate skin assessments. It evaluates user responses through an 8-question survey and determines the skin category (Dry, Oily, Normal, Combination, or Sensitive) along with suitable active ingredients.

## 🧠 Logic & Workflow
The system follows a structured flow from data collection to logical inference:

1.  **Data Collection:** Users answer 8 targeted questions regarding their skin condition via `questionnaire.php`.
2.  **Session & State Management:** Supports multi-language (English/Myanmar) and theme switching (Light/Dark) while preserving user input using PHP Sessions.
3.  **Logical Inference (Backend):**
    * Uses **Prolog** (`prolog.pl`) as the inference engine.
    * **Rules:** It calculates the skin type based on a scoring system. (e.g., Question 4 specifically triggers the "Sensitive Skin" logic).
    * **Ingredient Matching:** Once identified, the Prolog engine fetches specific active ingredients (e.g., Hyaluronic Acid for Dry Skin) based on predefined facts.
4.  **Data Persistence:** Results and user profiles are stored in a **MySQL** database.
5.  **Personalized Results:** Displays final skin type, recommended ingredients, and expert tips fetched from the database.

---

## 🛠 Tech Stack
* **Frontend:** HTML5, CSS3 (Custom Dark/Light Mode), JavaScript
* **Backend:** PHP (8.x)
* **Logic Engine:** SWI-Prolog
* **Database:** MySQL

---

## ⚙️ How to Run

### 1. Prerequisites
* Install **XAMPP / WAMP** (for Apache and MySQL).
* Install **SWI-Prolog** from [swi-prolog.org](https://www.swi-prolog.org/).

### 2. Database Setup
1. Open **phpMyAdmin**.
2. Create a new database named `skin_testing_db`.
3. Import the `skin_testing_db.sql` file provided in this repository.

### 3. Configuration
1. Move the project folder to your server's root directory (e.g., `htdocs/`).
2. Open `db_connect.php` and verify your database credentials.
3. **Important:** Open `analysis.php` and update the `$swipl_path` variable to point to your `swipl.exe` location.
   * *Example:* `$swipl_path = '"C:\Program Files\swipl\bin\swipl.exe"';`

### 4. Usage
1. Start Apache and MySQL.
2. Visit `http://localhost/[your-folder-name]/questionnaire.php` in your browser.

---

## 📁 Repository Structure
* `questionnaire.php` - Main user interface for questions.
* `analysis.php` - Bridge between PHP and Prolog logic.
* `prolog.pl` - Expert system rules and ingredient facts.
* `db_connect.php` - Database connection settings.
* `language.php` - English and Myanmar translation mappings.
* `skin_testing_db.sql` - Database schema and skincare tips.
