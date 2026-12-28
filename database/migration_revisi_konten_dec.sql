-- ============================================================================
-- Revisi konten: Portfolio stat #2, judul Certification, & daftar Our Capabilities
-- (5 section Solutions) agar sesuai Company Profile. Idempotent. phpMyAdmin.
-- ============================================================================
SET NAMES utf8mb4;

-- R2) Home > Portfolio stat #2: 200+ Clients -> 300+ Customers
UPDATE `content_blocks` SET `konten`='300+'       WHERE `page_key`='home' AND `block_key`='pf2_num';
UPDATE `content_blocks` SET `konten`='Customers'  WHERE `page_key`='home' AND `block_key`='pf2_label';
UPDATE `content_blocks` SET `konten`='Trusted Sapta Tunas for their business transformation' WHERE `page_key`='home' AND `block_key`='pf2_desc';

-- R3) About Us: "List of Certification" -> "Technical Credentials"
UPDATE `content_blocks` SET `konten`='Technical <span class="blue">Credentials</span>' WHERE `page_key`='about' AND `block_key`='certs_title';


-- Solutions #1 — Enterprise Infrastructure: update Our Capabilities (6 item)
UPDATE `solutions_section` SET `detail`=REPLACE(`detail`, '<h4>Our Capabilities</h4><ul><li>Data Center Modernization</li><li>Compute &amp; Virtualization Infrastructure</li><li>Enterprise Storage &amp; Software-Defined Storage</li><li>Private &amp; Hybrid Cloud Infrastructure</li><li>Enterprise Networking &amp; Software-Defined Networking</li><li>Hyperconverged Infrastructure</li><li>Backup, Disaster Recovery &amp; Business Continuity</li><li>High Availability &amp; Multi-Site Architecture</li><li>Infrastructure Automation &amp; Orchestration</li><li>Infrastructure Monitoring &amp; Performance Optimization</li></ul>', '<h4>Our Capabilities</h4><ul><li>Data Center &amp; Infrastructure Modernization</li><li>Aggregated &amp; Disaggregated Infrastructure (HCI &amp; Non-HCI)</li><li>Private Cloud Infrastructure</li><li>Enterprise Networking &amp; Software-Defined Networking</li><li>Disaster Recovery &amp; Cyber Resiliency (BCP/DR)</li><li>Infrastructure Automation &amp; Orchestration</li></ul>') WHERE `urutan`=1;

-- Solutions #2 — Cybersecurity: update Our Capabilities (12 item)
UPDATE `solutions_section` SET `detail`=REPLACE(`detail`, '<h4>Our Capabilities</h4><ul><li>Next-Generation Firewall &amp; Network Security</li><li>Zero Trust Security Architecture</li><li>Secure Access Service Edge – SASE</li><li>Identity &amp; Access Management</li><li>Endpoint Detection &amp; Response – EDR/XDR</li><li>Network Detection &amp; Response – NDR</li><li>Security Information &amp; Event Management – SIEM</li><li>Security Operations Center – SOC</li><li>Email, Web &amp; Application Security</li><li>Data Protection &amp; Data Loss Prevention</li><li>Vulnerability Assessment &amp; Penetration Testing</li><li>Digital Forensics &amp; Incident Response</li><li>Cybersecurity Assessment &amp; Hardening</li><li>Cyber Drill &amp; Tabletop Exercise</li></ul>', '<h4>Our Capabilities</h4><ul><li>Zero Trust &amp; IAM (Micro-segmentation)</li><li>Next-Generation Firewall &amp; Network Security</li><li>Secure Access Service Edge (SASE)</li><li>Endpoint Detection &amp; Response (EDR / XDR)</li><li>Network Detection &amp; Response (NDR)</li><li>24/7 Security Operations Center (SOC) &amp; Threat Intelligence (SIEM / SOAR)</li><li>Email, Web &amp; Application Security</li><li>Compliance &amp; Data Protection (UU PDP, DLP)</li><li>Vulnerability Assessment &amp; Penetration Testing (VAPT)</li><li>Digital Forensics &amp; Incident Response</li><li>Cybersecurity Assessment &amp; Hardening</li><li>Cyber Drill &amp; Tabletop Exercise</li></ul>') WHERE `urutan`=2;

-- Solutions #3 — Data Management: update Our Capabilities (7 item)
UPDATE `solutions_section` SET `detail`=REPLACE(`detail`, '<h4>Our Capabilities</h4><ul><li>Data Lifecycle Management</li><li>Data Integration &amp; Data Pipeline</li><li>Data Lakehouse &amp; Data Platform</li><li>Analytics Infrastructure</li><li>AI-Ready Data Architecture</li></ul>', '<h4>Our Capabilities</h4><ul><li>Unified Data Lakehouse (All Data Types)</li><li>Real-Time Streams &amp; IoT (Event Streaming)</li><li>Governance &amp; Data Quality (Lineage, Profiling, Role-Based Access)</li><li>Data Catalog &amp; Metadata (Auto Indexing)</li><li>Data Management &amp; Masking</li><li>Data Integration &amp; Automated Data Pipeline</li><li>AI-Ready Data Architecture</li></ul>') WHERE `urutan`=3;

-- Solutions #4 — Artificial Intelligence: update Our Capabilities (5 item)
UPDATE `solutions_section` SET `detail`=REPLACE(`detail`, '<h4>Our Capabilities</h4><ul><li>Enterprise AI Infrastructure</li><li>Generative AI</li><li>Large Language Models – LLM</li><li>Enterprise Knowledge AI &amp; Retrieval-Augmented Generation</li><li>Computer Vision &amp; Video Analytics</li><li>AI Model Development &amp; Integration</li><li>Industry AI Use Cases</li></ul>', '<h4>Our Capabilities</h4><ul><li>Enterprise AI Infrastructure &amp; Accelerated Computing</li><li>Predictive &amp; Prescriptive AI</li><li>Computer Vision &amp; Visual AI</li><li>Specialized &amp; Generative AI</li><li>AI Governance &amp; Model Orchestration (Model Routing, RBAC &amp; Audit)</li></ul>') WHERE `urutan`=4;

-- Solutions #5 — AI Platform & Applications: update Our Capabilities (5 item)
UPDATE `solutions_section` SET `detail`=REPLACE(`detail`, '<h4>Our Capabilities</h4><ul><li>Enterprise AI Platform</li><li>AI Application Development</li><li>Enterprise AI Assistant &amp; Copilot</li><li>AI Agent &amp; Agentic Workflow</li><li>AI Digital Human &amp; Virtual Assistant</li><li>AI Content Generation Platform</li><li>AI Integration with Enterprise Applications</li></ul>', '<h4>Our Capabilities</h4><ul><li>Enterprise AI Agents &amp; Assistants</li><li>Specialized AI Applications (Computer Vision, Healthcare AI, AI Avatars, Partner Apps)</li><li>AI Integration &amp; Automation (CRM/ERP APIs &amp; Workflows)</li><li>AI Access Control &amp; Human Oversight (RBAC &amp; Guardrails, Audit &amp; Compliance)</li><li>AI Content Generation Platform</li></ul>') WHERE `urutan`=5;

-- Cek:
-- SELECT urutan, detail FROM solutions_section ORDER BY urutan;
