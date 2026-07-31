# PROJECT MANAGEMENT SYSTEM - COMPLETE SETUP GUIDE

> Last Updated: 2026-07-31

---

# TECHNOLOGY STACK

Frontend
- HTML
- SCSS
- JavaScript (ES6+)
- React
- Vite

Backend
- PHP
- REST API

Infrastructure
- Docker

Version Control
- Git
- GitHub

Database (Later)
- MySQL

---

# REQUIRED SOFTWARE

## Git

Purpose
- Version Control
- Team Collaboration

Download
https://git-scm.com/

Verify

```bash
git --version
```

---

## Node.js (LTS)

Purpose
- Runs JavaScript outside the browser
- Installs npm

Download
https://nodejs.org/

Verify

```bash
node -v
npm -v
```

---

## VS Code

Download

https://code.visualstudio.com/

Recommended Extensions

- Docker
- GitLens
- ESLint
- Prettier
- Error Lens
- SCSS IntelliSense
- ES7+ React Snippets
- Auto Rename Tag
- Path Intellisense

---

## Docker Desktop

Purpose

Runs containers for

- React
- PHP
- MySQL (later)

Download

https://docker.com/

NOTE

Docker Desktop required WSL2 on Windows.

During our setup we enabled the required Windows features and restarted Windows.

I DO NOT remember the exact PowerShell commands used because that part of the conversation was lost.

---

# PROJECT STRUCTURE

Project-Management-System/

```text
backend/
│
├── api/
│   └── Dockerfile
│
frontend/
│
├── public/
│
├── src/
│   ├── components/
│   ├── pages/
│   │   ├── home/
│   │   └── index/
│   │       ├── index.jsx
│   │       └── index.scss
│   │
│   └── main.jsx
│
├── Dockerfile
├── index.html
├── package.json
├── package-lock.json
├── vite.config.js
└── .gitignore

docker-compose.yml
README.md
.gitignore
```

---

# WHY EACH FILE EXISTS

## index.html

Purpose

The only HTML page.

Contains

```html
<div id="root"></div>
```

React renders inside this div.

Nothing else should live here besides metadata.

---

## main.jsx

Purpose

Starts React.

Creates the React Root.

Imports the main page.

Should stay very small.

Example

```jsx
import ReactDOM from "react-dom/client";
import IndexPage from "./pages/index/index";

ReactDOM.createRoot(document.getElementById("root")).render(
    <IndexPage />
);
```

---

## index.jsx

Purpose

The actual page component.

The function name DOES NOT have to be App.

These are all valid:

```jsx
function App() {}
function Home() {}
function IndexPage() {}
function Dashboard() {}
```

React only cares about what you export and import.

Example

```jsx
export default IndexPage;
```

---

## SCSS

Each page should own its own SCSS.

Example

```text
pages/

home/
    index.jsx
    index.scss

login/
    index.jsx
    index.scss
```

---

## Components

Reusable UI.

Example

```text
components/

Navbar/
Sidebar/
Button/
Modal/
Card/
```

Components can be imported into any page.

---

# REACT FLOW

Browser

↓

index.html

↓

<div id="root">

↓

main.jsx

↓

ReactDOM.createRoot()

↓

<Page />

↓

Components

↓

Rendered HTML

---

# VITE

Purpose

Development server.

Benefits

- Fast startup
- Hot Reload
- Bundling
- Modern React support

Install

```bash
npm install react react-dom
npm install -D vite @vitejs/plugin-react
```

Run

```bash
npm run dev
```

Open

http://localhost:5173

---

# GIT WORKFLOW

Before starting work

```bash
git pull
```

After finishing

```bash
git add .
git commit -m "Meaningful message"
git push
```

If package.json changes

Everyone runs

```bash
npm install
```

---

# .gitignore

Should include

```gitignore
node_modules/
dist/
.env
.vscode/
```

Never upload

- node_modules
- dist

---

# DOCKER

Current Status

✓ Dockerfiles created

✓ docker-compose.yml created

Configuration still needs to be completed.

---

# THINGS I REMEMBER 100%

✓ Git workflow

✓ React structure

✓ Vite installation

✓ npm installation

✓ localhost:5173 working

✓ Project folder structure

✓ Why main.jsx exists

✓ Why index.html only has #root

✓ Components vs Pages

✓ React + PHP + REST + Docker stack

---

# THINGS I DO NOT REMEMBER 100%

Because part of the conversation was lost.

- Exact WSL installation commands
- Exact Windows Feature checklist
- Exact Docker Desktop setup sequence
- Exact PowerShell commands used
- Anything completed with Google AI after our conversation ended

I will NOT guess these.