Skin Type Tester and Ingredients Matching System
A web-based expert system designed to analyze skin types and provide personalized skincare recommendations using PHP and Prolog-based logic.

🚀 System Overview
This project combines a classic web interface with a logic programming backend to deliver accurate skin assessments. It evaluates user responses through a questionnaire and determines the skin category (Dry, Oily, Normal, Combination, or Sensitive) along with suitable active ingredients.

🧠 Logic & Workflow
The system follows a structured flow from data collection to logical inference:

Data Collection (Frontend): Users answer 8 targeted questions regarding their skin condition via questionnaire.php.

Session & State Management: The system supports multi-language (English/Myanmar) and theme switching (Light/Dark) while preserving user input using PHP Sessions.

Logical Inference (Backend):

The system uses Prolog (prolog.pl) as the inference engine.

Skin Type Rules: It calculates the skin type based on a scoring system and specific triggers (e.g., Question 4 directly triggers the "Sensitive Skin" logic).

Ingredient Matching: Once the skin type is identified, the Prolog engine fetches specific active ingredients (e.g., Hyaluronic Acid for Dry Skin, Salicylic Acid for Oily Skin) based on predefined facts.

Data Persistence: Results and user profiles are stored in a MySQL database (skin_testing_db.sql) for record-keeping.

Personalized Results: The analysis_result.php page displays the final skin type, recommended ingredients, and expert tips fetched from the database.

🛠 Tech Stack
Frontend: HTML5, CSS3, JavaScript

Backend: PHP (Server-side processing)

Logic Engine: SWI-Prolog (Expert system rules)

Database: MySQL (Data storage)
