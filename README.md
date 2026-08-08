# Voice-Controlled AI-Enhanced Learning Management System (LMS)

An accessible, voice-driven, and AI-powered Learning Management System designed to empower visually impaired students through hands-free navigation, screen reading, and intelligent low-resource multilingual content explanation.

---

## 📌 Overview

Traditional LMS platforms rely heavily on visual interaction, creating accessibility barriers for visually impaired students. This project addresses those challenges by integrating hands-free navigation, intelligent screen reading, and AI-driven content explanations into a single web application:

* **Voice Navigation & Control:** Enables complete hands-free UI traversal using speech recognition and text-to-speech technologies.


* **Multilingual AI Content Explanation:** Integrates with the Google Gemini API to translate and explain complex academic materials (including tables, charts, and mathematical concepts) in English, Bengali, and Persian.


* **Comprehensive Academic Workflows:** Provides essential LMS features covering course management, assessment weightage configuration, assignment processing, automated grade calculation, announcements, and group projects.



---

## ✨ Key Features

### 🎙️ Voice-Controlled Accessibility Assistant

* **Hands-Free Navigation:** Execute voice commands to open courses, materials, assignments, and announcements without keyboard or mouse dependency.


* **Integrated Screen Reader:** Full voice control over audio reading, including functions to start, pause, resume, stop, and repeat text.


* **Web Speech API Integration:** Uses client-side speech recognition and audio synthesis for low-latency interaction.



### 🤖 AI-Powered Multilingual Content Explanation

* **Interactive AI Tutoring:** Powered by the Google Gemini API to analyze course documents and respond to follow-up student queries in real time.


* **Low-Resource Multilingual Support:** Delivers text and audio explanations with native pronunciation in **English**, **Bengali**, and **Persian**.


* **Visual Content Interpretation:** Translates complex text, tables, and charts into simple audio breakdowns.



### 📚 Core LMS Management

* **Professor Module:** Create courses with auto-generated 8-character join codes, publish materials, configure weighted grading rules, grade submissions, and assign group tasks.


* **Student Module:** Enroll via join codes, access learning materials, submit individual or group assignments, track weighted course performance, and join project teams.



---

## 🛠️ Tech Stack & Architecture

| Component | Technology / Framework |
| --- | --- |
| **Frontend** | HTML5, CSS3, JavaScript, Web Speech API (STT/TTS)

 |
| **Backend** | PHP Runtime (Apache Web Server / XAMPP Environment)

 |
| **Database** | MySQL (via `mysqli`)

 |
| **AI Engine** | Google Gemini API (RESTful HTTPS integration)

 |

---

## 🗣️ Supported Voice Commands

| Command | Action |
| --- | --- |
| `"Open my courses"` | Navigates directly to the student course dashboard.

 |
| `"Read this page"` | Triggers the built-in screen reader to read active page content.

 |
| `"Explain this material"` | Sends document context to Gemini AI for an audio/text breakdown.

 |
| `"Summarize this section"` | Generates a simplified summary of the selected reading.

 |
| `"Pause reading"` / `"Repeat that"` | Controls Text-to-Speech playback state.

 |
| `"Open announcements"` | Navigates to and reads unread course notifications.

 |

---

## 🚀 Installation & Setup

### Prerequisites

* [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL)


* Active Google Gemini API Key


* Modern Web Browser with Web Speech API support (Google Chrome recommended)



### Step-by-Step Setup

1. **Clone the Repository:**
```bash
git clone https://github.com/your-username/voice-ai-lms.git
cd voice-ai-lms

```


2. **Deploy to Local Server:**
* Move or copy the repository directory into your XAMPP `htdocs` folder (e.g., `C:/xampp/htdocs/voice-ai-lms`).


3. **Database Configuration:**
* Start the **Apache** and **MySQL** services in your XAMPP Control Panel.


* Navigate to `http://localhost/phpmyadmin` in your web browser.
* Create a new database named `lms_db`.
* Import the provided SQL database schema file (e.g., `database/schema.sql`).

```

5. **Run the Application:**
* Open your browser and navigate to `http://localhost/voice-ai-lms`.

---

## 👥 Authors & Acknowledgments

* **Developers:**
* Shahr Bano Rezai (ID: 222059)
* Fakhrunnisa Mohammadi (ID: 220088)
* **Course Supervisor:** Professor Mahady Hasan
* **Course:** CSCI4004 Software Engineering, Department of Computer Science
* **Institution:** Asian University for Women

