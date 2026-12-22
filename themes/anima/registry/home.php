<?php
/**
 * Anima — Home content registry.
 * Every editable Home text field: key => [label, type(text|html|image), group, default].
 * Used by hc() for defaults, and (later) by the admin content editor to auto-generate the
 * per-section edit form (§14 "content registry per template"). Repeaters that map to CMS
 * entities (news→blog, testimonials→testimonial module, hero/orbit/prism→JS data injection)
 * are intentionally NOT here yet — they bind to their modules in a later pass.
 */
return [
  // ---- Hero (static sub-copy below the rotating slider) ----
  'hero_subcopy'        => ['label'=>'Hero sub-teks',        'type'=>'html', 'group'=>'Hero', 'default'=>'Sapta Tunas Teknologi is established in 2015 with high passion and commitment for <b>providing Business Technology Solutions and Services</b> in Indonesia.'],

  // ---- Discover Our Company ----
  'discover_heading'    => ['label'=>'Discover — judul',     'type'=>'text', 'group'=>'Discover', 'default'=>'Discover Our Company'],
  'discover_portfolio'  => ['label'=>'Discover — link 1',    'type'=>'text', 'group'=>'Discover', 'default'=>'Our Portfolio'],
  'discover_news'       => ['label'=>'Discover — link 2',    'type'=>'text', 'group'=>'Discover', 'default'=>'News'],
  'discover_solution'   => ['label'=>'Discover — link 3',    'type'=>'text', 'group'=>'Discover', 'default'=>'Our Solution'],
  'discover_why'        => ['label'=>'Discover — link 4',    'type'=>'text', 'group'=>'Discover', 'default'=>'Why Us'],
  'discover_industries' => ['label'=>'Discover — link 5',    'type'=>'text', 'group'=>'Discover', 'default'=>'Our Industries'],
  'discover_testi'      => ['label'=>'Discover — link 6',    'type'=>'text', 'group'=>'Discover', 'default'=>'What They Say About Us?'],

  // ---- Portfolio ----
  'portfolio_eyebrow'   => ['label'=>'Portfolio — eyebrow',  'type'=>'text', 'group'=>'Portfolio', 'default'=>'Our Track Record'],
  'portfolio_title'     => ['label'=>'Portfolio — judul',    'type'=>'html', 'group'=>'Portfolio', 'default'=>'Our <span class="hl">Portfolio</span>'],
  'portfolio_lead'      => ['label'=>'Portfolio — lead',     'type'=>'text', 'group'=>'Portfolio', 'default'=>'The numbers behind our journey delivering business technology solutions across Indonesia since 2015.'],
  'pf1_num'  => ['label'=>'Stat 1 — angka', 'type'=>'text','group'=>'Portfolio','default'=>'10+'],
  'pf1_label'=> ['label'=>'Stat 1 — label', 'type'=>'text','group'=>'Portfolio','default'=>'Years'],
  'pf1_desc' => ['label'=>'Stat 1 — deskripsi','type'=>'text','group'=>'Portfolio','default'=>'Delivering enterprise technology solutions across Indonesia since 2015.'],
  'pf2_num'  => ['label'=>'Stat 2 — angka', 'type'=>'text','group'=>'Portfolio','default'=>'~200'],
  'pf2_label'=> ['label'=>'Stat 2 — label', 'type'=>'text','group'=>'Portfolio','default'=>'Professionals'],
  'pf2_desc' => ['label'=>'Stat 2 — deskripsi','type'=>'text','group'=>'Portfolio','default'=>'Certified professionals and engineers behind every engagement.'],
  'pf3_num'  => ['label'=>'Stat 3 — angka', 'type'=>'text','group'=>'Portfolio','default'=>'300+'],
  'pf3_label'=> ['label'=>'Stat 3 — label', 'type'=>'text','group'=>'Portfolio','default'=>'Customers'],
  'pf3_desc' => ['label'=>'Stat 3 — deskripsi','type'=>'text','group'=>'Portfolio','default'=>'Trusted Sapta Tunas for their business transformation.'],
  'pf4_num'  => ['label'=>'Stat 4 — angka', 'type'=>'text','group'=>'Portfolio','default'=>'425+'],
  'pf4_label'=> ['label'=>'Stat 4 — label', 'type'=>'text','group'=>'Portfolio','default'=>'Projects'],
  'pf4_desc' => ['label'=>'Stat 4 — deskripsi','type'=>'text','group'=>'Portfolio','default'=>'Delivered projects across enterprise and government sectors.'],
  'pf5_num'  => ['label'=>'Stat 5 — angka', 'type'=>'text','group'=>'Portfolio','default'=>'100%'],
  'pf5_label'=> ['label'=>'Stat 5 — label', 'type'=>'text','group'=>'Portfolio','default'=>'Satisfaction'],
  'pf5_desc' => ['label'=>'Stat 5 — deskripsi','type'=>'text','group'=>'Portfolio','default'=>'Customer satisfaction driven by our success-first approach.'],
  'pf6_num'  => ['label'=>'Stat 6 — angka', 'type'=>'text','group'=>'Portfolio','default'=>'27'],
  'pf6_label'=> ['label'=>'Stat 6 — label', 'type'=>'text','group'=>'Portfolio','default'=>'Awards'],
  'pf6_desc' => ['label'=>'Stat 6 — deskripsi','type'=>'text','group'=>'Portfolio','default'=>'Industry awards recognising our delivery and expertise.'],

  // ---- Statement ----
  'statement_text'      => ['label'=>'Statement',            'type'=>'text', 'group'=>'Statement', 'default'=>'Sapta Tunas Teknologi is established in 2015 with high passion and commitment for providing Business Technology Solutions and Services in Indonesia.'],

  // ---- Industries (orbit center + card labels) ----
  'industries_eyebrow'  => ['label'=>'Industries — eyebrow', 'type'=>'text', 'group'=>'Industries', 'default'=>'Industries We Serve'],
  'industries_title'    => ['label'=>'Industries — judul',   'type'=>'html', 'group'=>'Industries', 'default'=>'Our <b>Industries</b>'],
  'industries_sub'      => ['label'=>'Industries — sub',     'type'=>'text', 'group'=>'Industries', 'default'=>'Solusi teknologi untuk beragam industri.'],
  'ind1' => ['label'=>'Industri 1','type'=>'text','group'=>'Industries','default'=>'Financial'],
  'ind2' => ['label'=>'Industri 2','type'=>'text','group'=>'Industries','default'=>'Education'],
  'ind3' => ['label'=>'Industri 3','type'=>'text','group'=>'Industries','default'=>'Healthcare'],
  'ind4' => ['label'=>'Industri 4','type'=>'text','group'=>'Industries','default'=>'Law Enforce'],
  'ind5' => ['label'=>'Industri 5','type'=>'text','group'=>'Industries','default'=>'Manufacture'],
  'ind6' => ['label'=>'Industri 6','type'=>'text','group'=>'Industries','default'=>'Telecom'],
  'ind7' => ['label'=>'Industri 7','type'=>'text','group'=>'Industries','default'=>'Energy'],
  'ind8' => ['label'=>'Industri 8','type'=>'text','group'=>'Industries','default'=>'Cross Industry'],

  // ---- News (section chrome; cards bind to blog later) ----
  'news_heading'        => ['label'=>'News — judul',         'type'=>'text', 'group'=>'News', 'default'=>'News'],
  'news_intro'          => ['label'=>'News — intro',         'type'=>'text', 'group'=>'News', 'default'=>'Explore the latest news, updates, and innovations driving the future of enterprise tech.'],
  'news_empty'          => ['label'=>'News — teks saat kosong','type'=>'text','group'=>'News', 'default'=>'Belum ada artikel. Tambahkan lewat menu Blog / Artikel.'],

  // ---- Why Us ----
  'why_eyebrow'         => ['label'=>'Why — eyebrow',        'type'=>'text', 'group'=>'Why Us', 'default'=>'Why Sapta Tunas'],
  'why_title'           => ['label'=>'Why — judul',          'type'=>'html', 'group'=>'Why Us', 'default'=>'Why Partner With <span class="b">Us?</span>'],
  'why_intro'           => ['label'=>'Why — intro',          'type'=>'text', 'group'=>'Why Us', 'default'=>'Combining proven capabilities with a differentiated delivery approach'],
  'why1_title'=> ['label'=>'Why 1 — judul','type'=>'text','group'=>'Why Us','default'=>'Tailored Solutions'],
  'why1_sub'  => ['label'=>'Why 1 — sub',  'type'=>'text','group'=>'Why Us','default'=>'10+ tahun pengalaman, solusi dirancang khusus untukmu'],
  'why2_title'=> ['label'=>'Why 2 — judul','type'=>'text','group'=>'Why Us','default'=>'Broad Range of Solutions & Services'],
  'why2_sub'  => ['label'=>'Why 2 — sub',  'type'=>'text','group'=>'Why Us','default'=>'Dari infrastruktur, cloud, hingga AI dalam satu atap'],
  'why3_title'=> ['label'=>'Why 3 — judul','type'=>'text','group'=>'Why Us','default'=>'Enterprise Solutions Mastery'],
  'why3_sub'  => ['label'=>'Why 3 — sub',  'type'=>'text','group'=>'Why Us','default'=>'Empowering business through integrated technology and enterprise solutions.'],
  'why4_title'=> ['label'=>'Why 4 — judul','type'=>'text','group'=>'Why Us','default'=>'Customer Success Satisfaction'],
  'why4_sub'  => ['label'=>'Why 4 — sub',  'type'=>'text','group'=>'Why Us','default'=>'Success-first, komitmen penuh di tiap proyek'],
  'why1_img'  => ['label'=>'Why 1 — gambar','type'=>'image','group'=>'Why Us','default'=>''],
  'why2_img'  => ['label'=>'Why 2 — gambar','type'=>'image','group'=>'Why Us','default'=>''],
  'why3_img'  => ['label'=>'Why 3 — gambar','type'=>'image','group'=>'Why Us','default'=>''],
  'why4_img'  => ['label'=>'Why 4 — gambar','type'=>'image','group'=>'Why Us','default'=>''],
  'why1_cat'  => ['label'=>'Why 1 — label kategori (kiri atas)','type'=>'text','group'=>'Why Us','default'=>'Enterprise'],
  'why2_cat'  => ['label'=>'Why 2 — label kategori (kiri atas)','type'=>'text','group'=>'Why Us','default'=>'Coverage'],
  'why3_cat'  => ['label'=>'Why 3 — label kategori (kiri atas)','type'=>'text','group'=>'Why Us','default'=>'Expertise'],
  'why4_cat'  => ['label'=>'Why 4 — label kategori (kiri atas)','type'=>'text','group'=>'Why Us','default'=>'Success'],

  // ---- Testimonials (section chrome; cards bind to testimonial module later) ----
  'testi_eyebrow'       => ['label'=>'Testimoni — eyebrow',  'type'=>'text', 'group'=>'Testimonials', 'default'=>'Customer Testimonials'],
  'testi_title'         => ['label'=>'Testimoni — judul',    'type'=>'html', 'group'=>'Testimonials', 'default'=>'What They Say <span class="b">About Us?</span>'],
  'testi_intro'         => ['label'=>'Testimoni — intro',    'type'=>'text', 'group'=>'Testimonials', 'default'=>'Cerita nyata dari klien lintas industri. Klik untuk melihat testimoni lengkap — video maupun tulisan.'],
  'testi_empty'         => ['label'=>'Testimoni — teks saat kosong','type'=>'text','group'=>'Testimonials','default'=>'Testimoni akan tampil di sini. Tambahkan lewat menu Testimoni.'],

  // ---- Portfolio images (scroll-driven) ----
  'pf_img1' => ['label'=>'Portfolio — gambar 1','type'=>'image','group'=>'Portfolio','default'=>''],
  'pf_img2' => ['label'=>'Portfolio — gambar 2','type'=>'image','group'=>'Portfolio','default'=>''],
  'pf_img3' => ['label'=>'Portfolio — gambar 3','type'=>'image','group'=>'Portfolio','default'=>''],
  'pf_img4' => ['label'=>'Portfolio — gambar 4','type'=>'image','group'=>'Portfolio','default'=>''],
  'pf_img5' => ['label'=>'Portfolio — gambar 5','type'=>'image','group'=>'Portfolio','default'=>''],
  'pf_img6' => ['label'=>'Portfolio — gambar 6','type'=>'image','group'=>'Portfolio','default'=>''],

  // ---- Contact (Request Proposal) ----
  'contact_eyebrow'     => ['label'=>'Kontak — eyebrow',     'type'=>'text', 'group'=>'Contact', 'default'=>"Let's Collaborate"],
  'contact_title'       => ['label'=>'Kontak — judul',       'type'=>'text', 'group'=>'Contact', 'default'=>'Request Proposal'],
  'contact_intro'       => ['label'=>'Kontak — intro',       'type'=>'text', 'group'=>'Contact', 'default'=>"Unlock your business potential — get the best IT solutions tailored just for you. Let's collaborate!"],
];
