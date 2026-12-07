"""SEO titles/descriptions for pages that had none (2026-12-07). Wording describes each page's actual content
(read from the rendered page); no new claims. Writes docs/import/apply_seo_missing_pages.sql:
  - INSERT rows only where tbl_seo has no row for that url_slug,
  - fill seo_desc only where it is empty (existing values are never overwritten).
Not covered on purpose: news-details (page is placeholder "Lorem ipsum" text), the 2 hidden courses (status 0),
recipes-and-inspiration (now redirects to recipe-and-inspiration).
Usage: python docs/import/gen_seo_missing_pages.py
"""

PAGES = {
    'about-us': ('About Us - APCA India',
                 "Learn about the Academy of Pastry and Culinary Arts (APCA) India: our mission, our brands and the career pathways our pastry and culinary programs open up."),
    'academic-intake-calendar': ('Academic Intake Calendar - APCA India',
                                 "Upcoming intake dates for APCA India's pastry, bakery and culinary programs."),
    'academy-resource': ('Academy Resources - APCA India',
                         "Brochures and resources for APCA India's full-time pastry, bakery and culinary programs."),
    'achivements': ('Achievements - APCA India',
                    'Competition achievements of APCA India students and chefs, including the India Pastry Cup and the Mondial des Arts Sucres.'),
    'achivements-gallery': ('Achievements Gallery - APCA India',
                            'Photos from competitions and award moments of APCA India students and chefs.'),
    'admission': ('Admission Enquiry - APCA India',
                  'Questions about course eligibility, fees, start dates or accommodation? Send an admission enquiry to the APCA India admissions team.'),
    'apca-programs': ('APCA Programs - APCA India',
                      'Explore the pastry, bakery and culinary programs offered at APCA India.'),
    'career-opportunities': ('Career Opportunities - APCA India',
                             'Career opportunities in the pastry, bakery and culinary industry for APCA India students and graduates.'),
    'courses': ('Pastry, Bakery & Culinary Courses - APCA India',
                "Browse APCA India's pastry, bakery and culinary courses, from full-time advanced diplomas to part-time programs."),
    'faculty': ('Chef Faculty - APCA India',
                "Meet the chef educators who teach APCA's pastry and culinary programs."),
    'gallery': ('Gallery - APCA India',
                'Photos of APCA chefs and students in action in the kitchen, at events and at competitions.'),
    'international-paid-internship': ('International Paid Internship - APCA India',
                                      'Through partnerships with GEM, e-Spain and GeSS, eligible APCA Advanced Diploma graduates can take paid international internships of 6 to 11 months.'),
    'privacy-policy': ('Privacy Policy - APCA India',
                       'How APCA collects, uses and protects the personal information you share through this website.'),
    'program-application': ('Program Application - APCA India',
                            'Apply for an APCA India pastry, bakery or culinary program.'),
    'program-flyers': ('Program Flyers - APCA India',
                       "Flyers for APCA India's pastry, bakery and culinary programs."),
    'recipe-and-inspiration': ('Recipes and Inspiration - APCA India',
                               'Pastry and baking recipes and inspiration from the chefs at APCA India.'),
    'terms-and-conditions': ('Terms & Conditions - APCA India',
                             'Terms and conditions for using the APCA website and enrolling in APCA courses.'),
    'visit-the-academy': ('Visit the Academy - Book a Campus Tour - APCA India',
                          'Book a campus tour of APCA India and see the kitchens and facilities in person.'),
    # International program detail pages (real URL key; the old intprogram-page/... rows never matched)
    'international-paid-internship/france': ('6 Months Paid Internship in France - APCA India',
                                             'Details of the 6-month paid internship in France available to eligible APCA Advanced Diploma graduates.'),
    'international-paid-internship/spain': ('Paid Internship in Spain - APCA India',
                                            'Details of the paid international internship in Spain available to eligible APCA Advanced Diploma graduates.'),
    'international-paid-internship/italy': ('Paid Internship in Italy - APCA India',
                                            'Details of the paid international internship in Italy available to eligible APCA Advanced Diploma graduates.'),
    'international-paid-internship/maldives--mauritius': ('Paid Internship in the Maldives & Mauritius - APCA India',
                                                          'Details of the paid international internship in the Maldives and Mauritius available to eligible APCA Advanced Diploma graduates.'),
    'international-paid-internship/australia': ('Paid Internship in Australia - APCA India',
                                                'Details of the paid international internship in Australia available to eligible APCA Advanced Diploma graduates.'),
}

# Pages that have a title but no description: fill seo_desc only if empty.
DESCRIPTIONS_ONLY = {
    'apca-alumni': "Meet graduates of APCA India's pastry and culinary programs.",
    'blog': 'Expert tips, recipes and culinary inspiration from APCA India: articles on baking, pastry, culinary careers and courses.',
    'message-from-founder': 'A message from the director of the Academy of Pastry and Culinary Arts (APCA) India.',
}


def q(v):
    return "'" + v.replace('\\', '\\\\').replace("'", "''") + "'"


for t, d in list(PAGES.values()) + [('', d) for d in DESCRIPTIONS_ONLY.values()]:
    (t + d).encode('cp1252')  # tbl_seo is latin1: fail fast on any character it cannot store

lines = ['SET NAMES utf8mb4;', 'START TRANSACTION;']
for slug, (title, desc) in PAGES.items():
    page = slug.split('/')[0]
    lines.append(f"INSERT INTO tbl_seo (url_slug,page_name,seo_title,seo_desc,seo_keywords,created_at) SELECT {q(slug)},{q(page)},{q(title)},{q(desc)},'',NOW() FROM DUAL "
                 f"WHERE NOT EXISTS (SELECT 1 FROM tbl_seo WHERE url_slug={q(slug)});")
for slug, desc in DESCRIPTIONS_ONLY.items():
    lines.append(f"UPDATE tbl_seo SET seo_desc={q(desc)}, updated_at=NOW() WHERE url_slug={q(slug)} AND (seo_desc IS NULL OR TRIM(seo_desc)='');")
lines.append('COMMIT;')
open('docs/import/apply_seo_missing_pages.sql', 'w', encoding='utf8', newline='\n').write('\n'.join(lines) + '\n')
print(len(PAGES), 'inserts,', len(DESCRIPTIONS_ONLY), 'description fills')
