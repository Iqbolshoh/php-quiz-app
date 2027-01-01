# ❓ PHP Quiz App

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Storage](https://img.shields.io/badge/storage-JSON_files-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> 🎯 A small multiple-choice quiz app: build questions on one page, take the quiz on another, and every finished attempt is saved. Plain PHP endpoints, vanilla JavaScript and two JSON files. No database, no framework, no build step.

The management page (`index.html`) adds, edits and deletes questions through a tiny JSON API in `backend/quiz/`. The quiz page (`quiz.html`) loads the questions, shuffles them and their options, runs a timer and a progress bar, and after you submit it saves the score to `backend/data/quiz_result.json` and shows a result window.

![Quiz page](./screenshots/quiz-answered.webp)

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How to Use](#-how-to-use)
- [🚀 Getting Started](#-getting-started)
- [🔌 API](#-api)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

### 📝 Taking the quiz

- 🔀 **Shuffled questions and options** on every attempt.
- ⏱️ **Timer** that counts up from `00:00`.
- 📊 **Progress bar** that fills as you answer.
- 🏆 **Result window** with the score, the percentage, the time taken and a short message (🎉 80 %+, 👍 60 %+, 💪 below) — a score of 0 counts too.
- ❔ **Unanswered check** — asks before you submit with questions left blank.
- 📭 **Empty state** with a link to the manager when there are no questions yet.
- 🔁 **Try again** reloads and reshuffles the quiz.
- 💾 **Saved results** — every attempt is stored with a timestamp in `backend/data/quiz_result.json`.

### 🛠️ Managing questions

- ➕ **Add questions** with any number of options (at least two) and mark the correct one with a radio button.
- ✅ **Correct answer highlighted** in green in the question list.
- ✏️ **Edit** a question, its options and the correct answer in a Bootstrap modal.
- 🗑️ **Delete** a question after a confirmation.
- 🔢 **Question counter** badge next to the list.
- 💬 **Clear feedback** — form errors appear above the form, and a green toast confirms every add, update and delete.
- 🧪 **Server-side checks** — empty text, fewer than two options, duplicate options, an answer that is not one of the options or a duplicate id are rejected with a JSON error message.
- 🛡️ **Safe output** — questions and options are shown as plain text, so HTML in them is never run.
- 🔒 **File locking** when the JSON files are written.
- 📱 **Responsive** layout for phones.

## 📸 Screenshots

### 📝 Quiz

| Start | Answered |
| :---: | :---: |
| ![Quiz](./screenshots/quiz.webp) | ![Answered](./screenshots/quiz-answered.webp) |

| Result | Score of 0 |
| :---: | :---: |
| ![Quiz result](./screenshots/quiz-result.webp) | ![Zero score](./screenshots/quiz-result-zero.webp) |

<p align="center"><b>No questions yet</b><br><img src="./screenshots/quiz-empty.webp" alt="Empty quiz" width="70%"></p>

### 🛠️ Question management

| Question list | New question filled in |
| :---: | :---: |
| ![Management page](./screenshots/admin.webp) | ![Add form](./screenshots/admin-add-filled.webp) |
| **Question added** | **Edit modal** |
| ![Question added](./screenshots/admin-added.webp) | ![Edit](./screenshots/admin-edit.webp) |

| **Question updated** | **Form error** |
| ![Question updated](./screenshots/admin-updated.webp) | ![Form error](./screenshots/admin-add-error.webp) |

### 📱 Mobile

| Management | Quiz | Result |
| :---: | :---: | :---: |
| <img src="./screenshots/mobile-admin.webp" alt="Mobile management" width="240"> | <img src="./screenshots/mobile-quiz.webp" alt="Mobile quiz" width="240"> | <img src="./screenshots/mobile-quiz-result.webp" alt="Mobile result" width="240"> |

## 🧭 How to Use

1. 🌐 Open the home page — this is the question manager.
2. ✍️ Type a question, fill in the options, click the circle next to the correct one and press **Save Question**. **Add Option** adds more rows, the red ✕ removes one.
3. ✏️ Use **Edit** or **Delete** on any question in the list.
4. ▶️ Press **Start Quiz**, pick an answer for each question and press **Submit Quiz** to see your result. **Manage questions** takes you back.

> ⚠️ The management page has no login, and `backend/data/questions.json` (which the quiz reads) contains the correct answers. Run it locally or put it behind authentication before you publish it.

## 🚀 Getting Started

### Requirements

- PHP **7.4+** (only the default `json` extension)
- An internet connection for the Bootstrap and Font Awesome CDNs

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-quiz-app.git
cd php-quiz-app
```

### 2️⃣ Run it

```bash
php -S localhost:8000
```

Open <http://localhost:8000> for the question manager and <http://localhost:8000/quiz.html> for the quiz.

On Apache or Nginx, copy the folder into your web root. The web server user needs write access to `backend/data/`.

## 🔌 API

All endpoints live in `backend/quiz/` and share `backend/lib.php`. They take and return JSON, the write endpoints accept only `POST`, and bad input gets `{"success": false, "message": "..."}` with a 4xx status.

| Endpoint | Method | Body | Does |
| --- | --- | --- | --- |
| `get.php` | GET | — | Returns every question |
| `add.php` | POST | `{id, quiz, options[], answer}` | Adds a question |
| `edit.php` | POST | `{id, quiz, options[], answer}` | Updates a question by id |
| `delete.php` | POST | `{id}` | Deletes a question by id |
| `save-result.php` | POST | `{score, total, time}` | Appends a quiz result; the percentage and timestamp are added by the server |

## 🗂 Structure

```
php-quiz-app/
├── index.html               # Question manager (add, edit, delete)
├── quiz.html                # Quiz page (timer, progress bar, results)
├── css/
│   ├── styles.css           # Manager styles
│   └── quiz.css             # Quiz styles
├── backend/
│   ├── lib.php              # Shared helpers: JSON responses, file read/write with a lock, validation
│   ├── quiz/
│   │   ├── get.php          # List questions
│   │   ├── add.php          # Add a question
│   │   ├── edit.php         # Update a question
│   │   ├── delete.php       # Delete a question
│   │   └── save-result.php  # Save a quiz result
│   └── data/
│       ├── questions.json   # Questions: id, quiz, options, answer
│       └── quiz_result.json # Results: score, total, percentage, time, timestamp
└── screenshots/             # Images used in this README
```

## 🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)

- **Backend:** plain PHP endpoints writing JSON files
- **Frontend:** HTML, Bootstrap 5 (CDN), vanilla JavaScript with `fetch`, Font Awesome icons

## 🤝 Contributing

Contributions are welcome! A few ideas:

- 🔐 a login for the question manager;
- 🔒 scoring on the server so the answers stay private (today `get.php` sends the answers to the browser);
- 📈 a page that lists the saved results;
- 🗂️ several quizzes or categories;
- ⏳ an optional time limit.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
