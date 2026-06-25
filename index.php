<?php
    $connection = mysqli_connect('localhost','root','','portfolio_information');

    if(isset($_POST['send'])){

        $fullname = $_POST['fullname'];
        $gmail = $_POST['gmail'];
        $location = $_POST['location'];
        $phone = $_POST['phone'];
        $contact_date = $_POST['contact_date'];
        $message = $_POST['message'];

        $query = "INSERT INTO `contact`(`FullName`, `Gmail`, `Location`, `PhoneNumber`, 
        `ContactDate`, `ContactMessage`) VALUES ('$fullname','$gmail','$location','$phone',
        '$contact_date','$message')";

        $result = mysqli_query($connection,$query);

        if($result){
            echo "<script>alert('Contact has been sent');</script>";
            echo "<script>window.location='index.php';</script>";
        }
        else{
            echo "<script>alert('Sorry Contact wasn't sent properly');</script>";
            echo "<script>window.location='index.php';</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="portfolio-css/portfolio-css.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="Bootstrap css_&_java/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <title>Index</title>
</head>
<body class="portfolio-body bg-white">

    <!-- Navigation Bar 1 -->
    <div class="background-navigation-bar">
        <div class="nav-logo-custom">
            <img src="Portfolio-Logo/portfolio-logo.png">
        </div>
        <div class="nav-item-custom m-5">
            <a class="text-decoration-none text-white" href="#portfolio">Portfolio</a>
        </div>

        <div class="nav-item-custom m-5">
            <a class="text-decoration-none text-white" href="#aboutme">About-Me</a>
        </div>

        <div class="nav-item-custom m-5">
            <a class="text-decoration-none text-white" href="#service">Services</a>
        </div>

        <div class="nav-item-custom m-5">
            <a class="text-decoration-none text-white" href="#contact">Contact</a>
        </div>

    </div>

    <!-- Portfolio -->
    <section id="portfolio" class="portfolio-section">
        <div class="home-page-container-wrapper">
            <div class="home-page-introduction">
                <div class="portfolio-image-wrapper">
                    <img src="Portfolio Image/portfolio-profile.jpg" 
                         class="portfolio-profile-image bg-warning rounded-circle border border-5 border-info">
                </div>

                <p class="portfolio-intro-title">
                    Hello Everyone, My Name <br>
                    is Nyan Min Hlaing
                </p>

                <p class="portfolio-intro-subtitle">
                    "I am working as a, Junior Web-Developer"
                </p>

                <div class="portfolio-social-icons d-flex gap-3 fs-3">
                    <a href="https://www.facebook.com/share/1HNurpLUZU/?mibextid=wwXIfr" 
                    class="icon-facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/nyan_min_hlaing?igsh=ODhxaTY0amd
                    wZGl1&utm_source=qr" class="icon-instagram"><i class="fa-brands 
                    fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </section>
    <!--------------->

    <!-- About-Me -->
    <section id="aboutme" class="about-me-section">
        <div class="about-me-container-wrapper">
            <div class="about-me-container-1">
                <p class="about-me-title">About-Me: (Nyan Min Hlaing)</p>
                <p>
                    "I want to become a Web Developer one day and it <br> was specifically one of my dream
                    to achieve in the future. <br> In most of my programming languages and coding skills, I'm
                    really proficient at front-end development framework like <br> HTML, CSS and Bootstrap and
                    back-end development framework like PHP, MySQL, SQL and Python. Moreover, I'm currently developed
                    enough knowledge on needs of methodology which both are <br>Scrum and Waterfall. Understand
                    on planning the diagram like ERD/Initial Class-Diagrams, Prioritization of needs, DSDM
                    (Dynamic Systems Development Method) <br> and Use-Case to check on roles and the operation
                    they do."
                </p>
            </div>

            <div class="about-me-container-2">
                <img class="shadow-lg bg-img border border-5 border-warning about-me-image" src="Portfolio Image/portfolio-profile-2.jpg">
            </div>
        </div>
    </section>
    <!--------------->

    <!-- Services -->
    <section id="service" class="service-section">
        <br><br>
        <h3 class="text-center">Portfolio - the work of project I've created from the previous work:</h3>
        <br><br>

        <div class="service-container-wrapper-1">
            <div class="shadow-lg service-container-1">
                <img src="Services Image/gym-management.jpg" class="service-image">
                <p class="service-title">Gym Management:</p>
                <p>
                    Since first-year and second-year back in college the project that I've learned
                    to assigned on the assignment I did is design and function the website of the gym
                    for users like clients, staffs and trainers. In my experience on this project, the
                    chosen transaction I became really great at on this transaction is using booking for
                    schedule, registration to fill personal information of a user and login only an existed
                    user account that can be used.
                </p>
            </div>

            <div class="shadow-lg service-container-2">
                <img src="Services Image/salary-payment-operation.jpg" class="service-image">
                <p class="service-title">Salary-Payment Operation:</p>
                <p>
                    In the most final-year of the academic study I've trained and learned on the 
                    project for human resource management, the new important lesson I learned 
                    is a part of the first transaction is the operation on numerical values to
                    solve on the salary fees to have payment for the workers in the project's
                    objective to count local amount of actual cost, legal taxes, percentage
                    and number per days to get to the total amount of cost. This improve the
                    framework on the back-end development of dynamic website.
                </p>
            </div>

            <div class="shadow-lg service-container-3">
                <img src="Services Image/human-resource-management.jpg" class="service-image">
                <p class="service-title">Human-Resource Management:</p>
                <p>
                    Additionally in final-year, I'm capable of creating list of data and information to inform
                    in using with user-permission and access-control roles as accessing the system to the data
                    like roles and functions where I can support for administrators to help work of adding
                    a different kind of user in the list and salary they need to be paid in operation to pay
                    total amount to individual work with a manager that is in need.
                </p>
            </div>
        </div>
    </section>
    <!--------------->

    <!-- Skills and Development -->
    <section id="skills-and-development" class="skills-section" style="height: 1300px;">
        <br><br>
        <h3 class="text-center">Skills and Development:</h3>
        <br><br>

        <div class="skills-and-development-row">
            <div class="shadow-lg skills-card">
                <img src="Skills-and-Development Image/html-and-css.png" class="skills-card-image">
                <h5 class="skills-card-title">Front-end Development (HTML and CSS)</h5>
                <p>
                    In my first-year of learning practical coding from the part of static website in
                    IT college, I managed to learn properly well on HTML and CSS with individual ideas
                    with user experience and user interface to make the website look visible and creative
                    to make the elements more better on navigation-bar, layout, border, rows, columns,
                    footer, file-attachment and background-image.
                </p>
            </div>

            <div class="shadow-lg skills-card">
                <img src="Skills-and-Development Image/php-and-mysql.png" class="skills-card-image php-image">
                <h5 class="skills-card-title">Back-end Development (PHP and MySQL)</h5>
                <p>
                    The back-end development on this dynamic website that was learned for 2 years back
                    in college. I managed to improve properly well on server-side languages and
                    all the outputs to develop during the integration and manage the needs on
                    users and resources in the database like the use of user input, upcoming messages,
                    data in the list, payment operation, CRUD function and scheduling
                    on many system requires I did.
                </p>
            </div>

            <div class="shadow-lg skills-card">
                <img src="Skills-and-Development Image/bootstrap.png" class="skills-card-image php-image">
                <h5 class="skills-card-title">Responsive Web-Design (Bootstrap)</h5>
                <p>
                    Get to understand well more knowledge about Boostrap in pre-written code with
                    HTML and CSS for temporarily 3 weeks, but it's one of the most important cases
                    of responsive design to learn new skills and usability to develop the website
                    on how it functions to extract the size of the web-page. This gets to learn more
                    on using with different devices it gets responsive on a tablet, phone, laptop
                    and desktop.
                </p>
            </div>
        </div>

        <div class="skills-and-development-row">
            <div class="shadow-lg skills-card">
                <img src="Skills-and-Development Image/java.png" class="skills-card-image php-image">
                <h5 class="skills-card-title">Back-end Development (Java)</h5>
                <p>
                    
                </p>
            </div>

            <div class="shadow-lg skills-card">
                <img src="Skills-and-Development Image/python.png" class="skills-card-image php-image">
                <h5 class="skills-card-title">Back-end Development (Python)</h5>
                <p>
                    
                </p>
            </div>

            <div class="shadow-lg skills-card">
                <img src="Skills-and-Development Image/microsoft-sql-server.png" class="skills-card-image php-image">
                <h5 class="skills-card-title">Back-end Development (Microsoft SQL Server)</h5>
                <p>
                    
                </p>
            </div>
        </div>

        <br><br>
    </section>
    <!--------------->

    <!-- Project-Website -->
    <section id="project-website" class="project-website-section">
        <br><br>
        <h3 class="text-center">A collection of project website and skills I'm good at:</h3>
        <br><br>

        <div class="project-website-container-wrapper-1">

            <div class="shadow-lg project-card project-card-1">
                <img src="Project-Work-Record/logo-branding.jpg" class="project-image">
                <h4 class="project-title">Logo-Branding</h4>
                <p class="project-description">
                    Logo-Branding is part of an essential product and one of the greatest skill 
                    I've experienced to design the establishment for the website and it's capable 
                    to have creative thinking ideas on how to organize on making the design look 
                    related on the web-page.
                </p>
            </div>

            <div class="shadow-lg project-card project-card-2">
                <img src="Project-Work-Record/scheduling.jpg" class="project-image">
                <h4 class="project-title">Scheduling</h4>
                <p class="project-description">
                    I have experience in creating scheduling systems such as appointment booking 
                    and time management tools. These systems allow users to reserve, manage, and 
                    track bookings efficiently with a structured workflow.
                </p>
            </div>

            <div class="shadow-lg project-card project-card-3">
                <img src="Project-Work-Record/registration-and-login.jpg" class="project-image">
                <h4 class="project-title">Registration and Login</h4>
                <p class="project-description">
                    This feature allows new users to create an account and securely log in to 
                    access the system. I have experience handling user authentication, session 
                    management, and form validation to ensure safe and smooth user access within 
                    web applications.
                </p>
            </div>

        </div>

        <div class="project-website-container-wrapper-2">

            <div class="shadow-lg project-card project-card-5">
                <img src="Project-Work-Record/user_control-and-grant_permission.jpg" class="project-image">
                <h4 class="project-title">User-Control and Grant Permission</h4>
                <p class="project-description">
                    As I progress from creating a project in Human Resource Management, I used
                    another way of contributing users permission in access-control on what role
                    a user needs to take and what requirements it must have on the website or
                    content management system. This skill suits me on what a user takes role
                    to create, edit, update and delete as an Administrator or Web-Developer.
                </p>
            </div>

            <div class="shadow-lg project-card project-card-6">
                <img src="Project-Work-Record/data-and-list.jpg" class="project-image">
                <h4 class="project-title">Data and List</h4>
                <p class="project-description">
                    I am skilled in handling structured data and list-based systems using databases 
                    and dynamic web pages. This includes displaying records in tables, managing CRUD 
                    operations (Create, Read, Update, Delete), and organizing information efficiently 
                    for users. I can design systems that make data easy to search, filter, and manage 
                    in a clean and user-friendly way.
                </p>
            </div>

            <div class="shadow-lg project-card project-card-7">
                <img src="Project-Work-Record/password_encryption-and-recaptcha.jpg" class="project-image">
                <h4 class="project-title">Password Encryption and ReCaptcha</h4>
                <p class="project-description">
                    With my experience, I learned how to use well on security protection when it
                    was protected with encrypted password for no unauthorzed users action to take
                    the role, with my excellency to prevent ways of not hacking the identification
                    and using reCAPTCHA to use it as another method of security defense to prevent
                    from injecting one of the scripts.
                </p>
            </div>

        </div>
    </section>
    <!--------------->

    <!-- User Requirements and Design Skills -->
    <section id="requirement-and-design-skill" class="requirement-section">
        <br><br>
        <h3 class="text-center">User Requirements and Design Skills:</h3>
        <br><br>

        <div class="news-container-wrapper-1">
            <div class="shadow-lg requirement-card requirement-card-1">
                <img src="Requirement-and-Design Image/uml-modelling.webp" class="requirement-image">
                <h4 class="requirement-title">UML Modelling:</h4>
                <p class="requirement-description">
                    The most useful unified modelling diagram that develops on each transaction on the website
                    to have relationship on one with an entity to have cardinality on the other entity process
                    is specifically the ERD/Initial Class Diagrams. I'm in great management with a relation
                    on primary key to the foreign key. Timeboxing is one of the my best improvement where I
                    feel measurable on which scope of task to complete in time-management without any
                    procrastination to finish the project in full-time. Finally, I've experienced on using
                    the most important role and its control on Use-Case Diagram. This assist of what
                    users choose their system and interact in a representation to do their duties.
                    <a href="https://www.omg.org/uml/">UML-Modelling</a>
                </p>
            </div>

            <div class="shadow-lg requirement-card requirement-card-2">
                <img src="Requirement-and-Design Image/ui-and-ux.png" class="requirement-image">
                <h4 class="requirement-title">UI and UX Design:</h4>
                <p class="requirement-description">
                    I'm a lot suitable of using this skill on left-thinking on logical and right-thinking on
                    creative. Back in 3 years of experience in IT Computer Interaction Design, I get
                    to have enough experience on the use of intuitive and engage elements on the design
                    for the computer user-interface and its functionality. However, this isn't just
                    for creative design but I essentially get enough experience to follow the principles
                    from heuristic evaluation within of understanding more develop knowledge as a theory.
                    <a href="https://www.coursera.org/articles/ui-vs-ux-design">UI-and-UX-Design</a>
                </p>
            </div>
        </div>

        <div class="news-container-wrapper-2">
            <div class="shadow-lg requirement-card requirement-card-3">
                <img src="Requirement-and-Design Image/moscow-prioritization.png" class="requirement-image">
                <h4 class="requirement-title">MoSCoW Prioritization:</h4>
                <p class="requirement-description">
                    This skill on my development skill for the project in agile has qualified a relevant
                    experience where I get to understand the use of requirements on the product, transaction,
                    security features, high-level requirements, non high-level requirements and system
                    analysis on each level. In addition, using a tool technique with SEO strategy and I was
                    capable to use that idea very well to improve the search in essential needs of layouts,
                    texts, descriptions, locations and names.
                    <a href="http://activecollab.com/blog/project-management/moscow-method">MoSCoW-Prioritization</a>
                </p>
            </div>

            <div class="shadow-lg requirement-card requirement-card-4">
                <img src="Requirement-and-Design Image/swot-analysis.png" class="requirement-image">
                <h4 class="requirement-title">SWOT Analysis:</h4>
                <p class="requirement-description">
                    SWOT Analysis (Strength, Weakness, Opportunity and Threat) is one of my 
                    understanding strategy to equip for the project on the website. This management
                    keeps me active and measurable on the position to prevent risks from the company
                    to understand on the marketing strategy, competitors risk, skills of what
                    development users require and collaboration to work together in the company.
                    <a href="https://www.investopedia.com/terms/s/swot.asp">SWOT-Analysis</a>
                </p>
            </div>

            <div class="shadow-lg requirement-card requirement-card-5">
                <img src="Requirement-and-Design Image/SEO-strategy.jfif" class="requirement-image">
                <h4 class="requirement-title">SEO Strategy:</h4>
                <p class="requirement-description">
                    The highest strength I became capable of the website visibility and
                    relevant research that was improved on another method to find customer
                    satisfaction on the web-page and process is the SEO (Search Engine
                    Optimization). I understand and develop acknowledgement how to search
                    on the web-page to get ideas on search-analytics, AI-engine search,
                    google-search optimization and related field like Google search.
                    <a href="https://www.siteimprove.com/blog/seo-content-strategies/">SEO-Strategy</a>
                </p>
            </div>
        </div>
    </section>
    <!--------------->

    <!-- Progress and Development -->
    <section id="progress-and-development" class="py-5 progress-development-section">
        <div class="container">
            <h3 class="text-center">Progress and Development:</h3>

            <div class="row g-4 align-items-start">

                <!-- Left side: Progress bars -->
                <div class="col-lg-8">
                    <div class="card shadow-lg border-5 border-dark rounded-5 p-4 progress-card-bg">

                        <div class="mb-4">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Problem-Solving</span>
                                <span>57%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar bg-danger" style="width: 57%;">57%</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Research</span>
                                <span>78%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar research-bar" style="width: 78%;">78%</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Testing</span>
                                <span>63%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar testing-bar" style="width: 63%;">63%</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Front-end Development Skill</span>
                                <span>82%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar frontend-bar" style="width: 82%;">82%</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Back-end Development Skill</span>
                                <span>61%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar backend-bar" style="width: 61%;">61%</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Methodology</span>
                                <span>55%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar methodology-bar" style="width: 55%;">55%</div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Design Skill</span>
                                <span>89%</span>
                            </div>
                            <div class="progress border border-dark border-2 rounded-pill progress-height">
                                <div class="progress-bar design-bar" style="width: 89%;">89%</div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right side: Bootstrap cards -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-3 border-dark rounded-4 mb-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">What these percentages show?</h5>
                            <p class="card-text">
                                These progress bars show my current development and confidence level in 
                                each skill based on my project work, coding practice, and learning experience.
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-sm border-3 border-dark rounded-4 mb-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">How I keep improving</h5>
                            <p class="card-text">
                                I continue to improve by building portfolio projects, practicing front-end 
                                and back-end development, debugging code, and learning more design techniques.
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-sm border-3 border-dark rounded-4">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">My strongest areas</h5>
                            <p class="card-text">
                                My strongest areas currently are Design Skill, Front-end Development, and 
                                Research, while I continue improving Testing, Methodology, and Back-end Development.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--------------->

    <!-- Contact-Us -->
    <section id="contact" class="contact-section">
        <br><br>
        <h3 class="text-center">Contact-Me:</h3>
        <br><br>

        <div class="contact-container-wrapper">
            <div class="shadow-lg contact-container-1 border border-5 border-black">
                <form action="index.php" method="POST">
                    <p>Contact:</p>

                    <input class="contact-input" type="text" name="fullname" placeholder="Your Full-Name" /required>
                    <br><br>

                    <input class="contact-input" type="text" name="gmail" placeholder="Your Gmail" /required>
                    <br><br>

                    <input class="contact-input" type="text" name="location" placeholder="Your Location" /required>
                    <br><br>

                    <input class="contact-input" type="number" name="phone" placeholder="Your Phone-Number" /required>
                    <br><br>

                    <input class="contact-input" type="date" name="contact_date" /required>
                    <br><br>

                    <textarea name="message" class="contact-textarea">Message</textarea /required>
                    <br>

                    <div class="contact-design">
                        <input class="contact-submit-btn" type="submit" name="send" value="SEND">
                    </div>
                </form>

                <div class="contact-icon">
                    <img src="Contact-Icon Image/" class="rounded-circle border border-3 border-warning">
                    <p>Location:</p>
                    <p>20-B Sittaung Lane Pyinnyawaddy Estate Ygn Township</p>
                </div>

                <div class="contact-icon">
                    <img src="Contact-Icon Image/" class="rounded-circle border border-3 border-warning">
                    <p>Gmail:</p>
                    <p>nyanminhlaing8@gmail.com</p>
                </div>

                <div class="contact-icon">
                    <img src="Contact-Icon Image/" class="rounded-circle border border-3 border-warning">
                    <p>Phone</p>
                    <p>+95 9774496177</p>
                </div>

            </div>
            <br>
        </div>
    </section>
    <!--------------->

    <!-- Footer -->
    <div class="footer-copyright-hospital">
        <p class="footer-text bg-white">
            © 2026 Australian Hospital. All rights reserved.
        </p>
    </div>

    <!-- Bootstrap JS -->
    <script src="Bootstrap css_&_java/js/bootstrap.bundle.min.js"></script>
</body>
</html>