\# QUICKBITE HUB – VERSION CONTROL AND GITHUB



\## 1. Overview



QuickBite Hub uses Git and GitHub for source code management, version control and project backup.



\*\*GitHub Repository:\*\*  

https://github.com/Sizza03/QuickBite-Hub



\## 2. Purpose of Version Control



\- Maintain a history of project changes.

\- Keep an online copy of the source code.

\- Track development progress.

\- Recover previous versions when necessary.

\- Support future collaboration if additional developers join the project.



\## 3. Current Development Workflow



The project is currently managed by one developer.



The development process follows these steps:



1\. Edit project files locally.

2\. Test changes using XAMPP.

3\. Stage the changes using Git.

4\. Commit changes with descriptive messages.

5\. Push updates to GitHub.



\## 4. Common Git Commands



Check project status:



```bash

git status

```



Stage changes:



```bash

git add .

```



Commit changes:



```bash

git commit -m "Describe your changes"

```



Push changes:



```bash

git push

```



Download the latest repository changes:



```bash

git pull

```



\## 5. Repository Security



\- Never commit database passwords or API secrets.

\- Keep `db.php` and environment files out of GitHub.

\- Use `db.example.php` as a configuration template.

\- Review files before committing changes.



\## 6. Future Collaboration



The repository can support additional developers in the future through shared access, branches and pull requests.



\## 7. Repository Link



https://github.com/Sizza03/QuickBite-Hub

