# SetupForge - documented progress and original Figma screenshots

This folder shows the original design and planning work alongside the December 2026 PHP/MySQL project. **Figma screenshots are design evidence, not screenshots of a verified deployment.** They were captured from the author's Figma/FigJam files on 15 December 2026. All UI numbers, usernames and reactions in the Figma mockups are examples rather than live database records.

Sources: [DWP FigJam planning board](https://www.figma.com/board/9mGfGuMemcdRIVLDAIz1Hz/DWP?node-id=0-1) · [DWP UI/UX Figma](https://www.figma.com/design/R9BjG8r1Z1SQvaWBY4BOqi/Untitled?node-id=2024-2) · [Exam-completion branch](../../tree/exam-project-completion-2026).

## 1. Original project planning - FigJam

![Original FigJam V1 diagrams](01_FigJam_V1_Planning.png)

The initial board used Chen ER notation and a relational model draft for users, posts, likes, comments, categories and site settings. Comments on the draft called out cardinality, third normal form, two views, two triggers and indexes as work still to be completed. This is **historical planning**, not an up-to-date Kanban status.

## 2. V2 user/owner planning

![Owner and user planning](02_FigJam_V2_Owner.png)

V2 introduced separate member and site-owner paths. The current backend implements this as a `role` field on users and checks the role on `admin.php`. The same database is used for both roles; there is no duplicate admin-user table.

## 3. UI iterations in the Figma file

### First home layout

![Original home concept](03_Figma_Home_First.png)

Early home layout with a feed/sidebar and an initial working name. It explores the project identity and content-heavy front page.

### Refined home layout

![Refined home concept](04_Figma_Home_Refined.png)

Later version simplifies the navigation and uses SetupForge naming. Several other light/purple/coral experiments, responsive frames and upload states are still available in the linked Figma file; they were **design experiments**, not separate coded applications.

### Refined admin concept

![Refined owner/admin concept](06_Figma_Admin_Refined.png)

The mockup shows an owner overview with users, posts and management navigation. The illustrative figures (e.g. users and likes) are static Figma placeholders. The **implemented** exam branch instead uses four functional tabs: Users (default), Posts, Pages, Settings, to avoid overcrowding the user list with spam-test posts.

## 4. Implementation evidence (GitHub source)

| Feature | Actual PHP/SQL source | Verified evidence |
|---|---|---|
| Login / session / member role | [login controller](../../controllers/login.php), [start.php](../../includes/start.php), [User model](../../models/User.php) | PHP syntax check; account flow still requires hosted browser test |
| Posts, upload and safe file handling | [create-post](../../controllers/create-post.php), [upload.php](../../includes/upload.php), [Post model](../../models/Post.php) | PHP syntax check; file upload must be tested on hosting |
| Home hot, sticky and newest pictures | [home controller](../../controllers/index.php), [home view](../../views/frontend/index.php) | Source review; fresh MySQL schema smoke test |
| Explore filters and sorting | [gallery controller](../../controllers/gallery.php), [gallery view](../../views/frontend/gallery.php) | Source review; hosted browser test not yet recorded |
| Owner admin sections and settings | [admin controller](../../controllers/admin.php), [admin view](../../views/backend/admin.php), [CMS class](../../models/Cms.php) | PHP syntax check; role checks present in source |
| Per-user data cleanup | [User::clearContent](../../models/User.php), [admin controller](../../controllers/admin.php) | MySQL integration test passes for content clearing and full deletion |
| Database design | [setup.sql](../../sql/setup.sql) | MySQL setup CI test; 8 tables, 2 views, 2 triggers, 2 explicit indexes |
| Automated checks | [CI workflow](../../.github/workflows/php-sql-check.yml), [cleanup test](../../tests/test_user_cleanup.php) | GitHub Actions PHP lint, SQL creation, FK/cleanup tests |

## 5. Scope and honest progress

The project kept the same four PHP model classes, existing page-controller approach, and vanilla PHP/MySQL stack as the original code. Its interface is not pixel-identical to the Figma mockups: the Figma drafts explore more elaborate feed layouts, tags and admin statistics, which were outside the intended first-semester code scope.

**Not yet evidenced:** final production deployment of the branch, browser screenshots of the deployed current UI, full responsive/manual acceptance testing, automatic image conversion, separate Media entity and production-level spam monitoring. None of those should be described as implemented in the final report.

To obtain genuine live screenshots after deployment, visit `index.php`, `gallery.php`, `create-post.php`, `profile.php` and `admin.php?tab=users` while signed in as an owner. Before taking a public screenshot of users, use a small test dataset or conceal private email addresses.

## 6. Repository changes are isolated

The screenshots and new PHP work are committed on `exam-project-completion-2026` and shown in [draft pull request #1](https://github.com/Jonas-f-k/DWP_SetupForge_Public/pull/1). They are not necessarily on `main` or the hosting server. Do not execute the destructive `sql/setup.sql` on a live database with valuable data.
