# Sikai — Student Learning Resources

Sikai is a responsive, PHP-rendered learning-resource website for BIC BSc
(Hons) Computer Science Year 1 students. It brings module links, weekly notes,
announcements and multimedia guides together in one place. This is a
student-made resource and is not an official college website.

## Features

- Module links and weekly notes for the listed Year 1 modules.
- Beginner course cards filtered from the module array with PHP.
- Course length summaries and total study time calculated with PHP array functions.
- A coursework notice and quick links to learning resources.
- A video guide, study audio track and supporting images.
- Responsive layouts built with HTML and CSS, using Flexbox and CSS Grid.
- Semantic page structure, descriptive image alternatives and native media
  controls.

## Run locally

No build step or package installation is required. PHP is needed to render the
module cards. From this directory, start PHP's local web server:

```powershell
php -S localhost:8000
```

Then open <http://localhost:8000>. Keep the `media/` directory alongside
`index.php` so the images, audio and video can load.

## Deploy

Publish the contents of this `Workshop` directory to a PHP-enabled web host,
preserving the relative paths to `styles.css` and `media/`. Check that
external college resource links are shared with the intended audience. After
deployment, test the video and audio using the college server.

Live site: <https://fullstack-student.bicnepal.edu.np/~np02cs4a250103/workshops/week1/>

## Main files

- `index.php` — page content and module data rendered from a PHP array.
- `functions.php` — reusable course filtering, formatting and calculation functions.
- `styles.css` — layout, visual styling and responsive breakpoints.
- `media/images/` — hero, coursework and quick-guide images.
- `media/audio/welcome.mp3` — study audio.
- `media/video/Sikai_Intro.mp4` — video guide.
- `media/video/intro-poster.jpg` — video poster image.
