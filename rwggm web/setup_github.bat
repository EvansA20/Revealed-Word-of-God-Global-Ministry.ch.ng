@echo off
echo 🚀 Setting up GitHub Repository for RWGGM Web
echo.

echo Step 1: Checking Git status...
git status
echo.

echo Step 2: Adding remote origin...
echo Please enter your GitHub username:
set /p GITHUB_USER=
git remote add origin https://github.com/%GITHUB_USER%/rwggm-web.git
echo.

echo Step 3: Setting main branch...
git branch -M main
echo.

echo Step 4: Pushing to GitHub...
git push -u origin main
echo.

echo ✅ Repository pushed to GitHub!
echo.
echo Next steps:
echo 1. Go to https://github.com/%GITHUB_USER%/rwggm-web
echo 2. Enable GitHub Pages in Settings
echo 3. Or connect to Vercel/Railway for full deployment
echo.
echo Your repository: https://github.com/%GITHUB_USER%/rwggm-web
pause