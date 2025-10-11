@extends('frontend.layouts.master')

@php
  $seoConfig = config('seo');
  $title = 'Rabi Gorkhali - Senior Backend & GIS Developer | ' . $seoConfig['site']['name'];
  $description = 'Senior Backend & GIS Developer with 8+ years of experience in Laravel, PHP, PostgreSQL, PostGIS, and PgRouting. Passionate about technology and social service, dedicated to creating solutions that make a positive impact on the world.';
  $keywords = 'Rabi Gorkhali, Senior Backend Developer, GIS Developer, Laravel Expert, PHP Developer, PostGIS Developer, PgRouting, PostgreSQL, Nepal Developer, Bhaktapur Developer, Web Development, Geographic Information System, Spatial Analysis, GPS Tracking, Geospatial Solutions, Software Development, Database Design, API Development, Project Management';
  $canonical = $seoConfig['site']['url'];
  $image = $seoConfig['site']['url'] . $seoConfig['site']['logo'];
@endphp

@section('title', $title)
@section('description', $description)

@push('styles')
<!-- Additional Page-Specific Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfilePage",
  "dateCreated": "2020-01-01T00:00:00+00:00",
  "dateModified": "{{ date('Y-m-d') }}T00:00:00+00:00",
  "mainEntity": {
    "@type": "Person",
    "@id": "{{ $seoConfig['site']['url'] }}#person",
    "name": "Rabi Gorkhali",
    "alternateName": "Rabi Gorkhaly",
    "identifier": "{{ $seoConfig['site']['url'] }}",
    "url": "{{ $seoConfig['site']['url'] }}",
    "image": {
      "@type": "ImageObject",
      "url": "{{ asset('assets/img/rabigorkhaliphoto.png') }}",
      "caption": "Rabi Gorkhali - Senior Backend & GIS Developer",
      "width": "400",
      "height": "400"
    },
    "sameAs": [
      "https://www.linkedin.com/in/rabi-gorkhali-b47598132/",
      "https://github.com/rabigorkhali",
      "https://www.facebook.com/hiRabiGorkhali",
      "https://www.instagram.com/rabi_gorkhali/",
      "https://x.com/RabiGorkhali"
    ],
    "jobTitle": "Senior Backend & GIS Developer",
    "worksFor": [
      {
        "@type": "Organization",
        "name": "SermonView",
        "sameAs": "https://interesttracker.org"
      }
    ],
    "knowsAbout": [
      "Laravel Framework",
      "PHP Programming",
      "PostGIS",
      "PgRouting",
      "PostgreSQL",
      "MySQL",
      "Geographic Information Systems",
      "Web Development",
      "API Development",
      "Database Design",
      "Geospatial Analysis",
      "GPS Tracking Systems"
    ],
    "knowsLanguage": [
      {
        "@type": "Language",
        "name": "English",
        "alternateName": "en"
      },
      {
        "@type": "Language",
        "name": "Nepali",
        "alternateName": "ne"
      },
      {
        "@type": "Language",
        "name": "Newari",
        "alternateName": "new"
      },
      {
        "@type": "Language",
        "name": "Hindi",
        "alternateName": "hi"
      }
    ],
    "birthDate": "1994-09-18",
    "birthPlace": {
      "@type": "Place",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Bhaktapur",
        "addressRegion": "Bagmati",
        "addressCountry": "Nepal"
      }
    },
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Bhaktapur",
      "addressRegion": "Bagmati",
      "addressCountry": "Nepal"
    },
    "email": "rabigorkhaly@gmail.com",
    "telephone": "+977-9843169319",
    "nationality": {
      "@type": "Country",
      "name": "Nepal"
    },
    "alumniOf": [
      {
        "@type": "EducationalOrganization",
        "name": "Himalayan College of Management",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Kathmandu",
          "addressCountry": "Nepal"
        }
      },
      {
        "@type": "EducationalOrganization",
        "name": "The British College",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Kathmandu",
          "addressCountry": "Nepal"
        }
      },
      {
        "@type": "EducationalOrganization",
        "name": "Nepal Banepa Polytechnic Institute",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Kavre",
          "addressCountry": "Nepal"
        }
      }
    ],
    "hasCredential": [
      {
        "@type": "EducationalOccupationalCredential",
        "credentialCategory": "degree",
        "name": "Master of Business Administration",
        "educationalLevel": "Graduate",
        "recognizedBy": {
          "@type": "EducationalOrganization",
          "name": "Infrastructure Kuala Lumpur University"
        }
      },
      {
        "@type": "EducationalOccupationalCredential",
        "credentialCategory": "degree",
        "name": "Bachelor Honors in Computing",
        "educationalLevel": "Undergraduate",
        "recognizedBy": {
          "@type": "EducationalOrganization",
          "name": "Leeds Beckett University"
        }
      },
      {
        "@type": "EducationalOccupationalCredential",
        "credentialCategory": "diploma",
        "name": "Diploma Engineering in IT",
        "educationalLevel": "Diploma",
        "recognizedBy": {
          "@type": "EducationalOrganization",
          "name": "CTEVT"
        }
      }
    ],
    "hasOccupation": {
      "@type": "Occupation",
      "name": "Senior Backend & GIS Developer",
      "description": "Specializes in web development, GIS technologies, and database design with expertise in Laravel, PHP, PostgreSQL, PostGIS, and PgRouting",
      "occupationLocation": [
        {
          "@type": "Country",
          "name": "Nepal"
        },
        {
          "@type": "Country",
          "name": "United States"
        }
      ],
      "skills": [
        "Laravel Development",
        "PHP Programming",
        "PostGIS",
        "PgRouting",
        "PostgreSQL",
        "MySQL",
        "JavaScript",
        "Node.js",
        "GIS Development",
        "API Development",
        "Database Design"
      ],
      "experienceRequirements": {
        "@type": "OccupationalExperienceRequirements",
        "monthsOfExperience": 96
      }
    },
    "award": [
      "President - Rotaract Club of Bhaktapur (2017-2018)"
    ],
    "interactionStatistic": {
      "@type": "InteractionCounter",
      "interactionType": "https://schema.org/WriteAction",
      "userInteractionCount": 10
    }
  }
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ $seoConfig['site']['url'] }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "About",
      "item": "{{ $seoConfig['site']['url'] }}#about"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Skills",
      "item": "{{ $seoConfig['site']['url'] }}#skills"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "name": "Resume",
      "item": "{{ $seoConfig['site']['url'] }}#resume"
    },
    {
      "@type": "ListItem",
      "position": 5,
      "name": "Projects",
      "item": "{{ $seoConfig['site']['url'] }}#projects"
    },
    {
      "@type": "ListItem",
      "position": 6,
      "name": "Contact",
      "item": "{{ $seoConfig['site']['url'] }}#contact"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "@id": "{{ $seoConfig['site']['url'] }}#webpage",
  "url": "{{ $seoConfig['site']['url'] }}",
  "name": "{{ $title }}",
  "description": "{{ $description }}",
  "inLanguage": "en-US",
  "isPartOf": {
    "@type": "WebSite",
    "@id": "{{ $seoConfig['site']['url'] }}#website",
    "url": "{{ $seoConfig['site']['url'] }}",
    "name": "{{ $seoConfig['site']['name'] }}",
    "publisher": {
      "@id": "{{ $seoConfig['site']['url'] }}#person"
    }
  },
  "about": {
    "@id": "{{ $seoConfig['site']['url'] }}#person"
  },
  "primaryImageOfPage": {
    "@type": "ImageObject",
    "url": "{{ asset('/assets/img/rabigorkhali-cover.jpg') }}",
    "width": 1920,
    "height": 1080,
    "caption": "Rabi Gorkhali - Senior Backend & GIS Developer Professional Cover Photo"
  },
  "datePublished": "2020-01-01T00:00:00+00:00",
  "dateModified": "{{ date('Y-m-d') }}T00:00:00+00:00",
  "breadcrumb": {
    "@id": "{{ $seoConfig['site']['url'] }}#breadcrumb"
  },
  "potentialAction": [
    {
      "@type": "ReadAction",
      "target": ["{{ $seoConfig['site']['url'] }}"]
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Professional Projects Portfolio",
  "description": "Comprehensive portfolio of GIS development, Laravel applications, and web development projects",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "item": {
        "@type": "SoftwareSourceCode",
        "name": "National Ambulance GPS System",
        "description": "Humanitarian project by Nepal Government to track live nearest ambulance locations based on patient location via mobile app or call",
        "programmingLanguage": ["PHP", "JavaScript", "SQL"],
        "runtimePlatform": "Web Browser",
        "codeRepository": "Private Repository",
        "author": {
          "@id": "{{ $seoConfig['site']['url'] }}#person"
        },
        "keywords": "Laravel, GPS Tracking, PostGIS, PgRouting, PostgreSQL, Emergency Services, Geospatial Analysis"
      }
    },
    {
      "@type": "ListItem",
      "position": 2,
      "item": {
        "@type": "SoftwareSourceCode",
        "name": "Interest Tracker - Church Management SaaS",
        "url": "https://interesttracker.org",
        "description": "Complete SaaS platform for Adventist churches to manage interests, events and church activities",
        "programmingLanguage": ["PHP", "JavaScript", "SQL"],
        "runtimePlatform": "Web Browser",
        "author": {
          "@id": "{{ $seoConfig['site']['url'] }}#person"
        },
        "keywords": "Laravel, SaaS, Church Management, Event Management, WordPress Integration"
      }
    },
    {
      "@type": "ListItem",
      "position": 3,
      "item": {
        "@type": "SoftwareSourceCode",
        "name": "Donatepur - Crowdfunding Platform",
        "url": "https://donatepur.com",
        "description": "Crowdfunding platform for social causes and community support in Nepal",
        "programmingLanguage": ["PHP", "JavaScript", "SQL"],
        "runtimePlatform": "Web Browser",
        "author": {
          "@id": "{{ $seoConfig['site']['url'] }}#person"
        },
        "keywords": "Laravel, Crowdfunding, Social Impact, Payment Gateway, Redis"
      }
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "@id": "{{ $seoConfig['site']['url'] }}#resume",
  "name": "Rabi Gorkhali",
  "hasOccupation": [
    {
      "@type": "Role",
      "roleName": "Laravel Developer/Web Technology Manager",
      "startDate": "2023",
      "endDate": "{{ date('Y') }}",
      "organizationName": "SermonView",
      "location": {
        "@type": "Place",
        "name": "USA (Remote)"
      },
      "description": "Develop and maintain Laravel-based applications for church management, WordPress plugins, and SaaS platform development"
    },
    {
      "@type": "Role",
      "roleName": "Senior Backend (Laravel/Node) & GIS Developer",
      "startDate": "2018",
      "endDate": "2024",
      "organizationName": "Ekbana Solution",
      "location": {
        "@type": "Place",
        "name": "Patan, Nepal"
      },
      "description": "Developed complex GIS applications using PostGIS and PgRouting, built backend systems for GPS tracking and geospatial analysis"
    },
    {
      "@type": "Role",
      "roleName": "Full Stack Web Developer",
      "startDate": "2016",
      "endDate": "2018",
      "organizationName": "Softwarise IT",
      "location": {
        "@type": "Place",
        "name": "Bhaktapur, Nepal"
      },
      "description": "Developed web applications using PHP, Laravel, JavaScript and database design"
    }
  ]
}
</script>
@endpush

@section('content')
<!-- Hero Section -->
<section id="hero" class="hero section dark-background" itemscope itemtype="https://schema.org/Person">
  <img src="{{ asset('/assets/img/rabigorkhali-cover.jpg') }}" alt="Rabi Gorkhali - Senior Backend & GIS Developer Professional Cover Photo" itemprop="image" data-aos="fade-in" class="">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <h1 itemprop="name">Rabi Gorkhali</h1>
    <p>I'm <span class="typed" itemprop="jobTitle" data-typed-items="Senior Backend Developer, GIS Developer, Laravel Expert, Full Stack Developer">Senior Backend Developer</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
  </div>
</section><!-- /Hero Section -->

<!-- About Section -->
<section id="about" class="about section" itemscope itemtype="https://schema.org/Person">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>About</h2>
    <p itemprop="description">I am an enthusiastic person intended to become a successful professional in the field of IT. I have equally given my life for social services as well as for Information Technology. My main goal is to work hand in hand for a better world via technology, social service or any other means.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 justify-content-center">
      <div class="col-lg-4">
        <img src="{{ asset('assets/img/rabigorkhaliphoto.png') }}" class="img-fluid" alt="Rabi Gorkhali - Senior Backend & GIS Developer Professional Photo" itemprop="image">
      </div>
      <div class="col-lg-8 content">
        <h2 itemprop="jobTitle">Senior Backend &amp; GIS Developer</h2>
        <p class="fst-italic py-3" itemprop="description">
          (8+ Years of Experience) - Passionate about technology and social service, dedicated to creating solutions that make a positive impact on the world.
        </p>
        <div class="row">
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span itemprop="birthDate" content="1994-09-18">18 September 1994</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span itemprop="url">www.rabigorkhali.com.np</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span itemprop="telephone">+977 9843169319</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span itemprop="address" itemscope itemtype="https://schema.org/PostalAddress"><span itemprop="addressLocality">Bhaktapur</span>, <span itemprop="addressCountry">Nepal</span></span></li>
            </ul>
          </div>
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span>31</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span itemprop="hasCredential">D.Eng.IT, Bsc. IT, MBA</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span itemprop="email">rabigorkhaly@gmail.com</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>Available</span></li>
            </ul>
          </div>
        </div>
        <p class="py-3">
          <strong>Hobbies:</strong> Trekking & Hiking, Coding, Futsal, Playing Musical Instruments, Learning new things, Reading Books, Helping Others, etc.
        </p>
      </div>
    </div>
  </div>
</section><!-- /About Section -->



<!-- Skills Section -->
<section id="skills" class="skills section light-background" itemscope itemtype="https://schema.org/Person">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Skills & Expertise</h2>
    <p>Technical skills and expertise gained through 8+ years of professional experience</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row skills-content skills-animation">
      <div class="col-lg-6">
        <div class="progress">
          <span class="skill"><span itemprop="knowsAbout">GIS (PostGIS, PgRouting)</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="GIS proficiency 100%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span itemprop="knowsAbout">PHP (Laravel, CodeIgniter, WordPress, Livewire)</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="PHP proficiency 100%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span itemprop="knowsAbout">Database (PostgreSQL, MySQL, PL/SQL)</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="Database proficiency 100%"></div>
          </div>
        </div><!-- End Skills Item -->
      </div>

      <div class="col-lg-6">
        <div class="progress">
          <span class="skill"><span itemprop="knowsAbout">JavaScript (Node.js, jQuery, Vanilla)</span> <i class="val">80%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="JavaScript proficiency 80%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span itemprop="knowsAbout">Frontend (HTML, CSS, Bootstrap)</span> <i class="val">80%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="Frontend proficiency 80%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span itemprop="knowsAbout">Project Management Tools (Redmine, GitLab, Jira)</span> <i class="val">80%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="Project Management Tools proficiency 80%"></div>
          </div>
        </div><!-- End Skills Item -->
      </div>
    </div>
  </div>
</section><!-- /Skills Section -->

<!-- Resume Section -->
<section id="resume" class="resume section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Resume</h2>
    <p>Professional experience and educational background spanning over 8 years in software development and GIS technologies</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row">
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <h3 class="resume-title">Summary</h3>
        <div class="resume-item pb-0">
          <h4>Rabi Gorkhali</h4>
          <p><em>Senior Backend & GIS Developer with 7+ years of experience in Laravel, PHP, PostgreSQL, PostGIS, and PgRouting. Passionate about technology and social service, dedicated to creating solutions that make a positive impact on the world.</em></p>
          <ul>
            <li>Bhaktapur, Nepal</li>
            <li>+977 9843169319</li>
            <li>rabigorkhaly@gmail.com</li>
          </ul>
        </div><!-- End Resume Item -->

        <h3 class="resume-title">Education</h3>
        <div class="resume-item">
          <h4>Master of Business Administration (Project Management + HR Management)</h4>
          <h5>2023 - 2025</h5>
          <p><em>Himalayan College of Management, Kamalpokhari-Kathmandu, Nepal</em></p>
          <p>Affiliation: Infrastructure Kuala Lumpur University, Malaysia</p>
        </div><!-- End Resume Item -->

        <div class="resume-item">
          <h4>Bachelor Honors in Computing</h4>
          <h5>2015 - 2018</h5>
          <p><em>The British College, Thapathali-Kathmandu, Nepal</em></p>
          <p>Affiliation: Leeds Beckett University, UK</p>
        </div><!-- End Resume Item -->

        <div class="resume-item">
          <h4>Diploma Engineering in IT</h4>
          <h5>2011 - 2014</h5>
          <p><em>Nepal Banepa Polytechnic Institute, Banepa, Kavre, Nepal</em></p>
          <p>Affiliation: CTEVT</p>
        </div><!-- End Resume Item -->
      </div>

      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
        <h3 class="resume-title">Professional Experience</h3>
        <div class="resume-item">
          <h4>Laravel Developer/Web technology Manager</h4>
          <h5>2023 - Present</h5>
          <p><em>SermonView, USA (Remote)</em></p>
          <ul>
            <li>Develop and maintain Laravel-based applications for church management</li>
            <li>Work on WordPress plugins and custom solutions</li>
            <li>Collaborate with international team on SaaS platform development</li>
            <li>Implement features for interest tracking and event management systems</li>
          </ul>
        </div><!-- End Resume Item -->

        <div class="resume-item">
          <h4>Senior Backend (Laravel/Node) & GIS Developer</h4>
          <h5>2018 - 2024</h5>
          <p><em>Ekbana Solution, Patan, Nepal</em></p>
          <ul>
            <li>Developed complex GIS applications using PostGIS and PgRouting</li>
            <li>Built backend systems for GPS tracking and geospatial analysis</li>
            <li>Led development of National Ambulance GPS System for Nepal Government</li>
            <li>Mentored junior developers and guided project implementations</li>
          </ul>
        </div><!-- End Resume Item -->

        <div class="resume-item">
          <h4>Full Stack Web Developer (Intern & Junior)</h4>
          <h5>2016 - 2018</h5>
          <p><em>Softwarise IT, Bhaktapur, Nepal</em></p>
          <ul>
            <li>Developed web applications using PHP, Laravel, and JavaScript</li>
            <li>Worked on database design and implementation</li>
            <li>Gained foundational experience in full-stack development</li>
            <li>Contributed to various client projects and internal tools</li>
          </ul>
        </div><!-- End Resume Item -->
      </div>
    </div>
  </div>
</section><!-- /Resume Section -->

<!-- Projects Section -->
<section id="projects" class="projects section light-background">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Projects & Work History</h2>
    <p>Comprehensive portfolio showcasing expertise in GIS development, Laravel applications, and geospatial solutions across various industries</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">
      <!-- Project 1 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="project-item">
          <div class="project-header">
            <h4>National Ambulance GPS System</h4>
            <span class="project-location">Kathmandu, Nepal</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 8 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, Node.js, PgRouting, PostGIS, PostgreSQL, GPS Configs</p>
            <p><strong>Description:</strong> Humanitarian project by Nepal Government to track live nearest ambulance locations based on patient location via mobile app or call.</p>
            <p><strong>My Role:</strong> Built backend system & API using Laravel, database design and implementation, guided junior developers.</p>
          </div>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
        <div class="project-item">
          <div class="project-header">
            <h4>Chatty EC - Cryptocurrency E-commerce</h4>
            <span class="project-location">Japan</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 4 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, Bootstrap, REST API, GIT, MySQL</p>
            <p><strong>Description:</strong> Japanese online shopping platform using CHATTY cryptocurrency for buying and selling goods.</p>
            <p><strong>My Role:</strong> Built frontend and backend system, integrated CHATTY API for payment features, database design.</p>
          </div>
        </div>
      </div>

      <!-- Project 3 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
        <div class="project-item">
          <div class="project-header">
            <h4>Peep - Social Networking App</h4>
            <span class="project-location">Japan</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 2 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, Bootstrap, REST API, GIT, MySQL</p>
            <p><strong>Description:</strong> Japanese social networking project similar to Instagram with mobile app focus.</p>
            <p><strong>My Role:</strong> Built backend system, API for mobile app, database design.</p>
          </div>
        </div>
      </div>

      <!-- Project 4 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
        <div class="project-item">
          <div class="project-header">
            <h4>CTIS HAITI - Disaster Management</h4>
            <span class="project-location">Japan</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 3 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, Node.js, PgRouting, PostGIS, PostgreSQL</p>
            <p><strong>Description:</strong> System collecting incidents from disaster-affected areas with GIS analysis and charts.</p>
            <p><strong>My Role:</strong> Built backend system, computed geometry data, API for mobile app, integrated charts.</p>
          </div>
        </div>
      </div>

      <!-- Project 5 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
        <div class="project-item">
          <div class="project-header">
            <h4>Infrastructure Map - Nepal</h4>
            <span class="project-location">Nepal</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 3 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, Node.js, PgRouting, PostGIS, PostgreSQL</p>
            <p><strong>Description:</strong> Complete picture of Nepal's major infrastructural projects with spatial representation.</p>
            <p><strong>My Role:</strong> Built backend system, API for GeoJSON visualization, integrated charts.</p>
          </div>
        </div>
      </div>

      <!-- Project 6 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
        <div class="project-item">
          <div class="project-header">
            <h4>PointNemo API - Geospatial Services</h4>
            <span class="project-location">Nepal</span>
            <span class="project-status development">Development Phase</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 3 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, Node.js, PgRouting, PostGIS, PostgreSQL</p>
            <p><strong>Description:</strong> Publicly available paid API endpoints for geospatial analysis and geodata at affordable cost.</p>
            <p><strong>My Role:</strong> Built backend system, computed geometry data, API for GeoJSON visualization.</p>
          </div>
        </div>
      </div>

      <!-- Project 7 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="700">
        <div class="project-item">
          <div class="project-header">
            <h4>Archer Drone GIS - Safe Landing</h4>
            <span class="project-location">USA</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 5 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, Node.js, PgRouting, PostGIS, PostgreSQL</p>
            <p><strong>Description:</strong> Provides safe coordinates for drone landing eliminating restricted areas like rivers, ponds, trees.</p>
            <p><strong>My Role:</strong> Built API to manage geodata, developed backend system, analyzed geodata.</p>
          </div>
        </div>
      </div>

      <!-- Project 8 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="800">
        <div class="project-item">
          <div class="project-header">
            <h4>Donatepur - Crowdfunding Platform</h4>
            <span class="project-location">Nepal</span>
            <span class="project-status development">Development Phase</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 1 member (Solo Project)</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, MySQL, Redis, GeoData</p>
            <p><strong>Description:</strong> Crowdfunding platform for social causes and community support.</p>
            <p><strong>My Role:</strong> Developed entire system solely. <a href="https://donatepur.com" target="_blank">Visit Website</a></p>
          </div>
        </div>
      </div>

      <!-- Project 9 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="900">
        <div class="project-item">
          <div class="project-header">
            <h4>Interest Tracker - Church Management SaaS</h4>
            <span class="project-location">USA</span>
            <span class="project-status completed">Monthly Service</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 10-15 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, MySQL, WordPress</p>
            <p><strong>Description:</strong> Complete SaaS for Adventist churches to manage interests, events and church activities.</p>
            <p><strong>My Role:</strong> Developed entire system except designing, WordPress plugins. <a href="https://interesttracker.org" target="_blank">Visit Website</a></p>
          </div>
        </div>
      </div>

      <!-- Project 10 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="1000">
        <div class="project-item">
          <div class="project-header">
            <h4>Chandragiri Smart City System</h4>
            <span class="project-location">Nepal</span>
            <span class="project-status completed">Completed</span>
          </div>
          <div class="project-details">
            <p><strong>Group Size:</strong> 5 members</p>
            <p><strong>Technologies:</strong> Laravel, JS, HTML, CSS, Bootstrap, GIT, Node.js, PgRouting, PostGIS, PostgreSQL</p>
            <p><strong>Description:</strong> GIS system to manage houses in the city with comprehensive planning data.</p>
            <p><strong>My Role:</strong> Developed backend system, analyzed geodata, built API for frontend.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><!-- /Projects Section -->

<!-- Services Section -->
<section id="services" class="services section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Achievements & Personal Qualities</h2>
    <p>Professional achievements, leadership roles, and personal qualities that define my character and work ethic</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="icon flex-shrink-0"><i class="bi bi-award"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">President - Rotaract Club</a></h4>
          <p class="description">Led Rotaract Club of Bhaktapur (2017-2018), planning activities, recruiting members, and collaborating with organizations for community service</p>
        </div>
      </div><!-- End Service Item -->

      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
        <div class="icon flex-shrink-0"><i class="bi bi-heart"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Social Service Commitment</a></h4>
          <p class="description">Dedicated to social service alongside technology, working for a better world through various means and helping others whenever possible</p>
        </div>
      </div><!-- End Service Item -->

      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="300">
        <div class="icon flex-shrink-0"><i class="bi bi-lightbulb"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Continuous Learning</a></h4>
          <p class="description">Enthusiastic to learn new things, always staying updated with latest technologies and approaches in software development and GIS</p>
        </div>
      </div><!-- End Service Item -->

      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="400">
        <div class="icon flex-shrink-0"><i class="bi bi-shield-check"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Reliability & Honesty</a></h4>
          <p class="description">Honest professional who jumps into action only after proper research and clarity, ensuring quality work and happy clients</p>
        </div>
      </div><!-- End Service Item -->

      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="500">
        <div class="icon flex-shrink-0"><i class="bi bi-clock"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Work-Life Balance</a></h4>
          <p class="description">Good at maintaining work-life balance while being available for emergency work on holidays when needed</p>
        </div>
      </div><!-- End Service Item -->

      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="600">
        <div class="icon flex-shrink-0"><i class="bi bi-people"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Team Collaboration</a></h4>
          <p class="description">Experienced in mentoring junior developers and collaborating with international teams on complex projects</p>
        </div>
      </div><!-- End Service Item -->
    </div>
  </div>
</section><!-- /Services Section -->

<!-- Languages Section -->
<section id="languages" class="languages section light-background">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Language Skills</h2>
    <p>Multilingual capabilities enabling effective communication with diverse international teams and clients</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">
      <!-- English -->
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="language-item text-center">
          <div class="language-icon">
            <i class="bi bi-translate"></i>
          </div>
          <h4>English</h4>
          <div class="language-rating">
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star empty">☆</span>
          </div>
          <p class="language-level">Professional Level</p>
          <p class="language-description">Fluent in technical communication, documentation, and international project collaboration. Comfortable with complex technical discussions and client interactions.</p>
        </div>
      </div>

      <!-- Nepali -->
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="language-item text-center">
          <div class="language-icon">
            <i class="bi bi-flag"></i>
          </div>
          <h4>Nepali</h4>
          <div class="language-rating">
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star empty">☆</span>
          </div>
          <p class="language-level">Native Level</p>
          <p class="language-description">Native language proficiency. Excellent for local project communication, client meetings, and community service activities in Nepal.</p>
        </div>
      </div>

      <!-- Newari -->
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="language-item text-center">
          <div class="language-icon">
            <i class="bi bi-chat-dots"></i>
          </div>
          <h4>Newari</h4>
          <div class="language-rating">
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star empty">☆</span>
            <span class="star empty">☆</span>
          </div>
          <p class="language-level">Conversational Level</p>
          <p class="language-description">Conversational proficiency in the local Newari language, useful for community engagement and local cultural understanding in the Kathmandu Valley region.</p>
        </div>
      </div>

      <!-- Hindi -->
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="language-item text-center">
          <div class="language-icon">
            <i class="bi bi-globe"></i>
          </div>
          <h4>Hindi</h4>
          <div class="language-rating">
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star">★</span>
            <span class="star empty">☆</span>
            <span class="star empty">☆</span>
          </div>
          <p class="language-level">Basic Level</p>
          <p class="language-description">Basic conversational skills in Hindi, helpful for communication with clients and colleagues from India and other Hindi-speaking regions.</p>
        </div>
      </div>
    </div>

    <!-- Additional Info -->
    <div class="row mt-5">
      <div class="col-lg-12 text-center" data-aos="fade-up" data-aos-delay="500">
        <div class="language-advantage">
          <h4>Multilingual Advantage</h4>
          <p>These language skills enable effective communication with diverse international teams, clients, and community members, fostering better collaboration and understanding across cultural boundaries. This multilingual capability has been instrumental in successfully managing projects with teams from Nepal, India, USA, and other countries.</p>
        </div>
      </div>
    </div>
  </div>
</section><!-- /Languages Section -->

<!-- Contact Section -->
<section id="contact" class="contact section" itemscope itemtype="https://schema.org/ContactPage">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact</h2>
    <p itemprop="description">Get in touch for collaboration opportunities, project discussions, or any inquiries about my services</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <div class="col-lg-5" itemprop="mainEntity" itemscope itemtype="https://schema.org/ContactPoint">
        <div class="info-wrap">
          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
              <h3>Address</h3>
              <p><span itemprop="addressLocality">Bhaktapur</span>, <span itemprop="addressCountry">Nepal</span></p>
            </div>
          </div><!-- End Info Item -->

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>Call Us</h3>
              <p itemprop="telephone">+977 9843169319</p>
            </div>
          </div><!-- End Info Item -->

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email Us</h3>
              <p itemprop="email">rabigorkhaly@gmail.com</p>
            </div>
          </div><!-- End Info Item -->

          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.4106808611004!2d85.43085777616514!3d27.67369917620187!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1b0057ddb109%3A0x426dc21489c15ae4!2sRestaurant%20Tusa!5e0!3m2!1sen!2snp!4v1759578809106!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Rabi Gorkhali Location - Bhaktapur, Nepal"></iframe>        </div>
      </div>

      <div class="col-lg-7">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <form action="{{ route('frontend.contact.submit') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
          @csrf
          <div class="row gy-4">
            <div class="col-md-6">
              <label for="name-field" class="pb-2">Your Name</label>
              <input type="text" name="name" id="name-field" class="form-control" required="">
            </div>

            <div class="col-md-6">
              <label for="email-field" class="pb-2">Your Email</label>
              <input type="email" class="form-control" name="email" id="email-field" required="">
            </div>

            <div class="col-md-12">
              <label for="subject-field" class="pb-2">Subject</label>
              <input type="text" class="form-control" name="subject" id="subject-field" required="">
            </div>

            <div class="col-md-12">
              <label for="message-field" class="pb-2">Message</label>
              <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
            </div>

            @if(config('services.recaptcha.site_key'))
            <div class="col-md-12">
              <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            </div>
            @endif

            <div class="col-md-12 text-center">
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Your message has been sent. Thank you!</div>

              <button type="submit">Send Message</button>
            </div>
          </div>
        </form>
      </div><!-- End Contact Form -->
    </div>
  </div>
</section><!-- /Contact Section -->
@endsection