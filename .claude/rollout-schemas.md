# Schema of the service pages in production-rollout.md

Taken from the **staging** pages on 2026-12-01, with `staging.datamysite.com` replaced by `datamysite.com`. Nothing is rewritten. Site-wide Organization and WebSite blocks are left out.

**Before pasting into admin snippets:** when a snippet has FAQPage, Service or LocalBusiness, the template stops adding that type, so later FAQ or price edits will not reach it. A page that already serves one of these blocks from its rows or an existing snippet must not get a second copy.

---

## 1. Outdoor Advertising (hub)

https://datamysite.com/outdoor-advertising

> **Check:** answer differs from the page: How much does outdoor advertising cost in Dubai?

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does outdoor advertising cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most campaigns cost between AED 15,000 and AED 150,000 a month, depending on the format and the road. On average, a lamp post route costs approx. AED 30,000 a month and a highway unipole approx. AED 100,000, while premium Sheikh Zayed Road sites cost far more. Production and permits are added on top."
            }
        },
        {
            "@type": "Question",
            "name": "Do I need a permit for outdoor advertising in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Every outdoor ad in Dubai needs approval from Dubai Municipality, and sites on or beside roads also involve the RTA. The permit fee depends on the zone and the size of the ad. We prepare and submit them for you as part of every campaign."
            }
        },
        {
            "@type": "Question",
            "name": "Which format should I choose?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "It depends on the job. For fast reach across the city, use unipoles or digital billboards on the main highways. For recall along one route, use lamp posts. For a launch nobody can miss, use a building wrap. For one neighbourhood, use hoardings or flyers."
            }
        },
        {
            "@type": "Question",
            "name": "What are the best locations for outdoor advertising in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Sheikh Zayed Road gives the most reach. Al Khail Road and Sheikh Mohammed Bin Zayed Road are strong for commuters at lower rates, and Ittihad Road catches traffic from Sharjah. For audiences on foot, Downtown, Dubai Marina and Business Bay work best."
            }
        },
        {
            "@type": "Question",
            "name": "Is static or digital outdoor advertising better?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Static gives you the site to yourself for the whole booking, which builds strong recall. Digital shares the screen with other brands in a loop, but lets you change creative, show different messages by time of day and go live faster. Many campaigns use both."
            }
        },
        {
            "@type": "Question",
            "name": "What is the minimum booking period?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most static sites are booked by the month, and premium locations often need a longer commitment. Digital screens are usually more flexible because you book a share of the loop. Your plan will show the minimum period for every site we suggest."
            }
        },
        {
            "@type": "Question",
            "name": "How do I choose between outdoor advertising companies in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ask three questions. Do they work with all media owners or only sell their own sites? Are permits and production included in the price? Will they send dated photos of every installation? An agency that works across all media owners can compare sites for you honestly."
            }
        },
        {
            "@type": "Question",
            "name": "Can you design the artwork?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Our \u003Ca href=\"https://datamysite.com/creative-and-cgi-advertising\"\u003Ecreative team can design from scratch or adapt your existing artwork to each site's size and specs. We also check it against Dubai Municipality content rules before it goes for approval, so there are no delays later."
            }
        },
        {
            "@type": "Question",
            "name": "Do you cover other emirates?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We plan and book outdoor advertising across the UAE, including Abu Dhabi, Sharjah and Ajman. One team can run a single campaign that covers several emirates, with the same planner, the same reporting and one point of contact throughout."
            }
        },
        {
            "@type": "Question",
            "name": "How do you measure results?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Every site is photographed with a date stamp, and you get a report when the campaign ends. For deeper tracking we add QR codes, custom links or offer codes to the artwork, then compare website and store traffic before and during the campaign."
            }
        }
    ]
}
</script>
```

## Local only — Mall Activations, OTT, and DOOH (2026-12-08)

Each page has one `Service` JSON-LD script in its `after_main` / `service-schema` section row. The old local OTT and DOOH production-only schema snippet records were replaced with comments to avoid two Service nodes when this content is later synchronized. FAQPage and BreadcrumbList remain template-generated from the visible FAQ and service hierarchy.

| Page | Schema name | serviceType | areaServed | starting price |
|---|---|---|---|---|
| `/experiential-marketing/mall-activations-dubai` | Mall Activation Services in Dubai | Mall activation | Dubai; United Arab Emirates | AED 15,000 |
| `/digital-advertising/ott-advertising` | OTT Advertising in Dubai & UAE | OTT advertising | Dubai; United Arab Emirates | AED 15,000 |
| `/digital-advertising/dooh-advertising` | DOOH Advertising in Dubai and the UAE | Digital out-of-home advertising | Dubai; United Arab Emirates | AED 800 (from 2026-12-28; FAQPage = the 18 questions of row `faq`) |

### Service (1 of 2)

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Outdoor Advertising",
    "serviceType": "Outdoor Advertising (OOH)",
    "description": "Outdoor advertising in Dubai and the UAE, including billboards, building wraps, hoardings, wallscapes, unipoles, and lamp post banners across Sheikh Zayed Road, Downtown Dubai, Dubai Marina, Business Bay, Abu Dhabi, Sharjah, and Ajman.",
    "provider": {
        "@type": "Organization",
        "name": "DataMySite",
        "url": "https://datamysite.com",
        "telephone": "+971525287259",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office - 205, Al Bayan Building, Dubai Investment Park",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    },
    "areaServed": [
        {
            "@type": "City",
            "name": "Dubai"
        },
        {
            "@type": "City",
            "name": "Abu Dhabi"
        },
        {
            "@type": "City",
            "name": "Sharjah"
        },
        {
            "@type": "City",
            "name": "Ajman"
        }
    ],
    "url": "https://datamysite.com/outdoor-advertising",
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Outdoor Advertising Formats",
        "itemListElement": [
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Billboard Advertising",
                    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Building Wraps",
                    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising/building-wraps"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Hoardings",
                    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising/hoarding"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Wallscapes",
                    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising/wallscapes"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Unipoles",
                    "url": "https://datamysite.com/outdoor-advertising/unipoles"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Service",
                    "name": "Lamp Post Advertising",
                    "url": "https://datamysite.com/outdoor-advertising/lamp-post"
                }
            }
        ]
    }
}
</script>
```

### Service (2 of 2)

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "Outdoor Advertising",
    "provider": {
        "@type": "LocalBusiness",
        "name": "DataMySite",
        "areaServed": "AE",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "AE",
            "addressLocality": "Dubai"
        }
    },
    "areaServed": "AE",
    "description": "Outdoor advertising agency in Dubai since 2021. Billboards, unipoles, hoardings and building wraps on Sheikh Zayed Road and beyond. Quote in 60 minutes."
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising"
        }
    ]
}
</script>
```

---

## 2. Billboard Advertising

https://datamysite.com/outdoor-advertising/billboards-advertising

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does billboard advertising cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "On average, a secondary road unipole costs approx. AED 12,000 a month, a premium Sheikh Zayed Road unipole approx. AED 80,000 and a digital billboard approx. AED 70,000. Production, installation and permits are added on top."
            }
        },
        {
            "@type": "Question",
            "name": "Do I need a permit for a billboard in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Every billboard needs approval from Dubai Municipality, and roadside sites also involve the RTA. Your artwork has to follow content rules, so it is checked before printing. We prepare and submit the approvals for every campaign, so you never deal with either authority yourself."
            }
        },
        {
            "@type": "Question",
            "name": "What is the difference between static and digital billboards?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A static billboard shows only your ad for the whole booking. A digital billboard shares an LED screen with other brands in a loop, but lets you change the message, schedule it by time of day and go live without printing. Many campaigns use both."
            }
        },
        {
            "@type": "Question",
            "name": "Where are the best places for billboards in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Sheikh Zayed Road gives the most reach. Downtown suits luxury and retail, Business Bay suits finance and B2B, Airport Road reaches DXB travellers, and Dubai Marina rooftops reach high income residents. The right choice depends on who you sell to, not on which road is most famous."
            }
        },
        {
            "@type": "Question",
            "name": "What sizes are billboards in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Unipoles are usually 12 x 4 metres or 14 x 5 metres. Construction hoardings start at about 20 metres wide, while digital screens and rooftop billboards vary by site. We send the exact size and file specs for every billboard before design starts, so nothing is printed twice."
            }
        },
        {
            "@type": "Question",
            "name": "What is the minimum booking period?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most static billboards are booked by the month, and premium sites often need a longer commitment. Digital billboards are usually more flexible, because you book a share of the screen time. Your plan will show the minimum period for every site we suggest."
            }
        },
        {
            "@type": "Question",
            "name": "How far in advance should I book?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "For busy roads like Sheikh Zayed Road, book as early as you can, because prime sites are often taken months ahead of peak season. Leave time for artwork and approvals too. If you are short on time, a digital billboard can often still get you live."
            }
        },
        {
            "@type": "Question",
            "name": "How do I choose a billboard advertising company in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ask three things. Do they work with all media owners or only sell their own sites? Are permits and production included in the quote? Will they send dated photos of every billboard? An agency that is not tied to one media owner can compare sites for you honestly."
            }
        },
        {
            "@type": "Question",
            "name": "Can I run billboards in other emirates?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We plan billboard advertising across the UAE, including Abu Dhabi, Sharjah and Ajman. One planner can run a single campaign covering several emirates, with the same reporting and one point of contact the whole way through."
            }
        },
        {
            "@type": "Question",
            "name": "How do I know my billboard is working?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "You get dated photos of every site and a report when the campaign ends. For direct results, add a QR code, a short web link or an offer code to the artwork, then compare website visits, calls and store traffic before and during the campaign."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Billboard Advertising",
    "name": "Billboard Advertising",
    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah",
        "Ajman",
        "United Arab Emirates"
    ],
    "provider": {
        "@type": "Organization",
        "@id": "https://datamysite.com/#organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com/"
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Billboard Advertising"
        }
    ]
}
</script>
```

---

## 3. Building Wraps

https://datamysite.com/outdoor-advertising/billboards-advertising/building-wraps

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does building wrap advertising cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "On average, a facade banner on a secondary road costs approx. AED 50,000 a month, a scaffolding mesh wrap approx. AED 100,000 and a full wrap in a prime spot approx. AED 250,000. Printing, installation, removal and approvals are usually added on top."
            }
        },
        {
            "@type": "Question",
            "name": "Do building wraps need approval in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. You need written consent (an NOC) from the building owner and an advertising permit from Dubai Municipality. Facades facing main roads can also involve the RTA. We prepare and submit all of it for you."
            }
        },
        {
            "@type": "Question",
            "name": "What is the difference between a building wrap and a billboard?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A billboard is a standard panel on its own structure. A wrap is made for one building and can cover several storeys. Billboards are quicker to book, while wraps take longer to arrange but are far harder to miss."
            }
        },
        {
            "@type": "Question",
            "name": "What materials are building wraps made from?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Three main ones. Mesh for scaffolding, because wind passes through it. Perforated film for glass, so people inside can still see out. Solid vinyl for blank walls. All three are printed with inks that hold their colour in strong sun."
            }
        },
        {
            "@type": "Question",
            "name": "Can people inside the building still see out?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, when the wrap covers windows we use perforated film or mesh. From the street the artwork looks solid, but from inside, tenants still see daylight and the view."
            }
        },
        {
            "@type": "Question",
            "name": "How long does it take to put up a building wrap?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "About two to three weeks from brief to live, mostly for the owner agreement and approvals. The installation itself usually takes a few days, depending on the size of the facade."
            }
        },
        {
            "@type": "Question",
            "name": "How long can a building wrap stay up?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most are booked by the month, and one to three months is common. Scaffolding wraps can often stay until the scaffolding comes down, which suits developers selling a project."
            }
        },
        {
            "@type": "Question",
            "name": "Where are the best places for building wraps in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Sheikh Zayed Road for reach, Downtown for luxury and tourists, Business Bay for business audiences, Dubai Marina for residents and visitors, and Airport Road for travellers. The best building is the one your buyers pass, not the tallest one."
            }
        },
        {
            "@type": "Question",
            "name": "Can we wrap our own office or shop building?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Commercial building wraps on your own premises still need the owner's consent if you rent, and a permit from Dubai Municipality. We can handle both and produce the wrap for you."
            }
        },
        {
            "@type": "Question",
            "name": "Will a wrap damage the building?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Wraps are fixed with frames, cables or adhesives chosen for each surface, and removed by the same crew at the end. The facade is left as we found it."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Building Wraps",
    "name": "Building Wraps",
    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising/building-wraps",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah",
        "Ajman",
        "United Arab Emirates"
    ],
    "provider": {
        "@type": "Organization",
        "@id": "https://datamysite.com/#organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com/"
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Billboard Advertising",
            "item": "https://datamysite.com/outdoor-advertising/billboards-advertising"
        },
        {
            "@type": "ListItem",
            "position": 4,
            "name": "Building Wraps"
        }
    ]
}
</script>
```

---

## 4. Hoarding

https://datamysite.com/outdoor-advertising/billboards-advertising/hoarding

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "What is the difference between a hoarding and a billboard?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A billboard is a standard panel on its own pole or frame. A construction hoarding is the fence around a building site, printed along its length at eye level. Large roadside hoardings sit closer to billboards but are often much wider and backlit."
            }
        },
        {
            "@type": "Question",
            "name": "What does a hoarding cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "On average, a construction site hoarding costs approx. AED 30,000 a month, a large format hoarding in Dubai Marina approx. AED 60,000 and a roadside hoarding on a main road approx. AED 100,000. Printing, fitting and permits are added on top."
            }
        },
        {
            "@type": "Question",
            "name": "What sizes are hoardings in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Construction hoardings are usually built from panels of about 3 x 6 metres joined into long runs. Large format site hoardings start at around 20 metres wide, and landmark roadside boards are bigger still. We send exact sizes for every site before design starts."
            }
        },
        {
            "@type": "Question",
            "name": "Do hoardings need a permit in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Hoardings need Dubai Municipality approval, and the RTA is involved where a site meets a road. On construction sites the developer must also agree. Approval usually takes two to three weeks, and we handle it for you."
            }
        },
        {
            "@type": "Question",
            "name": "How long can I book a construction site hoarding?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most are booked by the month, and many brands keep a site for several months. The site stays available as long as the project is under construction, so long bookings are common."
            }
        },
        {
            "@type": "Question",
            "name": "Can we brand the hoarding around our own construction site?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Developers often turn their site fence into a sales tool for the project behind it. We design the layout around gates and corners, then print, install and update it as the project moves along."
            }
        },
        {
            "@type": "Question",
            "name": "What materials are hoardings made from?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Printed vinyl on rigid panels for most construction fences, mesh where wind needs to pass through, and backlit flex for lit roadside boards. All of it uses inks that resist fading in strong sun."
            }
        },
        {
            "@type": "Question",
            "name": "Can I change the artwork during a long booking?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We reprint and swap panels on the same site whenever your message changes, for example from launch to sales to handover. New artwork goes through approval again before it goes up."
            }
        },
        {
            "@type": "Question",
            "name": "Where are the best hoarding sites in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Downtown Dubai for shoppers on foot, Dubai Marina for residents and visitors, Business Bay for office traffic, Al Khail Road and Sheikh Zayed Road for drivers, and Dubai Media City for a young working crowd. The best site depends on who you sell to."
            }
        },
        {
            "@type": "Question",
            "name": "How do I choose between hoarding companies in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Look at what happens after the panels go up. A good company checks the site during the booking, replaces torn or faded panels, and can swap your artwork without starting over. It should also show you construction and roadside options together, so you are not limited to one owner's sites."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Hoarding",
    "name": "Hoarding",
    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising/hoarding",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah",
        "Ajman",
        "United Arab Emirates"
    ],
    "provider": {
        "@type": "Organization",
        "@id": "https://datamysite.com/#organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com/"
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Billboard Advertising",
            "item": "https://datamysite.com/outdoor-advertising/billboards-advertising"
        },
        {
            "@type": "ListItem",
            "position": 4,
            "name": "Hoarding"
        }
    ]
}
</script>
```

---

## 5. Wallscapes

https://datamysite.com/outdoor-advertising/billboards-advertising/wallscapes

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "What is the difference between a wallscape and a billboard?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A billboard stands on its own pole or frame and comes in standard sizes. A wallscape uses the wall of an existing building, so its size and shape follow that wall."
            }
        },
        {
            "@type": "Question",
            "name": "How is a wallscape different from a building wrap?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A wallscape covers one wall, often for months. A building wrap covers a whole facade or the scaffolding around a tower. If you want the full building, our building wrap page explains the options."
            }
        },
        {
            "@type": "Question",
            "name": "Do you offer hand-painted wallscapes?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We offer printed vinyl and hand-painted murals. Vinyl is faster and shows photo detail. A mural takes longer to make but tends to get photographed and shared far more."
            }
        },
        {
            "@type": "Question",
            "name": "How much does wallscape advertising cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "On average, a vinyl wallscape on a mid rise wall costs approx. AED 40,000 a month and a lit wallscape on a main road approx. AED 80,000. Hand-painted murals are quoted per project. Production and approvals are added on top."
            }
        },
        {
            "@type": "Question",
            "name": "How long does it take to put up a wallscape?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "About three to four weeks from brief to live, because each one is made to measure. A large hand-painted mural can take longer, depending on its size and detail."
            }
        },
        {
            "@type": "Question",
            "name": "Do wallscapes need approval in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. You need the building owner's consent and approval from Dubai Municipality for the artwork and the installation. We prepare and submit both."
            }
        },
        {
            "@type": "Question",
            "name": "Can a wallscape be lit at night?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, where the wall and the permit allow it. We mount external lights so the artwork stays readable after dark."
            }
        },
        {
            "@type": "Question",
            "name": "How long can a wallscape stay up?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most are booked for several months. Hand-painted murals can stay for a year or more if the building owner agrees, and we maintain them for the whole period."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Wallscapes",
    "name": "Wallscapes",
    "url": "https://datamysite.com/outdoor-advertising/billboards-advertising/wallscapes",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah",
        "Ajman",
        "United Arab Emirates"
    ],
    "provider": {
        "@type": "Organization",
        "@id": "https://datamysite.com/#organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com/"
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Billboard Advertising",
            "item": "https://datamysite.com/outdoor-advertising/billboards-advertising"
        },
        {
            "@type": "ListItem",
            "position": 4,
            "name": "Wallscapes"
        }
    ]
}
</script>
```

---

## 6. Bridge Banners

https://datamysite.com/outdoor-advertising/bridge-banners

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does it cost to advertise on a bridge banner in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "One side on Sheikh Zayed Road is approx. avg. AED 80,000 a month. On Al Khail, Al Ittihad and Emirates Road it is approx. avg. AED 40,000. Printing and installation add approx. avg. AED 2,500 per banner."
            }
        },
        {
            "@type": "Question",
            "name": "Which bridges in Dubai get the most traffic?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "The Sheikh Zayed Road bridges at Trade Centre and Financial Centre, with around 400,000 vehicles a day. The Al Khail Road bridges near Business Bay come next."
            }
        },
        {
            "@type": "Question",
            "name": "How long does it take to get a bridge banner live?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "About three weeks from final artwork. That covers the permit, printing and an overnight install. For Sheikh Zayed Road in winter, book six weeks ahead."
            }
        },
        {
            "@type": "Question",
            "name": "What is the minimum booking period?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "One month is standard for bridges. For a one or two week push, a digital unipole is usually the better choice."
            }
        },
        {
            "@type": "Question",
            "name": "Can I book both sides of the same bridge?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Booking both faces reaches traffic going in both directions. On Sheikh Zayed Road it is approx. avg. AED 160,000 a month."
            }
        },
        {
            "@type": "Question",
            "name": "Are illuminated bridge banners available?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, on selected bridges. A lit banner keeps your message visible on the evening drive home, which in winter happens after dark."
            }
        },
        {
            "@type": "Question",
            "name": "Do you offer bridge banners outside Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We book bridge banners in Abu Dhabi and Sharjah too, quoted per site."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Bridge banner advertising",
    "name": "Bridge Banner Advertising in Dubai",
    "url": "https://datamysite.com/outdoor-advertising/bridge-banners",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah"
    ],
    "provider": {
        "@type": "LocalBusiness",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com",
        "image": "https://datamysite.com/public/assets/img/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Bridge Banners"
        }
    ]
}
</script>
```

---

## 7. Flyer Distribution

https://datamysite.com/outdoor-advertising/flyers-distribution

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does flyer distribution cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Door to door is approx. avg. AED 0.24 a flyer. A starter package of 10,000 flyers with printing, permit and delivery is approx. avg. AED 2,400."
            }
        },
        {
            "@type": "Question",
            "name": "How do I know my flyers were not dumped?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Every team is GPS tracked. Your report shows a heat map of the areas covered, the drop times and photos."
            }
        },
        {
            "@type": "Question",
            "name": "Can you deliver inside gated communities?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We get approval from the developer or building management before the drop, so allow a few extra days."
            }
        },
        {
            "@type": "Question",
            "name": "Do you do door to door leaflet distribution in Dubai Marina?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Dubai Marina, JBR and JLT are among our most requested apartment areas, both for door to door drops and hand to hand at busy spots."
            }
        },
        {
            "@type": "Question",
            "name": "Do I need a permit to distribute flyers in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, and we apply for it as part of your campaign. Your artwork also needs the Consumer Protection logo, which we check before printing."
            }
        },
        {
            "@type": "Question",
            "name": "How many flyers should I distribute?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Start with at least 5,000 per area. With a typical response of 0.5% to 2%, that gives you enough enquiries to judge whether the area works."
            }
        },
        {
            "@type": "Question",
            "name": "Can you design and print the flyers too?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We can design, print and distribute, or work from your own artwork."
            }
        },
        {
            "@type": "Question",
            "name": "Do you distribute flyers in Sharjah and Abu Dhabi?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We cover residential and business areas in both, with permits handled for each emirate."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Flyer and leaflet distribution",
    "name": "Flyer Distribution in Dubai",
    "url": "https://datamysite.com/outdoor-advertising/flyers-distribution",
    "areaServed": [
        {
            "@type": "City",
            "name": "Dubai"
        },
        {
            "@type": "City",
            "name": "Sharjah"
        },
        {
            "@type": "City",
            "name": "Abu Dhabi"
        }
    ],
    "provider": {
        "@type": "Organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com",
        "image": "https://datamysite.com/public/assets/img/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Flyers Distribution"
        }
    ]
}
</script>
```

---

## 8. Human Billboards

https://datamysite.com/outdoor-advertising/human-billboards

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does a human billboard cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A promoter with a walking or standing board is approx. avg. AED 300 per day. Backpack LED units, sign spinners and mascots are quoted per campaign."
            }
        },
        {
            "@type": "Question",
            "name": "Do human billboards need a permit in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Street promotion needs a permit, and malls and venues need the operator's approval. We arrange both as part of the booking."
            }
        },
        {
            "@type": "Question",
            "name": "How many promoters do I need?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Four usually cover one mall entrance or metro exit. An event with several gates needs eight to twelve."
            }
        },
        {
            "@type": "Question",
            "name": "Do backpack LED billboards work at night?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. The panels are backlit, so they stay bright in evening crowds and outdoor events after sunset."
            }
        },
        {
            "@type": "Question",
            "name": "How do I measure the results?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Give each promoter or spot its own code, and check the GPS route logs we send after each shift. Together they show where your enquiries came from."
            }
        },
        {
            "@type": "Question",
            "name": "Do you run human billboards outside Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We run teams anywhere in the UAE, including Abu Dhabi, Sharjah and the northern emirates."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Human billboard advertising",
    "name": "Human Billboard Advertising in Dubai",
    "url": "https://datamysite.com/outdoor-advertising/human-billboards",
    "areaServed": {
        "@type": "Country",
        "name": "United Arab Emirates"
    },
    "provider": {
        "@type": "Organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com",
        "image": "https://datamysite.com/public/assets/img/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Human Billboards"
        }
    ]
}
</script>
```

---

## 9. Lamp Post

https://datamysite.com/outdoor-advertising/lamp-post

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does lamp post advertising cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "On community roads the rate is approx. avg. AED 2,000 per pole a month. In prime districts it's approx. AED 4,800, and on Sheikh Zayed Road it's AED 10,000. Add approx. avg. AED 120 per banner for print and installation. Digital LED units run at approx. avg. AED 4,000 a month."
            }
        },
        {
            "@type": "Question",
            "name": "How many lamp posts do I need?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "It depends on how fast traffic moves. Near signals and on roads at 60 km/h or below, a small group of poles can be enough, even fewer than ten. On faster roads, plan for 15 to 20 along one road."
            }
        },
        {
            "@type": "Question",
            "name": "Can I choose the exact streets?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We send you a map of the available poles, and you approve every one before we book."
            }
        },
        {
            "@type": "Question",
            "name": "What size are lamp post banners in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most are 70 x 140 cm or 80 x 160 cm. Sizes vary by location, so we confirm yours before printing."
            }
        },
        {
            "@type": "Question",
            "name": "Do I need a permit, and how long does it take?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, every lamp post campaign needs a municipal permit. We handle it for you. From booking to installation usually takes two to three weeks."
            }
        },
        {
            "@type": "Question",
            "name": "Is lamp post advertising cheaper than billboards?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Per site, yes. A full route of lamp posts often costs less than one prime billboard and gives more repetition on the streets near your business."
            }
        },
        {
            "@type": "Question",
            "name": "Do you offer lamppost advertising in Abu Dhabi and Sharjah?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We book lamp posts in every emirate and plan multi-emirate campaigns under one quote."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Lamp post advertising",
    "name": "Lamppost Advertising in Dubai",
    "url": "https://datamysite.com/outdoor-advertising/lamp-post",
    "areaServed": {
        "@type": "Country",
        "name": "United Arab Emirates"
    },
    "provider": {
        "@type": "Organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com",
        "image": "https://datamysite.com/public/assets/img/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Lamp Post"
        }
    ]
}
</script>
```

---

## 10. Unipoles

https://datamysite.com/outdoor-advertising/unipoles

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does unipole advertising cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Static unipoles on secondary highways cost approx. avg. AED 12,000 a month, and prime Sheikh Zayed Road sites cost approx. avg. AED 80,000. A digital unipole runs at approx. avg. AED 70,000 a month. A static face needs approx. avg. AED 25,000 for print and installation."
            }
        },
        {
            "@type": "Question",
            "name": "How do digital unipole slots work?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Several brands share one screen in a loop. You get a fixed number of seconds in each loop, and the loop repeats all day. We confirm the loop length, your seconds and the plays per day in the quote."
            }
        },
        {
            "@type": "Question",
            "name": "What size is a unipole billboard in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Most faces are between 8 x 4 m on secondary roads and 14 x 6 m on the main highways. We confirm the exact size for each site before printing."
            }
        },
        {
            "@type": "Question",
            "name": "What's the difference between a unipole and a billboard?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A unipole is a type of billboard. It stands on one tall steel pole, usually beside a highway, so it sits higher and is seen from further away than billboards on walls, rooftops or bridges."
            }
        },
        {
            "@type": "Question",
            "name": "Which roads are best for unipoles in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "It depends on who you want to reach. Sheikh Zayed Road gives the widest reach. Al Khail Road and E311 reach residents of the newer communities. Airport Road reaches travellers. We suggest roads based on your audience and budget."
            }
        },
        {
            "@type": "Question",
            "name": "How long does it take to get a unipole live?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Usually two to four weeks from brief to launch for a static face. Digital can go live sooner because there's nothing to print."
            }
        },
        {
            "@type": "Question",
            "name": "Do you book unipoles outside Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We book unipoles in Abu Dhabi, Sharjah, Ajman and the other emirates, and can run them all under one plan."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Unipole advertising",
    "name": "Unipole Advertising in Dubai",
    "url": "https://datamysite.com/outdoor-advertising/unipoles",
    "areaServed": {
        "@type": "Country",
        "name": "United Arab Emirates"
    },
    "provider": {
        "@type": "Organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com",
        "image": "https://datamysite.com/public/assets/img/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Outdoor Advertising",
            "item": "https://datamysite.com/outdoor-advertising"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Unipoles"
        }
    ]
}
</script>
```

---

## 11. Celebrity Marketing

https://datamysite.com/celebrity-marketing

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does celebrity marketing cost in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "It depends on the celebrity and what they do for you. On average, a TV personality costs approx. AED 100,000 for an endorsement campaign, a regional celebrity approx. AED 300,000 and a major Bollywood star approx. AED 1,000,000. Production, travel and usage rights are added on top."
            }
        },
        {
            "@type": "Question",
            "name": "How long does it take to book a celebrity?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "It depends on the celebrity and the deliverables. As an industry guide, a social collaboration with a UAE based celebrity takes two to four weeks, an event appearance four to eight weeks, and a full campaign with an international star six to twelve weeks."
            }
        },
        {
            "@type": "Question",
            "name": "Do celebrities need a permit to promote brands in the UAE?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Since 1 February 2026, anyone publishing advertising content online from within the UAE needs an Advertiser Permit from the National Media Authority. International stars usually work through a licensed local agency. We check this before any contract is signed."
            }
        },
        {
            "@type": "Question",
            "name": "What is the difference between a celebrity endorsement and a brand ambassador?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "An endorsement is usually one campaign: a shoot, a set of posts or an ad film. A brand ambassador works with you over six to twelve months and becomes the face people link with your brand, across several campaigns and appearances."
            }
        },
        {
            "@type": "Question",
            "name": "Can I use the celebrity's photos in my own ads?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Only if the contract allows it. Usage rights set where you can use their image, in which countries and for how long. Running paid ads with their content is usually priced separately, so we agree it before signing."
            }
        },
        {
            "@type": "Question",
            "name": "Can you bring an international celebrity to an event in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We handle the booking, contract, flights, hotel, security and the plan for the day. Read our guide on how to hire a celebrity for an event in Dubai for what to plan for."
            }
        },
        {
            "@type": "Question",
            "name": "Should I choose a celebrity or an influencer?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A celebrity gives you fast, wide awareness and press interest. Influencers give you lower costs, more content and closer communities. Many launches use one celebrity as the face and a group of influencers around them. See our influencer and celebrity marketing comparison."
            }
        },
        {
            "@type": "Question",
            "name": "How do you measure results?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "We track reach, views, engagement and clicks on every post, and use custom links or offer codes to tie sales and leads to the campaign. For events we report attendance and press coverage. You get a full report at the end."
            }
        },
        {
            "@type": "Question",
            "name": "What happens if the celebrity is involved in a controversy?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Every contract we negotiate includes a morality clause. It lets you pause or end the deal and stop using the content if the celebrity's conduct could harm your brand. We also check their history before we recommend them."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Celebrity marketing",
    "name": "Celebrity Marketing in Dubai",
    "url": "https://datamysite.com/celebrity-marketing",
    "areaServed": {
        "@type": "Country",
        "name": "United Arab Emirates"
    },
    "provider": {
        "@type": "Organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com",
        "image": "https://datamysite.com/public/assets/img/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 205, Al Bayan Building, Dubai Investment Park 1",
            "addressLocality": "Dubai",
            "addressCountry": "AE"
        }
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Celebrity Marketing"
        }
    ]
}
</script>
```

---

## 12. Bollywood Celebrities

https://datamysite.com/celebrity-marketing/bollywood-celebrities

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does a Bollywood celebrity charge for an ad in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Reported fees average about AED 800,000 per campaign for established film actors and about AED 2.5 million for top stars. Playback singers and TV actors cost far less. Travel, production and permits are added on top."
            }
        },
        {
            "@type": "Question",
            "name": "How far in advance should we book?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Allow 6 to 10 weeks. Film schedules fill up early, and October to April is the busiest season for shoots in the UAE."
            }
        },
        {
            "@type": "Question",
            "name": "Can a Bollywood star post about our brand on Instagram?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, if it is written into the contract. Most stars limit the number of posts and approve the content before it goes live."
            }
        },
        {
            "@type": "Question",
            "name": "Can we use the ad outside the UAE?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, but each extra country or region raises the fee. Tell us every market you plan to run in at the brief stage."
            }
        },
        {
            "@type": "Question",
            "name": "Does the shoot have to be in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Many brands shoot in Mumbai to save on travel for the star's team, then run the campaign in the UAE."
            }
        },
        {
            "@type": "Question",
            "name": "Will you tell us which stars are available?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. We share names with you privately after the brief, once we have checked availability with their management."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Bollywood Celebrities",
    "name": "Bollywood Celebrities",
    "url": "https://datamysite.com/celebrity-marketing/bollywood-celebrities",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah",
        "Ajman",
        "United Arab Emirates"
    ],
    "provider": {
        "@type": "Organization",
        "@id": "https://datamysite.com/#organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com/"
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Celebrity Marketing",
            "item": "https://datamysite.com/celebrity-marketing"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Bollywood Celebrities"
        }
    ]
}
</script>
```

---

## 13. Sports Personalities

https://datamysite.com/celebrity-marketing/sport-personalities

### FAQPage

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "How much does it cost to sign a sports celebrity in Dubai?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "A social post from a UAE based athlete averages about AED 10,000. Established Indian cricketers average about AED 800,000 per deal, and top international names are quoted per deal."
            }
        },
        {
            "@type": "Question",
            "name": "Can an athlete appear at our store launch or corporate event?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. Appearances usually last one to two hours and include photos, a short stage interview and time with the press. We arrange the event permit and security."
            }
        },
        {
            "@type": "Question",
            "name": "What happens if the athlete gets injured before the campaign?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "It depends on the contract. We write in a new date, a replacement athlete or a partial refund, so you are covered either way."
            }
        },
        {
            "@type": "Question",
            "name": "Can the athlete wear their team kit in our ad?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Only if the club or governing body agrees, because they own the kit and logos. Most brand ads use neutral or branded clothing."
            }
        },
        {
            "@type": "Question",
            "name": "Can a betting brand sign an athlete in the UAE?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Only if the operator holds a GCGRA licence and follows its advertising rules."
            }
        },
        {
            "@type": "Question",
            "name": "How far ahead should we book?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Allow 6 to 12 weeks. Around major tournaments, start earlier, as athletes block out those weeks."
            }
        }
    ]
}
</script>
```

### Service

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "serviceType": "Sports Personalities ",
    "name": "Sports Personalities ",
    "url": "https://datamysite.com/celebrity-marketing/sport-personalities",
    "areaServed": [
        "Dubai",
        "Abu Dhabi",
        "Sharjah",
        "Ajman",
        "United Arab Emirates"
    ],
    "provider": {
        "@type": "Organization",
        "@id": "https://datamysite.com/#organization",
        "name": "DataMySite",
        "telephone": "+971525287259",
        "url": "https://datamysite.com/"
    }
}
</script>
```

### BreadcrumbList

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://datamysite.com"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Celebrity Marketing",
            "item": "https://datamysite.com/celebrity-marketing"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "Sports Personalities "
        }
    ]
}
</script>
```

---

## Influencer Marketing (live on all three, 2026-12-10; production snippet still to clear)

The local `schema` section is active in `head` and contains all three JSON-LD blocks. Its Service node is named **Influencer Marketing Agency in Dubai**, has `serviceType` **Influencer marketing**, provider **DataMySite Marketing**, area served **Dubai** and **United Arab Emirates**, and an AED `AggregateOffer` with `lowPrice` 500. Its FAQPage has the six visible FAQs and matching answers; BreadcrumbList is Home > Influencer Marketing. Local admin snippet #16 (a second Service block on the live host) is cleared; do the same in the production admin panel. `InfluencerMarketingPageTest` (production host) checks the FAQ text, head placement, values and uniqueness. The local `scripts` row containing `@include('web.includes.elements.local-schema')` is inactive so it cannot add a second Service node. Sync the inactive state as well as the active schema row only after the V2 renderer code is deployed; staging and production have not been changed.

## Cost Per Lead (live on all three, 2026-12-10)

The local `schema` section is active in `head`. Service: **Cost Per Lead Services in Dubai**, `serviceType` **Pay per lead lead generation**, area served **Dubai** and **United Arab Emirates**, AED `AggregateOffer` with `lowPrice` 30. FAQPage: the six visible questions and answers. BreadcrumbList: Home > Lead Generation > Cost Per Lead. The old `scripts` FAQPage row is inactive. `CostPerLeadPageTest` (production host) checks the values, FAQ text and that each type appears once.

---

## Digital Advertising hub (local, 2026-12-11)

Row `da-service-schema` (`after_main`, `script`), an `@graph`: one Service **Digital Advertising in Dubai** (`serviceType` **Digital advertising**, areaServed Dubai + United Arab Emirates, provider DataMySite Marketing, `AggregateOffer` AED `lowPrice` 800) and one Service per format (OTT, DOOH, unipoles, elevator, hotel, petrol station) with its sub page URL. FAQPage (9) and BreadcrumbList come from the template.

## Elevator Advertising (`/digital-advertising/elevator-advertising`, 2026-12-16)

Row `elevator-advertising-schema` (`after_main`, `script`), an `@graph`: Service (offer approx. AED 800 to 60,000; Dubai, Abu Dhabi, Sharjah), OfferCatalog (five priced formats; lobby screens are quoted per building), FAQPage (the 11 questions of row `faq`, same text), BreadcrumbList.

## DOOH in Metro (`/transit-media/metro-ads/dooh-in-metro`, 2026-12-29, staging and production)

Row `dm-service-schema` (`after_main`, `script`): Service **DOOH Advertising in Dubai Metro** (description = meta description, areaServed Dubai + United Arab Emirates, `AggregateOffer` AED `lowPrice` 5000, "approx."). FAQPage (the 12 questions of row `faq`) and BreadcrumbList come from the template.
