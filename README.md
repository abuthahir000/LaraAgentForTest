# EduHelperAgent – Laravel + LarAgent Educational Chatbot

EduHelperAgent is a small Laravel application that uses **LarAgent** and an LLM provider (**Groq**) to help school students learn about three specific topics:

- 🌍 Solar System
- ➗ Fractions
- 💧 Water Cycle

The chatbot is intentionally limited to these topics to ensure focused, age-appropriate learning.

---

## ✨ Features

- AI chatbot implemented using **LarAgent** (`EduHelperAgent`)
- Answers **only** questions related to:
  - Solar System
  - Fractions
  - Water Cycle
- Each response is **limited to under 60 words**
- For unsupported topics, the bot replies with:

  ```
  I can only help with Solar System, Fractions, or Water Cycle for now 😊
  ```

- Conversation history is maintained **per browser session**, so the chatbot remembers previous messages

---

## 🧰 Tech Stack

- Laravel 10+
- PHP 8.3+
- LarAgent
- Groq LLM Provider (Llama 3.x model)

---

## 🚀 Installation

## 🔑 Configure LLM Provider (Groq)

Add your Groq API key in `.env`:

```env
GROQ_API_KEY=your-groq-api-key-here
```

In `app/AiAgents/EduHelperAgent.php`:

```php
protected $provider = 'groq';
protected $model = 'llama-3.1-8b-instant';
```

---

## ▶️ Running the Application

```bash
php artisan serve
```

Open:

```
http://127.0.0.1:8000
```

---

## 🧠 How It Works

- Topic validation is done before calling the LLM
- Session ID is used to keep conversation history
- Responses are trimmed to ~60 words

---

## 📁 Key Files

- `app/AiAgents/EduHelperAgent.php`
- `app/Http/Controllers/ChatController.php`
- `resources/views/chat.blade.php`
- `config/laragent.php`
- `routes/web.php`

---

## 📝 Notes

This project is built for AI agent integration in Laravel using LarAgent.
