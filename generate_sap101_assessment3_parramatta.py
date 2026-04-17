from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml.ns import qn
from docx.shared import Inches, Pt


DOCX_NAME = "SAP101 - Assessment 3 - Parramatta.docx"


Q1 = (
    "Using ABS QuickStats, Parramatta and Cherbourg display very different social and "
    "economic profiles. Parramatta is a large metropolitan suburb with stronger labour-"
    "market participation, higher incomes and much higher levels of tertiary education, "
    "while Cherbourg shows a pattern of concentrated disadvantage that is likely to shape "
    "daily life more severely (Acknowledge Education, 2026a; Australian Bureau of Statistics "
    "[ABS], 2021). The comparison table highlights at least five key indicators relevant to "
    "living conditions and opportunity.\n\n"
    "Parramatta has a labour-force participation rate of 68.1%, compared with 29.9% in "
    "Cherbourg. Unemployment in Parramatta is 7.1%, whereas Cherbourg records 19.8%, which "
    "suggests far more restricted access to paid work in Cherbourg. Median weekly household "
    "income in Parramatta is $2,092, compared with $793 in Cherbourg, indicating a major gap "
    "in material resources. Education also differs sharply: 54.7% of people aged 15 and over "
    "in Parramatta have a bachelor degree or higher, compared with only 1.7% in Cherbourg. "
    "Family structure varies as well, with one-parent families making up 10.5% of families in "
    "Parramatta but 58.0% in Cherbourg. Housing tenure also shows a contrast: although "
    "Parramatta has a high rental share at 70.2%, Cherbourg is even more concentrated, with "
    "99.0% of occupied private dwellings rented.\n\n"
    "There are also differences that need careful interpretation. Parramatta's median weekly "
    "rent is much higher at $440, compared with $100 in Cherbourg, reflecting the cost of "
    "housing in metropolitan Sydney. However, higher rent in Parramatta sits alongside much "
    "higher household incomes, stronger labour-force attachment, and substantially greater "
    "access to tertiary qualifications. Overall, the ABS figures suggest that Parramatta "
    "offers wider educational and employment opportunities, even though housing pressure is "
    "significant. Cherbourg's figures point to a locality where lower incomes, weaker labour-"
    "market access, and heavy reliance on rental housing are likely to limit everyday choices "
    "and increase vulnerability (ABS, 2021)."
)

Q2 = (
    "Agency refers to the capacity of people to act, make decisions, and respond creatively "
    "to their circumstances, while structure refers to the wider social arrangements that shape "
    "and limit those actions, such as institutions, labour markets, migration law, and class "
    "relations. In sociology, agency and structure are interconnected rather than separate. "
    "People make choices, but they do so in conditions they did not choose for themselves "
    "(Giddens, 1979).\n\n"
    "Li Na's situation shows this interaction clearly. Her structural constraints include, "
    "first, student visa work restrictions that limit her capacity to increase paid hours. "
    "Second, high rent and childcare costs in Parramatta reduce her financial flexibility. "
    "Third, language barriers and uncertainty about available services make it harder for her "
    "to participate in class and seek support (Acknowledge Education, 2026b). Even so, Li Na "
    "shows agency by continuing her Diploma, trying to maximise hospitality shifts within visa "
    "rules, and maintaining limited contact with peers despite severe time pressure.\n\n"
    "Leah and Jayden face a different structural setting. Their constraints include limited "
    "employment opportunities in Cherbourg, transport barriers because the household shares a "
    "single vehicle, and negative experiences with services that reduce trust and engagement "
    "(Acknowledge Education, 2026b). However, they also show agency by relying on family "
    "networks, reorganising household support, and adapting to periods when Jayden relocates "
    "for work.\n\n"
    "Place strongly affects what choice means in each case. Parramatta offers more formal "
    "services, stronger labour-force participation, and far higher tertiary attainment than "
    "Cherbourg, but these opportunities are not equally accessible to Li Na because visa "
    "restrictions, caring labour, and linguistic insecurity narrow what she can realistically "
    "do. In Cherbourg, the limits are even more place-based: fewer local jobs, limited "
    "transport, and lower household resources mean that agency operates inside much tighter "
    "structural boundaries."
)

Q3 = (
    "Class position, place, and social location shape both vulnerability and advantage for Li "
    "Na and for Leah and Jayden. Their difficulties are not simply personal problems; they are "
    "linked to unequal access to income, secure work, housing, education, and institutional "
    "support.\n\n"
    "Li Na is vulnerable because she is an international student, a temporary resident, a sole "
    "parent, and a casual worker. Her income is insecure because hospitality work is "
    "unpredictable and constrained by visa limits. High rent in Parramatta and the cost of "
    "childcare intensify that insecurity. She also carries a large amount of unpaid care work, "
    "which reduces the time available for study, paid work, and social connection. Her social "
    "location matters as well: because English is not her first language and she worries about "
    "losing face, she avoids asking questions and underuses support services (Acknowledge "
    "Education, 2026b). In class terms, she is positioned close to the edge of economic "
    "stability even while living in a relatively advantaged suburb.\n\n"
    "Leah and Jayden's vulnerability is shaped by class disadvantage in a rural First Nations "
    "community. Jayden's employment is irregular and may require leaving Cherbourg, while Leah "
    "is primarily responsible for unpaid domestic labour. Their household also supports "
    "extended kin, showing how care obligations intersect with economic insecurity. ABS data "
    "for Cherbourg show low labour-force participation, high unemployment, and low median "
    "household income, all of which reinforce limited access to future opportunity (ABS, "
    "2021).\n\n"
    "Neither case should be romanticised. Li Na still has educational ambition, and living in "
    "Parramatta gives her proximity to jobs, transport, and institutions. Leah and Jayden have "
    "family ties and community connections that provide practical support and resilience. These "
    "forms of support matter, but they do not cancel structural inequality. Instead, they show "
    "how people try to survive within unequal class and locality conditions."
)

Q4A = (
    "A socialist feminist perspective is useful here because it links patriarchy to both paid "
    "and unpaid labour. From this view, gender inequality is structural because women are often "
    "expected to absorb caring and domestic work while also experiencing insecure or undervalued "
    "employment in the labour market (Walby, 1990).\n\n"
    "Li Na's situation reveals this clearly. She is solely responsible for a four-year-old "
    "child while also trying to study and maintain casual paid work. Her hospitality job is "
    "low-paid and insecure, which reflects the concentration of women in precarious service "
    "work. At the same time, her unpaid childcare labour is essential to her household's "
    "survival, yet it is not recognised as economically valuable. Childcare costs and the need "
    "to coordinate care around rostered shifts mean that the burden of social reproduction falls "
    "primarily on her.\n\n"
    "Leah and Jayden's case also shows gendered inequality, although in a different context. "
    "Leah is not currently in paid employment and is primarily engaged in domestic "
    "responsibilities, while Jayden's social role remains more closely tied to intermittent paid "
    "employment outside Cherbourg. This reflects a gendered division of labour in which men's "
    "connection to paid work is still privileged and women's unpaid care work is taken for "
    "granted. In a locality with limited jobs and transport, these roles can become even more "
    "fixed because households depend on women to hold everyday life together.\n\n"
    "These inequalities are structural rather than individual. They emerge from labour markets "
    "that undervalue care, from institutions that fail to adequately support carers, and from "
    "social expectations that assign women greater domestic responsibility. The issue is not "
    "that Li Na or Leah make poor personal choices. Rather, patriarchy shapes the social "
    "conditions under which those choices are made."
)

Q4B = (
    "Marxism helps explain the relationship between structure, agency, and inequality in the "
    "lives of Li Na and of Leah and Jayden because it focuses on how class relations organise "
    "access to labour, income, and power. From a Marxist perspective, people's choices are "
    "shaped by their position in an economic system that depends on unequal control over work "
    "and resources (Marx, 1976).\n\n"
    "Li Na's case shows how precarious labour operates in contemporary capitalism. She sells "
    "her labour in casual hospitality work, yet her ability to earn is constrained by visa "
    "rules and by the unpaid labour of sole parenting. Marxism helps explain that her problems "
    "are not simply personal stress. They reflect a labour market that relies on insecure, "
    "flexible workers while depending on unpaid reproductive labour to sustain daily life. Her "
    "education may promise upward mobility, but in the present she remains positioned in low-"
    "paid and unstable work.\n\n"
    "Leah and Jayden's experiences also reflect class inequality. Jayden's access to paid work "
    "is irregular and often requires mobility outside Cherbourg, while Leah's unpaid labour "
    "inside the household remains necessary but unrewarded. In a locality where labour-force "
    "participation is low and unemployment is high, exclusion from stable employment becomes a "
    "structural feature of everyday life rather than a temporary setback. Marxism is useful "
    "because it links these experiences to the unequal distribution of jobs, income, and "
    "material security.\n\n"
    "The theory also draws attention to the relationship between paid and unpaid work. As "
    "Fraser (2014) argues, capitalism depends not only on wage labour but also on hidden forms "
    "of reproductive labour that keep households functioning. This is evident in both cases. Li "
    "Na's childcare labour and Leah's domestic labour are socially necessary, yet they receive "
    "less recognition and fewer resources than formal employment.\n\n"
    "A limitation of Marxism is that it can understate the significance of gender, race, "
    "Indigeneity, and migration status. Class is central, but Li Na's visa status and Leah and "
    "Jayden's position as First Nations people cannot be fully explained through class alone. "
    "Marxism is therefore powerful, but incomplete unless it is combined with other "
    "sociological perspectives."
)

Q5 = (
    "Ethnicity is a relational concept because it is produced through social interaction and "
    "comparison, not simply through fixed personal identity. It involves shared language, "
    "culture, history, and meaning, but it also depends on how people are perceived and treated "
    "by others. Ethnic identity must therefore be distinguished from stereotyping: identity is "
    "lived and meaningful, whereas stereotypes reduce people to simplistic assumptions.\n\n"
    "For Li Na, ethnicity is closely connected to belonging and opportunity. As a Chinese "
    "international student, she studies and works in English-dominant settings where language "
    "confidence affects participation. Her reluctance to speak in class or ask questions "
    "reflects not only individual shyness but also the social pressure of being marked as "
    "different. Research on international students in Australia shows that language barriers, "
    "loneliness, and perceived exclusion can weaken wellbeing and diminish a sense of belonging "
    "(Gomes, 2020; Sawir et al., 2008).\n\n"
    "In education and work, ethnicity may shape opportunity indirectly through assumptions about "
    "communication, confidence, or cultural fit. This does not mean that Li Na's ethnic "
    "identity is itself a problem. Rather, institutions may privilege dominant norms and treat "
    "difference as deficiency. Dovchin (2020) argues that linguistic racism can damage the "
    "confidence and belonging of international students in Australia, especially when accent or "
    "English proficiency is judged harshly.\n\n"
    "Li Na's friendship patterns also shape belonging. She has some contact with other Chinese "
    "students, which offers familiarity and emotional support, but the demands of sole "
    "parenting limit the time available to develop wider social ties. As a result, her sense of "
    "belonging in Australia may remain partial. A sociological analysis shows that ethnicity is "
    "not just background identity; it is connected to recognition, social interaction, and the "
    "distribution of opportunity."
)

Q6 = (
    "Race is best understood as a social construct rather than a biological fact. Sociologically, "
    "race refers to meanings that societies attach to perceived physical and cultural difference. "
    "Racism occurs when those meanings are used to justify exclusion, unequal treatment, or "
    "inferior social positioning. In Leah and Jayden's case, concepts of race and racism help "
    "explain why disadvantage in Cherbourg is historically produced rather than accidental.\n\n"
    "One useful concept is structural racism. This refers to the way institutions, policies, and "
    "systems reproduce unequal outcomes even when discrimination is not always direct or openly "
    "stated. Leah and Jayden's barriers to employment, transport, and trusted services are not "
    "just personal misfortunes. They reflect long-standing patterns in how First Nations "
    "communities have been governed and resourced. A second useful concept is the social "
    "determinants of inequality. AIHW (2022) notes that factors such as income, education, "
    "housing, location, and access to services strongly shape Indigenous wellbeing and "
    "opportunity.\n\n"
    "Historical processes are central to this analysis. Cherbourg's history is inseparable from "
    "colonisation, forced removals, reserve policies, and prolonged state control over Aboriginal "
    "people. These legacies continue to structure the present. When Leah and Jayden feel "
    "stigmatised by services, this can be understood as part of ongoing racism rather than a "
    "simple misunderstanding. Kairuz et al. (2021) show that racism harms mental and physical "
    "health and can reduce access to other determinants such as employment, housing, and "
    "education. Paradies (2016) likewise argues that colonisation and racism remain foundational "
    "drivers of Indigenous inequality in Australia.\n\n"
    "These concepts help explain Leah and Jayden's social position by linking everyday "
    "experiences to broader structures of power. Their situation is not evidence of cultural "
    "deficiency or individual failure. It reflects the ongoing effects of colonisation and the "
    "continuing operation of racialised inequality."
)

Q7 = (
    "Local organisations and government policies are important practical responses to the "
    "challenges faced by Li Na and by Leah and Jayden, but their effectiveness depends on "
    "accessibility, trust, and whether support is matched to the realities of each case.\n\n"
    "For Li Na, one relevant organisation near her locality is the Community Migrant Resource "
    "Centre (CMRC) in Parramatta. CMRC provides multilingual support, settlement services, "
    "employment and training programs, youth programs, and family support initiatives (Community "
    "Migrant Resource Centre [CMRC], n.d.). For someone in Li Na's position, these services "
    "could help with referrals, practical information, community connection, and support around "
    "family pressures and employment pathways. However, Li Na's status as a temporary resident "
    "and international student may mean that not every program is open to her, which reveals a "
    "policy gap affecting temporary migrants with caring responsibilities.\n\n"
    "For Leah and Jayden, a strong example is CRAICCHS Family Wellbeing Program in Cherbourg. "
    "CRAICCHS provides community-controlled support around family conflict, finances, "
    "relationships, parenting strategies, access to local services, and social and emotional "
    "wellbeing (CRAICCHS, n.d.). This directly addresses issues in the case study, including "
    "service distrust, household stress, and the need for culturally safe support.\n\n"
    "A key policy relevant to Li Na is the National Code of Practice for Providers of Education "
    "and Training to Overseas Students 2018, especially Standard 6 on overseas student support "
    "services. It requires education providers to offer orientation, welfare support, and access "
    "to academic assistance at no additional cost to overseas students (Department of Education, "
    "2022). A key policy relevant to Leah and Jayden is the National Agreement on Closing the "
    "Gap, which aims to reduce entrenched inequality through shared decision-making, stronger "
    "community-controlled sectors, and better outcomes in employment, housing, and wellbeing "
    "(Coalition of Peaks & Australian Governments, 2020).\n\n"
    "Potential improvements would include broader eligibility for community support services for "
    "temporary migrant parents like Li Na, more affordable childcare, and clearer multilingual "
    "information about rights and services. For Cherbourg, improvements should include stronger "
    "investment in transport, local employment, and community-controlled services so that fewer "
    "people face the same structural barriers as Leah and Jayden."
)


REFERENCES = [
    "Acknowledge Education. (2026a). Assessment 3: Case study analysis [Course handout].",
    "Acknowledge Education. (2026b). Description of case studies A3 T1 2026 [Course handout].",
    "Australian Bureau of Statistics. (2021). 2021 Census QuickStats: Cherbourg (LGA32330). https://www.abs.gov.au/census/find-census-data/quickstats/2021/LGA32330",
    "Australian Bureau of Statistics. (2021). 2021 Census QuickStats: Parramatta (SAL13167). https://www.abs.gov.au/census/find-census-data/quickstats/2021/SAL13167",
    "Coalition of Peaks, & Australian Governments. (2020). National Agreement on Closing the Gap. https://www.closingthegap.gov.au/sites/default/files/files/national-agreement-ctg.pdf",
    "Community Migrant Resource Centre. (n.d.). About. https://cmrc.com.au/about/",
    "CRAICCHS. (n.d.). Family Wellbeing Program (FWB). https://www.craicchs.org/services/family-wellbeing-program/",
    "Department of Education. (2022). Standard 6: Student support services. https://www.education.gov.au/download/11458/standard-6-overseas-student-support-services/29920/document/pdf",
    "Dovchin, S. (2020). The psychological damages of linguistic racism and international students in Australia. International Journal of Bilingual Education and Bilingualism, 23(7), 804-818. https://doi.org/10.1080/13670050.2020.1759504",
    "Fraser, N. (2014). Behind Marx's hidden abode: For an expanded conception of capitalism. New Left Review, 86, 55-72.",
    "Giddens, A. (1979). Central problems in social theory: Action, structure and contradiction in social analysis. Palgrave Macmillan.",
    "Gomes, C. (2020). Outside the classroom: The language of English and its impact on international student mental wellbeing in Australia. Journal of International Students, 10(4), 934-953. https://doi.org/10.32674/jis.v10i4.1277",
    "Kairuz, C. A., Casanelia, L. M., Bennett-Brook, K., Coombes, J., & Yadav, U. N. (2021). Impact of racism and discrimination on physical and mental health among Aboriginal and Torres Strait Islander peoples living in Australia: A systematic scoping review. BMC Public Health, 21, Article 1302. https://doi.org/10.1186/s12889-021-11363-x",
    "Marx, K. (1976). Capital: A critique of political economy (Vol. 1). Penguin. (Original work published 1867)",
    "Paradies, Y. (2016). Colonisation, racism and indigenous health. Journal of Population Research, 33(1), 83-96. https://doi.org/10.1007/s12546-016-9159-y",
    "Sawir, E., Marginson, S., Deumert, A., Nyland, C., & Ramia, G. (2008). Loneliness and international students: An Australian study. Journal of Studies in International Education, 12(2), 148-180. https://doi.org/10.1177/1028315307299699",
    "Walby, S. (1990). Theorizing patriarchy. Basil Blackwell.",
]


def set_document_defaults(document: Document) -> None:
    section = document.sections[0]
    section.top_margin = Inches(1)
    section.bottom_margin = Inches(1)
    section.left_margin = Inches(1)
    section.right_margin = Inches(1)

    normal = document.styles["Normal"]
    normal.font.name = "Times New Roman"
    normal._element.rPr.rFonts.set(qn("w:eastAsia"), "Times New Roman")
    normal.font.size = Pt(12)

    for style_name in ["Title", "Heading 1", "Heading 2", "Heading 3"]:
        style = document.styles[style_name]
        style.font.name = "Times New Roman"
        style._element.rPr.rFonts.set(qn("w:eastAsia"), "Times New Roman")


def add_body_paragraph(document: Document, text: str) -> None:
    for block in text.split("\n\n"):
        p = document.add_paragraph(block)
        p.paragraph_format.line_spacing = 1.5
        p.paragraph_format.space_after = Pt(6)


def add_cover_sheet(document: Document) -> None:
    title = document.add_paragraph()
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = title.add_run("ASSESSMENT COVER SHEET")
    run.bold = True
    run.font.size = Pt(14)

    document.add_paragraph("")

    table = document.add_table(rows=0, cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = "Table Grid"

    rows = [
        ("Family Name:", ""),
        ("Given Name(s):", ""),
        ("Student ID:", ""),
        ("Course:", ""),
        ("Unit Code:", "SAP101"),
        ("Unit Name:", "Foundations of Sociology and Politics for Community Services Workers"),
        ("Tutor:", ""),
        ("Assessment Number - Title:", "Assessment 3 - Case Study Analysis"),
        ("Trimester - Year:", ""),
        ("Word Count (approximately 2,500 words total (+/-10%) not including reference list or cover sheet):", ""),
    ]

    for left, right in rows:
        cells = table.add_row().cells
        cells[0].text = left
        cells[1].text = right

    document.add_paragraph("")
    note = document.add_paragraph(
        "(Save your file using the following format: Unit Code - Assessment Number - Student ID. "
        "For example: SAP101 - Assessment 3 - 1010100. Please see the file 'Assessment 3 - Case "
        "Study Analysis Instructions' for detailed guidance on what should be included in each "
        "section. Before submitting your work, make sure to delete all yellow instructional text)."
    )
    note.paragraph_format.line_spacing = 1.5


def add_locality_table(document: Document) -> None:
    table = document.add_table(rows=1, cols=3)
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    hdr = table.rows[0].cells
    hdr[0].text = "Indicator"
    hdr[1].text = "Parramatta"
    hdr[2].text = "Cherbourg"

    rows = [
        ("Labour-force participation", "68.1%", "29.9%"),
        ("Unemployment rate", "7.1%", "19.8%"),
        ("Median weekly household income", "$2,092", "$793"),
        ("Median weekly rent", "$440", "$100"),
        ("Rented dwellings", "70.2%", "99.0%"),
        ("One-parent families", "10.5%", "58.0%"),
        ("Bachelor degree or higher", "54.7%", "1.7%"),
    ]

    for row in rows:
        cells = table.add_row().cells
        for idx, value in enumerate(row):
            cells[idx].text = value


def build_document() -> Document:
    document = Document()
    set_document_defaults(document)
    add_cover_sheet(document)

    document.add_page_break()

    title = document.add_paragraph()
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = title.add_run("Assessment 3 - Case Study Analysis")
    run.bold = True
    run.font.size = Pt(14)

    document.add_paragraph("")

    h1 = document.add_paragraph()
    h1.style = "Heading 1"
    h1.add_run("1. Your Locality (Li Na's location)")
    p = document.add_paragraph("Name your location here: Parramatta, NSW")
    p.paragraph_format.line_spacing = 1.5

    h2 = document.add_paragraph()
    h2.style = "Heading 1"
    h2.add_run("2. Response Section")

    sections = [
        ("2.1 QUESTION 1: COMPARE AND DESCRIBE THE TWO LOCALITIES (300-350 WORDS)", Q1, True),
        ("2.2 QUESTION 2: UNDERSTANDING AGENCY AND STRUCTURE (250-300 WORDS)", Q2, False),
        ("2.3 QUESTION 3: SOCIAL GROUPS - VULNERABILITY, ADVANTAGE AND CLASS (250-300 WORDS)", Q3, False),
        ("2.4 QUESTION 4A: FEMINISM, PATRIARCHY, AND INEQUALITY (250-300 WORDS)", Q4A, False),
        ("2.5 QUESTION 4B: APPLYING OTHER SOCIAL THEORY (300-350 WORDS)", Q4B, False),
        ("2.6 QUESTION 5: ETHNICITY, IDENTITY, AND BELONGING (250-300 WORDS)", Q5, False),
        ("2.7 QUESTION 6: RACE AND RACISM (250-300 WORDS)", Q6, False),
        ("2.8 QUESTION 7: LOCAL ORGANISATIONS AND AUSTRALIAN POLICY RESPONSES (300-350 WORDS)", Q7, False),
    ]

    for heading, body, add_table in sections:
        p = document.add_paragraph()
        p.style = "Heading 2"
        p.add_run(heading)
        if add_table:
            label = document.add_paragraph("Locality Comparison Table (ABS Data)")
            label.runs[0].bold = True
            label.paragraph_format.space_after = Pt(6)
            add_locality_table(document)
            document.add_paragraph("")
        add_body_paragraph(document, body)

    ref_heading = document.add_paragraph()
    ref_heading.style = "Heading 1"
    ref_heading.add_run("Reference List")

    note = document.add_paragraph("(APA 7th edition - not included in word count)")
    note.paragraph_format.line_spacing = 1.5

    for item in REFERENCES:
        p = document.add_paragraph(item)
        p.paragraph_format.line_spacing = 1.5
        p.paragraph_format.left_indent = Inches(0.3)
        p.paragraph_format.first_line_indent = Inches(-0.3)
        p.paragraph_format.space_after = Pt(3)

    return document


if __name__ == "__main__":
    doc = build_document()
    doc.save(DOCX_NAME)
    print(f"Created {DOCX_NAME}")
