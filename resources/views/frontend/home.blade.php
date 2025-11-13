@extends('frontend.layouts.master')

@php
  $seoConfig = config('seo');
  $title = 'Rabi Gorkhali | Senior Backend & GIS Developer';
  $description = 'Discover Rabi Gorkhali, senior backend and GIS developer delivering Laravel, PostGIS, and spatial intelligence solutions for mission-driven teams.';
  $keywords = 'Rabi Gorkhali, Senior Backend Developer, GIS Developer, Laravel Expert, PHP Developer, PostGIS Developer, PgRouting, PostgreSQL, Nepal Developer, Bhaktapur Developer, Web Development, Geographic Information System, Spatial Analysis, GPS Tracking, Geospatial Solutions, Software Development, Database Design, API Development, Project Management';
  $canonicalBase = rtrim($seoConfig['site']['url'], '/');
  $canonicalPath = trim(request()->getPathInfo(), '/');
  $canonical = $canonicalPath ? $canonicalBase . '/' . $canonicalPath : $canonicalBase;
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

@endpush

@section('content')
<!-- Hero Section -->
<section id="home" class="hero section dark-background">
  <picture data-aos="fade-in" class="">
    <source srcset="{{ asset('assets/img/rabigorkhali-cover.webp') }}" type="image/webp">
    <source srcset="{{ asset('assets/img/rabigorkhali-cover.jpg') }}" type="image/jpeg">
    <img src="{{ asset('assets/img/rabigorkhali-cover.jpg') }}" alt="Rabi Gorkhali - Senior Backend & GIS Developer Professional Cover Photo" class="img-fluid w-100 h-auto" width="1734" height="1302" loading="eager">
  </picture>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <h1>Rabi Gorkhali - Senior Backend &amp; GIS Developer</h1>
    <p>I'm <span class="typed" data-typed-items="Senior Backend Developer, GIS Developer, Laravel Expert, Full Stack Developer">Senior Backend Developer</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
  </div>
</section><!-- /Hero Section -->

<!-- About Section -->
<section id="about" class="about section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>About</h2>
    <p>I am an enthusiastic person intended to become a successful professional in the field of IT. I have equally given my life for social services as well as for Information Technology. My main goal is to work hand in hand for a better world via technology, social service or any other means.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 justify-content-center">
      <div class="col-lg-4">
        <picture>
          <source srcset="{{ asset('assets/img/rabigorkhaliphoto.webp') }}" type="image/webp">
          <source srcset="{{ asset('assets/img/rabigorkhaliphoto.png') }}" type="image/png">
          <img src="{{ asset('assets/img/rabigorkhaliphoto.png') }}" class="img-fluid" alt="Rabi Gorkhali - Senior Backend & GIS Developer Professional Photo" width="800" height="800" loading="lazy">
        </picture>
      </div>
      <div class="col-lg-8 content">
        <h2>Senior Backend &amp; GIS Developer</h2>
        <p class="fst-italic py-3">
          (8+ Years of Experience) - Passionate about technology and social service, dedicated to creating solutions that make a positive impact on the world.
        </p>
        <div class="row">
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i> <strong>Birthday:</strong> <span>18 September 1994</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span>www.rabigorkhali.com.np</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>+977 9843169319</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>Bhaktapur, Nepal</span></li>
            </ul>
          </div>
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span>31</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>D.Eng.IT, Bsc. IT, MBA</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>rabigorkhaly@gmail.com</span></li>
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
<section id="skills" class="skills section light-background">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Skills & Expertise</h2>
    <p>Technical skills and expertise gained through 8+ years of professional experience</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row skills-content skills-animation">
      <div class="col-lg-6">
        <div class="progress">
          <span class="skill"><span>GIS (PostGIS, PgRouting)</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="GIS proficiency 100%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>PHP (Laravel, CodeIgniter, WordPress, Livewire)</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="PHP proficiency 100%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>Database (PostgreSQL, MySQL, PL/SQL)</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" aria-label="Database proficiency 100%"></div>
          </div>
        </div><!-- End Skills Item -->
      </div>

      <div class="col-lg-6">
        <div class="progress">
          <span class="skill"><span>JavaScript (Node.js, jQuery, Vanilla)</span> <i class="val">80%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="JavaScript proficiency 80%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>Frontend (HTML, CSS, Bootstrap)</span> <i class="val">80%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" aria-label="Frontend proficiency 80%"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>Project Management Tools (Redmine, GitLab, Jira)</span> <i class="val">80%</i></span>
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

<!-- Games Section -->
<section id="games" class="games section">
  <div class="container">
    
    <!-- Game Selection Menu -->
    <div id="game-menu" class="game-selection">
      <div class="container section-title" data-aos="fade-up">
        <h2>Mini Games</h2>
        <p>Take a break and enjoy some fun mini games!</p>
      </div>

      <div class="row gy-4 mt-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="game-card" onclick="loadGame('snake')">
            <div class="game-icon">
              <i class="bi bi-triangle" style="font-size: 3rem; color: #0ea5e9;"></i>
            </div>
            <h3>Snake Game</h3>
            <p>Classic snake game. Eat the food and grow longer!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="game-card" onclick="loadGame('memory')">
            <div class="game-icon">
              <i class="bi bi-grid-3x3" style="font-size: 3rem; color: #8b5cf6;"></i>
            </div>
            <h3>Memory Game</h3>
            <p>Match pairs of cards and test your memory!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="game-card" onclick="loadGame('tictactoe')">
            <div class="game-icon">
              <i class="bi bi-x-circle" style="font-size: 3rem; color: #ec4899;"></i>
            </div>
            <h3>Tic Tac Toe</h3>
            <p>Play against the computer in this classic game!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="game-card" onclick="loadGame('2048')">
            <div class="game-icon">
              <i class="bi bi-app" style="font-size: 3rem; color: #f59e0b;"></i>
            </div>
            <h3>2048 Game</h3>
            <p>Combine tiles to reach 2048!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
          <div class="game-card" onclick="loadGame('color')">
            <div class="game-icon">
              <i class="bi bi-palette" style="font-size: 3rem; color: #10b981;"></i>
            </div>
            <h3>Color Match</h3>
            <p>Click on the matching color as fast as you can!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
          <div class="game-card" onclick="loadGame('flappy')">
            <div class="game-icon">
              <i class="bi bi-circle" style="font-size: 3rem; color: #ef4444;"></i>
            </div>
            <h3>Flappy Bird</h3>
            <p>Navigate through pipes and score points!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="700">
          <div class="game-card" onclick="loadGame('typing')">
            <div class="game-icon">
              <i class="bi bi-keyboard" style="font-size: 3rem; color: #6366f1;"></i>
            </div>
            <h3>Typing Speed</h3>
            <p>Type given words quickly and track your WPM score!</p>
            <button class="btn btn-primary">Play Now</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Game Container (Hidden initially) -->
    <div id="game-container" style="display: none;">
      <div class="text-center mb-4">
        <button class="btn btn-secondary" onclick="backToMenu()">
          <i class="bi bi-arrow-left"></i> Back to Games
        </button>
      </div>
      
      <div id="game-area"></div>
    </div>

  </div>
</section><!-- /Games Section -->

<!-- Contact Section -->
<section id="contact" class="contact section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact</h2>
    <p>Get in touch for collaboration opportunities, project discussions, or any inquiries about my services</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <div class="col-lg-5">
        <div class="info-wrap">
          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div>
              <h3>Address</h3>
              <p>Bhaktapur, Nepal</p>
            </div>
          </div><!-- End Info Item -->

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>Call Us</h3>
              <p>+977 9843169319</p>
            </div>
          </div><!-- End Info Item -->

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email Us</h3>
              <p>rabigorkhaly@gmail.com</p>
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

@push('styles')
<style>
  .game-card {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    height: 100%;
  }

  .game-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
  }

  .game-icon {
    margin-bottom: 20px;
  }

  .game-card h3 {
    margin-bottom: 15px;
    color: #333;
  }

  .game-card p {
    color: #666;
    margin-bottom: 20px;
  }

  .game-card .btn {
    width: 100%;
  }

  /* Game Canvas Styles */
  canvas {
    border: 2px solid #333;
    display: block;
    margin: 20px auto;
    background: #f8f9fa;
  }

  .game-info {
    text-align: center;
    font-size: 1.2rem;
    margin: 20px 0;
    font-weight: bold;
  }

  /* Memory Game Cards */
  .memory-grid {
    display: grid;
    grid-template-columns: repeat(4, 100px);
    gap: 10px;
    justify-content: center;
    margin: 20px auto;
  }

  .memory-card {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: transparent;
    transition: all 0.3s;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .memory-card.flipped {
    background: #fff;
    color: #333;
    transform: rotateY(180deg);
  }

  .memory-card.matched {
    background: #10b981;
    color: #fff;
  }

  /* Tic Tac Toe */
  .tictactoe-grid {
    display: grid;
    grid-template-columns: repeat(3, 100px);
    gap: 10px;
    justify-content: center;
    margin: 20px auto;
  }

  .tictactoe-cell {
    width: 100px;
    height: 100px;
    background: #fff;
    border: 2px solid #333;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    transition: all 0.3s;
  }

  .tictactoe-cell:hover {
    background: #f0f0f0;
  }

  .tictactoe-cell.x {
    color: #0ea5e9;
  }

  .tictactoe-cell.o {
    color: #ec4899;
  }

  /* 2048 Game */
  .game-2048-grid {
    display: grid;
    grid-template-columns: repeat(4, 100px);
    gap: 10px;
    justify-content: center;
    margin: 20px auto;
    background: #bbada0;
    padding: 10px;
    border-radius: 10px;
  }

  .tile-2048 {
    width: 100px;
    height: 100px;
    background: #cdc1b4;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    color: #776e65;
  }

  .tile-2048[data-value="2"] { background: #eee4da; }
  .tile-2048[data-value="4"] { background: #ede0c8; }
  .tile-2048[data-value="8"] { background: #f2b179; color: #f9f6f2; }
  .tile-2048[data-value="16"] { background: #f59563; color: #f9f6f2; }
  .tile-2048[data-value="32"] { background: #f67c5f; color: #f9f6f2; }
  .tile-2048[data-value="64"] { background: #f65e3b; color: #f9f6f2; }
  .tile-2048[data-value="128"] { background: #edcf72; color: #f9f6f2; }
  .tile-2048[data-value="256"] { background: #edcc61; color: #f9f6f2; }
  .tile-2048[data-value="512"] { background: #edc850; color: #f9f6f2; }
  .tile-2048[data-value="1024"] { background: #edc53f; color: #f9f6f2; }
  .tile-2048[data-value="2048"] { background: #edc22e; color: #f9f6f2; }

  /* Color Match Game */
  .color-options {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px 0;
  }

  .color-box {
    width: 100px;
    height: 100px;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.2s;
    border: 3px solid transparent;
  }

  .color-box:hover {
    transform: scale(1.1);
  }

  .color-box.correct {
    border-color: #10b981;
  }

  .color-box.wrong {
    border-color: #ef4444;
  }

  /* Typing Speed Game */
  .typing-game {
    max-width: 640px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 18px;
    padding: 32px 28px;
    box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(15, 23, 42, 0.06);
  }

  .typing-scoreboard {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
  }

  .typing-scoreboard .typing-stat {
    flex: 1;
    text-align: center;
  }

  .typing-scoreboard .typing-stat span {
    display: block;
  }

  .typing-scoreboard .label {
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 6px;
  }

  .typing-scoreboard .value {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
  }

  .typing-word-display {
    text-align: center;
    margin-bottom: 24px;
  }

  .typing-word {
    font-size: 2.5rem;
    font-weight: 700;
    color: #0ea5e9;
    letter-spacing: 0.08em;
    margin-bottom: 12px;
  }

  .typing-instruction {
    margin-bottom: 16px;
    color: #475569;
  }

  .typing-upcoming {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    color: #64748b;
    font-size: 0.95rem;
  }

  .typing-upcoming span {
    font-weight: 600;
    color: #0f172a;
  }

  .typing-upcoming p {
    margin: 0;
    font-weight: 600;
    color: #1e293b;
  }

  .typing-input input {
    font-size: 1.4rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    padding: 14px 18px;
    text-align: center;
    border-radius: 12px;
  }

  .typing-input input:disabled {
    background: #e2e8f0;
    cursor: not-allowed;
  }

  .typing-actions button {
    min-width: 160px;
    font-weight: 600;
    letter-spacing: 0.04em;
  }

  .typing-result {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
  }
</style>
@endpush

@push('scripts')
<script>
  let currentGame = null;
  let typingGameInterval = null;

  function cleanupTypingGame() {
    if (typingGameInterval) {
      clearInterval(typingGameInterval);
      typingGameInterval = null;
    }
  }

  function loadGame(gameName) {
    if (currentGame === 'typing') {
      cleanupTypingGame();
    }

    document.getElementById('game-menu').style.display = 'none';
    document.getElementById('game-container').style.display = 'block';
    currentGame = gameName;

    const gameArea = document.getElementById('game-area');
    gameArea.innerHTML = '';

    switch(gameName) {
      case 'snake':
        initSnakeGame(gameArea);
        break;
      case 'memory':
        initMemoryGame(gameArea);
        break;
      case 'tictactoe':
        initTicTacToe(gameArea);
        break;
      case '2048':
        init2048Game(gameArea);
        break;
      case 'color':
        initColorMatch(gameArea);
        break;
      case 'flappy':
        initFlappyBird(gameArea);
        break;
      case 'typing':
        initTypingSpeedGame(gameArea);
        break;
    }
  }

  function backToMenu() {
    if (currentGame === 'typing') {
      cleanupTypingGame();
    }

    document.getElementById('game-menu').style.display = 'block';
    document.getElementById('game-container').style.display = 'none';
    currentGame = null;
  }

  // Snake Game
  function initSnakeGame(container) {
    container.innerHTML = '<div class="game-info">Score: <span id="snake-score">0</span></div><canvas id="snakeCanvas" width="400" height="400"></canvas><div class="text-center mt-3"><p>Use Arrow Keys to move</p></div>';
    
    const canvas = document.getElementById('snakeCanvas');
    const ctx = canvas.getContext('2d');
    const gridSize = 20;
    const tileCount = 20;
    
    let snake = [{x: 10, y: 10}];
    let food = {x: 15, y: 15};
    let dx = 0, dy = 0;
    let score = 0;
    let gameLoop;

    document.addEventListener('keydown', changeDirection);

    function changeDirection(e) {
      const key = e.key;
      if (key === 'ArrowUp' && dy === 0) { dx = 0; dy = -1; }
      if (key === 'ArrowDown' && dy === 0) { dx = 0; dy = 1; }
      if (key === 'ArrowLeft' && dx === 0) { dx = -1; dy = 0; }
      if (key === 'ArrowRight' && dx === 0) { dx = 1; dy = 0; }
    }

    function drawGame() {
      // Clear canvas
      ctx.fillStyle = '#f8f9fa';
      ctx.fillRect(0, 0, canvas.width, canvas.height);

      // Move snake
      if (dx !== 0 || dy !== 0) {
        const head = {x: snake[0].x + dx, y: snake[0].y + dy};
        
        // Check collision with walls
        if (head.x < 0 || head.x >= tileCount || head.y < 0 || head.y >= tileCount) {
          gameOver();
          return;
        }
        
        // Check collision with self
        if (snake.some(segment => segment.x === head.x && segment.y === head.y)) {
          gameOver();
          return;
        }
        
        snake.unshift(head);
        
        // Check if food eaten
        if (head.x === food.x && head.y === food.y) {
          score++;
          document.getElementById('snake-score').textContent = score;
          food = {
            x: Math.floor(Math.random() * tileCount),
            y: Math.floor(Math.random() * tileCount)
          };
        } else {
          snake.pop();
        }
      }

      // Draw snake
      ctx.fillStyle = '#0ea5e9';
      snake.forEach((segment, index) => {
        ctx.fillRect(segment.x * gridSize, segment.y * gridSize, gridSize - 2, gridSize - 2);
      });

      // Draw food
      ctx.fillStyle = '#ef4444';
      ctx.fillRect(food.x * gridSize, food.y * gridSize, gridSize - 2, gridSize - 2);
    }

    function gameOver() {
      clearInterval(gameLoop);
      alert('Game Over! Score: ' + score);
      backToMenu();
    }

    gameLoop = setInterval(drawGame, 150);
  }

  // Memory Game
  function initMemoryGame(container) {
    const symbols = ['🎮', '🎯', '🎲', '🎪', '🎨', '🎭', '🎬', '🎸'];
    const cards = [...symbols, ...symbols].sort(() => Math.random() - 0.5);
    let flippedCards = [];
    let matchedPairs = 0;
    let moves = 0;

    container.innerHTML = `
      <div class="game-info">Moves: <span id="memory-moves">0</span> | Matches: <span id="memory-matches">0</span>/8</div>
      <div class="memory-grid" id="memory-grid"></div>
    `;

    const grid = document.getElementById('memory-grid');
    
    cards.forEach((symbol, index) => {
      const card = document.createElement('div');
      card.className = 'memory-card';
      card.dataset.symbol = symbol;
      card.dataset.index = index;
      card.textContent = symbol;
      card.addEventListener('click', flipCard);
      grid.appendChild(card);
    });

    function flipCard() {
      if (flippedCards.length >= 2 || this.classList.contains('flipped') || this.classList.contains('matched')) return;
      
      this.classList.add('flipped');
      flippedCards.push(this);

      if (flippedCards.length === 2) {
        moves++;
        document.getElementById('memory-moves').textContent = moves;
        
        setTimeout(() => {
          if (flippedCards[0].dataset.symbol === flippedCards[1].dataset.symbol) {
            flippedCards.forEach(card => card.classList.add('matched'));
            matchedPairs++;
            document.getElementById('memory-matches').textContent = matchedPairs;
            
            if (matchedPairs === 8) {
              setTimeout(() => {
                alert('Congratulations! You won in ' + moves + ' moves!');
                backToMenu();
              }, 500);
            }
          } else {
            flippedCards.forEach(card => card.classList.remove('flipped'));
          }
          flippedCards = [];
        }, 1000);
      }
    }
  }

  // Tic Tac Toe
  function initTicTacToe(container) {
    let board = ['', '', '', '', '', '', '', '', ''];
    let currentPlayer = 'X';
    let gameActive = true;

    container.innerHTML = `
      <div class="game-info" id="ttt-status">Your turn (X)</div>
      <div class="tictactoe-grid" id="ttt-grid"></div>
      <div class="text-center mt-3">
        <button class="btn btn-primary" onclick="initTicTacToe(document.getElementById('game-area'))">New Game</button>
      </div>
    `;

    const grid = document.getElementById('ttt-grid');
    
    for (let i = 0; i < 9; i++) {
      const cell = document.createElement('div');
      cell.className = 'tictactoe-cell';
      cell.dataset.index = i;
      cell.addEventListener('click', () => makeMove(i));
      grid.appendChild(cell);
    }

    const winPatterns = [
      [0, 1, 2], [3, 4, 5], [6, 7, 8],
      [0, 3, 6], [1, 4, 7], [2, 5, 8],
      [0, 4, 8], [2, 4, 6]
    ];

    function makeMove(index) {
      if (board[index] !== '' || !gameActive || currentPlayer !== 'X') return;
      
      board[index] = currentPlayer;
      updateBoard();
      
      if (checkWin()) {
        document.getElementById('ttt-status').textContent = 'You win!';
        gameActive = false;
        return;
      }
      
      if (board.every(cell => cell !== '')) {
        document.getElementById('ttt-status').textContent = 'Draw!';
        gameActive = false;
        return;
      }
      
      currentPlayer = 'O';
      document.getElementById('ttt-status').textContent = 'Computer\'s turn (O)';
      
      setTimeout(() => {
        computerMove();
      }, 500);
    }

    function computerMove() {
      const availableMoves = board.map((cell, index) => cell === '' ? index : null).filter(val => val !== null);
      const randomMove = availableMoves[Math.floor(Math.random() * availableMoves.length)];
      
      board[randomMove] = 'O';
      updateBoard();
      
      if (checkWin()) {
        document.getElementById('ttt-status').textContent = 'Computer wins!';
        gameActive = false;
        return;
      }
      
      if (board.every(cell => cell !== '')) {
        document.getElementById('ttt-status').textContent = 'Draw!';
        gameActive = false;
        return;
      }
      
      currentPlayer = 'X';
      document.getElementById('ttt-status').textContent = 'Your turn (X)';
    }

    function updateBoard() {
      const cells = grid.querySelectorAll('.tictactoe-cell');
      cells.forEach((cell, index) => {
        cell.textContent = board[index];
        cell.className = 'tictactoe-cell ' + board[index].toLowerCase();
      });
    }

    function checkWin() {
      return winPatterns.some(pattern => {
        const [a, b, c] = pattern;
        return board[a] !== '' && board[a] === board[b] && board[a] === board[c];
      });
    }
  }

  // 2048 Game
  function init2048Game(container) {
    let grid = Array(4).fill().map(() => Array(4).fill(0));
    let score = 0;

    container.innerHTML = `
      <div class="game-info">Score: <span id="game-2048-score">0</span></div>
      <div class="game-2048-grid" id="game-2048-grid"></div>
      <div class="text-center mt-3">
        <p>Use Arrow Keys to move tiles</p>
        <button class="btn btn-primary" onclick="init2048Game(document.getElementById('game-area'))">New Game</button>
      </div>
    `;

    addNewTile();
    addNewTile();
    updateGrid();

    document.addEventListener('keydown', handleKeyPress);

    function handleKeyPress(e) {
      const key = e.key;
      let moved = false;

      if (key === 'ArrowUp') moved = moveUp();
      else if (key === 'ArrowDown') moved = moveDown();
      else if (key === 'ArrowLeft') moved = moveLeft();
      else if (key === 'ArrowRight') moved = moveRight();

      if (moved) {
        addNewTile();
        updateGrid();
        if (isGameOver()) {
          alert('Game Over! Score: ' + score);
          backToMenu();
        }
      }
    }

    function addNewTile() {
      const emptyCells = [];
      for (let i = 0; i < 4; i++) {
        for (let j = 0; j < 4; j++) {
          if (grid[i][j] === 0) emptyCells.push({i, j});
        }
      }
      if (emptyCells.length > 0) {
        const {i, j} = emptyCells[Math.floor(Math.random() * emptyCells.length)];
        grid[i][j] = Math.random() < 0.9 ? 2 : 4;
      }
    }

    function updateGrid() {
      const gridElement = document.getElementById('game-2048-grid');
      gridElement.innerHTML = '';
      for (let i = 0; i < 4; i++) {
        for (let j = 0; j < 4; j++) {
          const tile = document.createElement('div');
          tile.className = 'tile-2048';
          if (grid[i][j] !== 0) {
            tile.textContent = grid[i][j];
            tile.setAttribute('data-value', grid[i][j]);
          }
          gridElement.appendChild(tile);
        }
      }
      document.getElementById('game-2048-score').textContent = score;
    }

    function moveLeft() {
      let moved = false;
      for (let i = 0; i < 4; i++) {
        let newRow = grid[i].filter(val => val !== 0);
        for (let j = 0; j < newRow.length - 1; j++) {
          if (newRow[j] === newRow[j + 1]) {
            newRow[j] *= 2;
            score += newRow[j];
            newRow.splice(j + 1, 1);
          }
        }
        while (newRow.length < 4) newRow.push(0);
        if (JSON.stringify(grid[i]) !== JSON.stringify(newRow)) moved = true;
        grid[i] = newRow;
      }
      return moved;
    }

    function moveRight() {
      let moved = false;
      for (let i = 0; i < 4; i++) {
        let newRow = grid[i].filter(val => val !== 0);
        for (let j = newRow.length - 1; j > 0; j--) {
          if (newRow[j] === newRow[j - 1]) {
            newRow[j] *= 2;
            score += newRow[j];
            newRow.splice(j - 1, 1);
          }
        }
        while (newRow.length < 4) newRow.unshift(0);
        if (JSON.stringify(grid[i]) !== JSON.stringify(newRow)) moved = true;
        grid[i] = newRow;
      }
      return moved;
    }

    function moveUp() {
      let moved = false;
      for (let j = 0; j < 4; j++) {
        let newCol = [];
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== 0) newCol.push(grid[i][j]);
        }
        for (let i = 0; i < newCol.length - 1; i++) {
          if (newCol[i] === newCol[i + 1]) {
            newCol[i] *= 2;
            score += newCol[i];
            newCol.splice(i + 1, 1);
          }
        }
        while (newCol.length < 4) newCol.push(0);
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== newCol[i]) moved = true;
          grid[i][j] = newCol[i];
        }
      }
      return moved;
    }

    function moveDown() {
      let moved = false;
      for (let j = 0; j < 4; j++) {
        let newCol = [];
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== 0) newCol.push(grid[i][j]);
        }
        for (let i = newCol.length - 1; i > 0; i--) {
          if (newCol[i] === newCol[i - 1]) {
            newCol[i] *= 2;
            score += newCol[i];
            newCol.splice(i - 1, 1);
          }
        }
        while (newCol.length < 4) newCol.unshift(0);
        for (let i = 0; i < 4; i++) {
          if (grid[i][j] !== newCol[i]) moved = true;
          grid[i][j] = newCol[i];
        }
      }
      return moved;
    }

    function isGameOver() {
      for (let i = 0; i < 4; i++) {
        for (let j = 0; j < 4; j++) {
          if (grid[i][j] === 0) return false;
          if (j < 3 && grid[i][j] === grid[i][j + 1]) return false;
          if (i < 3 && grid[i][j] === grid[i + 1][j]) return false;
        }
      }
      return true;
    }
  }

  // Color Match Game
  function initColorMatch(container) {
    const colors = ['#ef4444', '#f59e0b', '#10b981', '#0ea5e9', '#8b5cf6', '#ec4899'];
    let score = 0;
    let timeLeft = 30;
    let currentColor = '';
    let timer;

    container.innerHTML = `
      <div class="game-info">Score: <span id="color-score">0</span> | Time: <span id="color-time">30</span>s</div>
      <div class="text-center my-4">
        <h3>Click the color: <span id="target-color-name" style="font-size: 2rem;"></span></h3>
      </div>
      <div class="color-options" id="color-options"></div>
    `;

    startGame();

    function startGame() {
      score = 0;
      timeLeft = 30;
      nextRound();
      
      timer = setInterval(() => {
        timeLeft--;
        document.getElementById('color-time').textContent = timeLeft;
        if (timeLeft <= 0) {
          endGame();
        }
      }, 1000);
    }

    function nextRound() {
      const shuffled = [...colors].sort(() => Math.random() - 0.5);
      const targetIndex = Math.floor(Math.random() * shuffled.length);
      currentColor = shuffled[targetIndex];
      
      const colorNames = ['Red', 'Orange', 'Green', 'Blue', 'Purple', 'Pink'];
      const targetName = colorNames[colors.indexOf(currentColor)];
      
      document.getElementById('target-color-name').textContent = targetName;
      document.getElementById('target-color-name').style.color = currentColor;
      
      const optionsContainer = document.getElementById('color-options');
      optionsContainer.innerHTML = '';
      
      shuffled.forEach(color => {
        const box = document.createElement('div');
        box.className = 'color-box';
        box.style.backgroundColor = color;
        box.addEventListener('click', () => checkAnswer(color));
        optionsContainer.appendChild(box);
      });
    }

    function checkAnswer(selectedColor) {
      if (selectedColor === currentColor) {
        score++;
        document.getElementById('color-score').textContent = score;
        nextRound();
      }
    }

    function endGame() {
      clearInterval(timer);
      alert('Time\'s up! Your score: ' + score);
      backToMenu();
    }
  }

  // Typing Speed Game
  function initTypingSpeedGame(container) {
    cleanupTypingGame();

    const typingWords = [
      'creative', 'developer', 'keyboard', 'monitor', 'digital', 'network', 'frontend', 'backend', 'database', 'laravel',
      'javascript', 'typescript', 'composer', 'artisan', 'blade', 'controller', 'component', 'interface', 'optimize', 'performance',
      'analytics', 'insight', 'solution', 'progress', 'momentum', 'strategy', 'project', 'workflow', 'sprint', 'deploy',
      'commit', 'version', 'branch', 'merge', 'cloud', 'server', 'storage', 'pixel', 'canvas', 'browser',
      'responsive', 'semantic', 'accessibility', 'security', 'testing', 'debugging', 'refactor', 'scalable', 'resilient', 'reliable',
      'innovation', 'productivity', 'automation', 'reliability', 'quality', 'delivery', 'collaborate', 'sustainable', 'vision', 'focus'
    ];

    let wordQueue = shuffleWords(typingWords);
    let currentIndex = 0;
    let correctWords = 0;
    let totalWords = 0;
    let timeLeft = 60;
    let isRunning = false;
    let startTime = null;

    container.innerHTML = `
      <div class="typing-game">
        <div class="typing-scoreboard">
          <div class="typing-stat">
            <span class="label">Time Left</span>
            <span class="value" id="typing-timer">60s</span>
          </div>
          <div class="typing-stat">
            <span class="label">WPM</span>
            <span class="value" id="typing-wpm">0</span>
          </div>
          <div class="typing-stat">
            <span class="label">Accuracy</span>
            <span class="value" id="typing-accuracy">0%</span>
          </div>
        </div>
        <div class="typing-word-display">
          <p class="typing-instruction">Type the highlighted word and press space or enter.</p>
          <div class="typing-word" id="typing-current-word">Ready?</div>
          <div class="typing-upcoming">
            <span>Upcoming:</span>
            <p id="typing-upcoming-words">—</p>
          </div>
        </div>
        <div class="typing-input">
          <input type="text" id="typing-input" class="form-control" placeholder="Click Start to begin" disabled>
        </div>
        <div class="typing-actions text-center">
          <button id="typing-start" class="btn btn-primary mt-3">Start</button>
        </div>
        <div class="typing-result text-center mt-3" id="typing-result"></div>
      </div>
    `;

    const timerEl = container.querySelector('#typing-timer');
    const wpmEl = container.querySelector('#typing-wpm');
    const accuracyEl = container.querySelector('#typing-accuracy');
    const currentWordEl = container.querySelector('#typing-current-word');
    const upcomingEl = container.querySelector('#typing-upcoming-words');
    const inputEl = container.querySelector('#typing-input');
    const startBtn = container.querySelector('#typing-start');
    const resultEl = container.querySelector('#typing-result');

    startBtn.addEventListener('click', () => {
      if (isRunning) {
        return;
      }

      resetGame();
      startRound();
    });

    inputEl.addEventListener('keydown', (event) => {
      if (!isRunning) return;

      if (event.key === ' ' || event.key === 'Enter') {
        event.preventDefault();
        const typed = inputEl.value.trim().toLowerCase();
        if (!typed) {
          inputEl.value = '';
          return;
        }

        totalWords++;
        if (typed === getCurrentWord()) {
          correctWords++;
        }

        advanceWord();
        inputEl.value = '';
        updateStats();
      }
    });

    function resetGame() {
      wordQueue = shuffleWords(typingWords);
      currentIndex = 0;
      correctWords = 0;
      totalWords = 0;
      timeLeft = 60;
      startTime = Date.now();
      isRunning = true;
      resultEl.textContent = '';
      startBtn.disabled = true;
      startBtn.textContent = 'In Progress';
      inputEl.disabled = false;
      inputEl.placeholder = 'Type the word here';
      inputEl.focus();
      updateStats();
      setCurrentWord();

      typingGameInterval = setInterval(() => {
        timeLeft--;
        if (timeLeft <= 0) {
          timeLeft = 0;
          updateStats();
          endGame();
          return;
        }
        updateStats();
      }, 1000);
    }

    function startRound() {
      updateStats();
    }

    function setCurrentWord() {
      currentWordEl.textContent = getCurrentWord().toUpperCase();
      updateUpcomingWords();
    }

    function advanceWord() {
      currentIndex++;
      if (currentIndex >= wordQueue.length) {
        wordQueue = wordQueue.concat(shuffleWords(typingWords));
      }
      setCurrentWord();
    }

    function getCurrentWord() {
      return wordQueue[currentIndex] || typingWords[0];
    }

    function updateUpcomingWords() {
      const upcomingWords = [];
      for (let i = 1; i <= 5; i++) {
        const index = currentIndex + i;
        if (index < wordQueue.length) {
          upcomingWords.push(wordQueue[index].toUpperCase());
        } else {
          break;
        }
      }
      upcomingEl.textContent = upcomingWords.length ? upcomingWords.join(' • ') : '—';
    }

    function computeElapsedSeconds() {
      if (!startTime) return 0;
      return (Date.now() - startTime) / 1000;
    }

    function updateStats() {
      const elapsedSeconds = computeElapsedSeconds();
      const minutes = elapsedSeconds > 0 ? elapsedSeconds / 60 : 0;
      const wpm = minutes > 0 ? Math.round(correctWords / minutes) : 0;
      const accuracy = totalWords > 0 ? Math.round((correctWords / totalWords) * 100) : 0;

      timerEl.textContent = `${Math.max(0, timeLeft)}s`;
      wpmEl.textContent = wpm;
      accuracyEl.textContent = `${accuracy}%`;
    }

    function endGame() {
      cleanupTypingGame();
      isRunning = false;

      const elapsedSeconds = computeElapsedSeconds();
      const minutes = elapsedSeconds > 0 ? elapsedSeconds / 60 : 0;
      const finalWpm = minutes > 0 ? Math.round(correctWords / minutes) : 0;
      const finalAccuracy = totalWords > 0 ? Math.round((correctWords / totalWords) * 100) : 0;

      wpmEl.textContent = finalWpm;
      accuracyEl.textContent = `${finalAccuracy}%`;
      timerEl.textContent = '0s';

      startBtn.disabled = false;
      startBtn.textContent = 'Play Again';

      inputEl.disabled = true;
      inputEl.placeholder = 'Click Play Again to start';
      inputEl.blur();

      resultEl.textContent = `Time is up! Your WPM: ${finalWpm}, Accuracy: ${finalAccuracy}%`;
    }

    function shuffleWords(list) {
      const clone = [...list];
      for (let i = clone.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [clone[i], clone[j]] = [clone[j], clone[i]];
      }
      return clone;
    }
  }

  // Flappy Bird Game
  function initFlappyBird(container) {
    container.innerHTML = '<div class="game-info">Score: <span id="flappy-score">0</span></div><canvas id="flappyCanvas" width="400" height="600"></canvas><div class="text-center mt-3"><p>Press SPACE or Click to Jump</p></div>';
    
    const canvas = document.getElementById('flappyCanvas');
    const ctx = canvas.getContext('2d');
    
    let bird = {x: 50, y: 250, velocity: 0, radius: 15};
    let pipes = [];
    let score = 0;
    let gameActive = true;
    let frame = 0;

    document.addEventListener('keydown', jump);
    canvas.addEventListener('click', jump);

    function jump(e) {
      if (e.type === 'keydown' && e.code !== 'Space') return;
      if (gameActive) bird.velocity = -6;
    }

    function drawGame() {
      if (!gameActive) return;

      // Clear canvas
      ctx.fillStyle = '#87CEEB';
      ctx.fillRect(0, 0, canvas.width, canvas.height);

      // Update bird
      bird.velocity += 0.4;
      bird.y += bird.velocity;

      // Draw bird
      ctx.fillStyle = '#f59e0b';
      ctx.beginPath();
      ctx.arc(bird.x, bird.y, bird.radius, 0, Math.PI * 2);
      ctx.fill();

      // Add pipes
      if (frame % 90 === 0) {
        const gap = 150;
        const pipeHeight = Math.random() * (canvas.height - gap - 100) + 50;
        pipes.push({
          x: canvas.width,
          top: pipeHeight,
          bottom: pipeHeight + gap
        });
      }

      // Update and draw pipes
      pipes.forEach((pipe, index) => {
        pipe.x -= 2;

        // Draw pipes
        ctx.fillStyle = '#10b981';
        ctx.fillRect(pipe.x, 0, 50, pipe.top);
        ctx.fillRect(pipe.x, pipe.bottom, 50, canvas.height - pipe.bottom);

        // Check collision
        if (bird.x + bird.radius > pipe.x && bird.x - bird.radius < pipe.x + 50) {
          if (bird.y - bird.radius < pipe.top || bird.y + bird.radius > pipe.bottom) {
            gameOver();
          }
        }

        // Score
        if (pipe.x + 50 < bird.x && !pipe.scored) {
          score++;
          pipe.scored = true;
          document.getElementById('flappy-score').textContent = score;
        }

        // Remove off-screen pipes
        if (pipe.x + 50 < 0) {
          pipes.splice(index, 1);
        }
      });

      // Check bounds
      if (bird.y + bird.radius > canvas.height || bird.y - bird.radius < 0) {
        gameOver();
      }

      frame++;
      if (gameActive) requestAnimationFrame(drawGame);
    }

    function gameOver() {
      gameActive = false;
      alert('Game Over! Score: ' + score);
      backToMenu();
    }

    drawGame();
  }
</script>
@endpush