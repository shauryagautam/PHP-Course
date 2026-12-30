# Student Instructions (Fork + GitHub Codespaces)

Welcome! Follow these steps to study, run PHP code in the cloud, and submit your work in your own folder without affecting the main course files.

---

## Student Workflow (4 Simple Steps)

### Step 1: Fork the Repository
1. Sign in to GitHub and open `https://github.com/shauryagautam/PHP-Course`.
2. Click **Fork** (top right) → **Create fork**.
   - This creates your own personal copy of the repository under your GitHub account.

### Step 2: Open in GitHub Codespaces
1. Open **your forked repository** (not the original one).
2. Click **Code** → **Codespaces** tab → **Create codespace on `main`**.
3. Wait for the environment to build (`.devcontainer/devcontainer.json` automatically sets up PHP 8.4 and VS Code extensions).

### Step 3: Practice & Save Your Code in Your Own Folder
1. Create a folder with your name inside `students/`, for example:
   ```text
   students/your-name/
   ```
   *(Use lowercase and hyphens, e.g. `students/asha-sharma/`.)*
2. Add and test your PHP files inside your folder:
   ```bash
   php students/your-name/practice.php
   ```
   Or start the built-in web server for HTML + PHP files:
   ```bash
   php -S 0.0.0.0:8080 -t students/your-name
   ```

### Step 4: Commit, Push, and Submit a Pull Request
1. Save and push your changes to **your fork**:
   ```bash
   git add students/your-name/
   git commit -m "Add practice files for <your-name>"
   git push
   ```
2. Go to your fork on GitHub and click **Contribute → Open pull request** to submit your folder for review.

---

## Getting New Course Updates

Whenever new units or notes are added to the main repository:
1. Open your fork on GitHub.
2. Click **Sync fork → Update branch**.
3. In your Codespace terminal, run:
   ```bash
   git pull
   ```

---

## Important Rules
- **Only add/edit files inside `students/<your-name>/`.** Do not modify `01-*`–`06-*`, `.devcontainer/`, `README.md`, or other students' folders.
- **Save your free Codespaces hours:** GitHub Free includes 120 core-hours/month (~60 hours on a 2-core machine). Always **Stop** your Codespace when you finish studying.
- **Keep commits clean:** Do not upload `.zip` files, videos, or `/vendor/` folders.
