# Online Quiz System

## Overview
The Online Quiz System is a web application that allows users to take quizzes, view their results, and track their performance over time. It is built using PHP, HTML, CSS, and JavaScript, leveraging the Bootstrap framework for responsive design.

## Project Structure
```
Quiz
├── css
│   ├── bootstrap.min.css        # Minified CSS styles for Bootstrap
│   ├── bootstrap-theme.min.css   # Minified theme styles for Bootstrap
│   ├── font.css                 # Custom font styles
│   └── welcome.css              # Custom styles for the welcome page
├── js
│   ├── bootstrap.min.js         # Minified JavaScript code for Bootstrap
│   └── jquery.js                # jQuery library
├── database.php                 # Database connection and configuration
├── login.php                    # User login functionality
├── logout.php                   # User logout functionality
├── update.php                   # Handles updates to user scores and quiz results
└── welcome.php                  # Main dashboard for logged-in users
```

## Features
- User authentication (login/logout)
- Quiz management (view available quizzes, start quizzes)
- Result tracking (view past quiz results and scores)
- Ranking system (view overall scores and rankings)

## Setup Instructions
1. Clone the repository to your local machine.
2. Ensure you have XAMPP or a similar server environment installed.
3. Place the project folder in the `htdocs` directory of your XAMPP installation.
4. Create a database and import the necessary tables as per the provided SQL scripts (if available).
5. Update the `database.php` file with your database credentials.
6. Start the XAMPP server and navigate to `http://localhost/Quiz` in your web browser.

## Usage
- Access the login page to authenticate.
- Once logged in, you will be redirected to the welcome page where you can view available quizzes and your history.
- After completing quizzes, you can view your results and overall ranking.

## Contributing
Contributions are welcome! Please fork the repository and submit a pull request for any enhancements or bug fixes.