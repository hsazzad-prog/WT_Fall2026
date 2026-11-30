<div align="center">

# 🌐 Web Technology — Fall 2026

### Learn. Build. Debug. Repeat. 🚀

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Git](https://img.shields.io/badge/Git-F05032?style=for-the-badge&logo=git&logoColor=white)
![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)

![Semester](https://img.shields.io/badge/Semester-Fall%202026-blue)
![University](https://img.shields.io/badge/University-AIUB-darkblue)
![Purpose](https://img.shields.io/badge/Purpose-Educational-success)
![Status](https://img.shields.io/badge/Status-Active-brightgreen)

**American International University-Bangladesh (AIUB)**

A hands-on learning space for aspiring web developers.

</div>

---

## 👋 Welcome, Developers!

Welcome to the **Web Technology — Fall 2026** course repository.

This repository is designed to help students understand the fundamental
concepts of web development through practical examples, classroom
demonstrations, coding exercises, and hands-on activities.

The goal is not simply to write code, but to understand how modern
web applications work, from the browser to the server.

> 💡 Don't just copy the code. Run it, change it, break it,
> fix it, and understand why it works.

---

## 📑 Table of Contents

- [Learning Objectives](#-learning-objectives)
- [Technology Stack](#-technology-stack)
- [Learning Roadmap](#-learning-roadmap)
- [How a Web Application Works](#-how-a-web-application-works)
- [Getting Started](#-getting-started)
- [Running the Programs](#-running-the-programs)
- [Student Guidelines](#-student-guidelines)
- [Coding Challenges](#-coding-challenges)
- [Learning Resources](#-learning-resources)
- [Course Instructor](#-course-instructor)

---

## 🎯 Learning Objectives

Through this course, students will develop the skills to:

- Create structured web pages using HTML.
- Design responsive and user-friendly interfaces using CSS.
- Implement interactive features using JavaScript.
- Understand client-server architecture.
- Develop server-side applications using PHP.
- Handle HTML forms and user-submitted data.
- Implement client-side and server-side validation.
- Work with cookies and sessions.
- Connect web applications to databases.
- Understand basic web application security.
- Manage source code using Git and GitHub.

---

## 🛠 Technology Stack

| Technology | Purpose |
| :--- | :--- |
| 🌐 HTML5 | Web page structure |
| 🎨 CSS3 | Styling and layout |
| ⚡ JavaScript | Client-side programming |
| 🐘 PHP | Server-side programming |
| 🗄️ MySQL | Database management |
| 🔧 Git | Version control |
| 🐙 GitHub | Source code management |
| 🖥️ XAMPP | Local development environment |
| 💻 VS Code | Code editing |

---

## 🗺 Learning Roadmap

```mermaid
flowchart TD
    A[HTML Fundamentals] --> B[HTML Forms]
    B --> C[CSS Styling]
    C --> D[JavaScript]
    D --> E[PHP Fundamentals]
    E --> F[PHP Superglobals]
    F --> G[Form Handling and Validation]
    G --> H[File Upload]
    H --> I[Cookies and Sessions]
    I --> J[MySQL Database]
    J --> K[Web Application Development]
    K --> L[Final Project]

    style A fill:#E34F26,color:#fff
    style C fill:#1572B6,color:#fff
    style D fill:#F7DF1E,color:#000
    style E fill:#777BB4,color:#fff
    style J fill:#4479A1,color:#fff
    style L fill:#198754,color:#fff
```

---

## 🔄 How a Web Application Works

```mermaid
sequenceDiagram
    actor User
    participant Browser
    participant Server as Apache/PHP
    participant Database as MySQL

    User->>Browser: Enter information
    Browser->>Server: HTTP Request
    Server->>Server: Validate and process data
    Server->>Database: Execute SQL query
    Database-->>Server: Return results
    Server-->>Browser: HTTP Response
    Browser-->>User: Display result
```

### Server-Side Form Validation

```mermaid
flowchart TD
    A[HTML Registration Form] --> B[Submit Form]
    B --> C[PHP Server]
    C --> D{Is Data Valid?}
    D -->|Yes| E[Process Data]
    D -->|No| F[Display Error Messages]
    F --> A
    E --> G[Successful Response]

    style E fill:#198754,color:#fff
    style F fill:#DC3545,color:#fff
    style G fill:#198754,color:#fff
```

---

## 🚀 Getting Started

### Prerequisites

Before starting, make sure the following software is installed:

| Software | Download |
| :--- | :--- |
| Visual Studio Code | [Download VS Code](https://code.visualstudio.com/) |
| XAMPP | [Download XAMPP](https://www.apachefriends.org/) |
| Git | [Download Git](https://git-scm.com/downloads) |
| Google Chrome | [Download Chrome](https://www.google.com/chrome/) |

### Clone the Repository

Open Git Bash or a terminal and execute:

```bash
git clone https://github.com/hsazzad-prog/WT_Fall2026.git
```

Navigate to the repository:

```bash
cd WT_Fall2026
```

Open the repository in Visual Studio Code:

```bash
code .
```

### Get the Latest Course Materials

```bash
git pull origin main
```

> 📢 Students are encouraged to regularly update their local
> repository to access the latest course materials.

---

## ▶️ Running the Programs

### Running HTML Programs

1. Open the repository in Visual Studio Code.
2. Locate the desired HTML file.
3. Open the file using a web browser.
4. Modify the code and observe the changes.

### Running PHP Programs

1. Install and open XAMPP.
2. Start the Apache server.
3. Copy the repository into the `htdocs` directory.

```text
C:\xampp\htdocs\WT_Fall2026
```

4. Open your browser.
5. Navigate to:

```text
http://localhost/WT_Fall2026/
```

6. Select and execute the desired PHP program.

Start MySQL from the XAMPP Control Panel when working
with database-related exercises.

---

## 🐘 PHP Superglobals

| Superglobal | Description |
| :--- | :--- |
| `$_GET` | Retrieves data sent through URL parameters |
| `$_POST` | Retrieves data submitted through POST requests |
| `$_REQUEST` | Retrieves request data |
| `$_FILES` | Contains uploaded file information |
| `$_SERVER` | Contains server and request information |
| `$_SESSION` | Stores session information |
| `$_COOKIE` | Retrieves cookie information |
| `$_GLOBALS` | Access to global variables through `$GLOBALS` |

### Example: PHP Form Handling

```php
<?php

if (isset($_POST["submit"])) {

    $name = $_POST["name"] ?? "";

    if (empty($name)) {
        echo "Name is required.";
    } else {
        echo "Welcome, " . htmlspecialchars($name);
    }
}

?>
```

### Example: Accessing Uploaded Files

```php
<?php

if (isset($_FILES["myfile"])) {

    echo htmlspecialchars($_FILES["myfile"]["name"]);
    echo $_FILES["myfile"]["size"];
    echo $_FILES["myfile"]["error"];
}

?>
```

---

## 🔐 Secure Coding Practices

Students are encouraged to follow these practices:

- Always validate user input on the server.
- Never trust user-submitted data.
- Use `htmlspecialchars()` when displaying user input.
- Validate uploaded file types and sizes.
- Never store passwords as plain text.
- Use prepared statements for database queries.
- Never commit passwords or sensitive information to GitHub.
- Maintain a clean and organized project structure.

### Ignoring Uploaded Files

Create a `.gitignore` file in the repository root:

```gitignore
uploads/
.env
```

This prevents untracked uploaded files and sensitive
environment configuration files from being committed.

---

## 📝 Student Guidelines

### Before Class

- [ ] Review previous lecture materials.
- [ ] Update the local Git repository.
- [ ] Prepare the development environment.
- [ ] Complete previous coding exercises.

### During Class

- [ ] Participate in classroom activities.
- [ ] Practice the demonstrated examples.
- [ ] Ask questions when concepts are unclear.
- [ ] Understand the logic behind each program.

### After Class

- [ ] Practice independently.
- [ ] Modify existing examples.
- [ ] Identify and fix errors.
- [ ] Complete assigned tasks.
- [ ] Maintain academic integrity.

---

## 🧩 Coding Challenges

| Challenge | Difficulty |
| :--- | :--- |
| Create a personal portfolio website | 🟢 Beginner |
| Design a student registration form | 🟢 Beginner |
| Implement JavaScript form validation | 🟡 Intermediate |
| Implement PHP server-side validation | 🟡 Intermediate |
| Develop a secure file upload system | 🟡 Intermediate |
| Create a login and registration system | 🟠 Advanced |
| Develop a database-driven CRUD application | 🟠 Advanced |
| Build a complete web application | 🔴 Challenging |

> 🎯 Challenge yourself to solve each problem before
> looking at the provided solution.

---

## ⚠️ Academic Integrity

This repository is intended for educational purposes.

Students should use the provided examples as learning materials,
not as ready-made solutions for assignments or examinations.

Students are expected to:

- Write and understand their own code.
- Acknowledge external resources appropriately.
- Avoid unauthorized copying.
- Follow university academic integrity policies.
- Use AI tools responsibly and verify generated code.

---

## 📚 Learning Resources

| Resource | Link |
| :--- | :--- |
| MDN Web Docs | [Visit Website](https://developer.mozilla.org/) |
| W3Schools | [Visit Website](https://www.w3schools.com/) |
| PHP Official Documentation | [Visit Website](https://www.php.net/docs.php) |
| MySQL Documentation | [Visit Website](https://dev.mysql.com/doc/) |
| Git Documentation | [Visit Website](https://git-scm.com/doc) |
| GitHub Documentation | [Visit Website](https://docs.github.com/) |
| OWASP | [Visit Website](https://owasp.org/) |
| freeCodeCamp | [Visit Website](https://www.freecodecamp.org/) |

---

## 👨‍🏫 Course Instructor

<div align="center">

### Sazzad Hossain

**Assistant Professor**

**American International University-Bangladesh (AIUB)**

![Course](https://img.shields.io/badge/Course-Web%20Technology-blue?style=flat-square)
![Semester](https://img.shields.io/badge/Semester-Fall%202026-orange?style=flat-square)

[![GitHub](https://img.shields.io/badge/GitHub-hsazzad--prog-181717?style=for-the-badge&logo=github)](https://github.com/hsazzad-prog)
[![University](https://img.shields.io/badge/University-AIUB-0054A6?style=for-the-badge)](https://www.aiub.edu/)

</div>

---

## ⭐ Support the Repository

If you find this repository helpful:

- ⭐ Star the repository.
- 🍴 Fork it for personal practice.
- 🐛 Report errors through GitHub Issues.
- 📢 Share it with fellow learners.
- 💻 Keep practicing and building projects.

---

<div align="center">

### 💻 Happy Coding!

**Every expert was once a beginner.**

*Learn with curiosity. Code with confidence. Build with purpose.*

---

**Web Technology | Fall 2026 | AIUB**

© 2026 Sazzad Hossain

Created for educational purposes.

**Made with ❤️ for the next generation of web developers.**

</div>
