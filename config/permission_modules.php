<?php

// Canonical list of permission modules. Each key becomes 4 Spatie permissions
// ({key}.view / .create / .update / .delete), seeded by PermissionSeeder and
// checked by the `module.permission` route middleware (see routes/web.php).
// Adding a new module to the app = add one line here, then re-run the seeder.
return [
    // Business Management
    'department' => 'Departmanlar',
    'area' => 'Alanlar',
    'warehouse' => 'Depolar',
    'warehouse-type' => 'Depo Tipleri',
    'vehicle' => 'Araçlar',
    'vehicle-type' => 'Araç Tipleri',
    'vehicle-status' => 'Araç Durumları',
    'device' => 'Cihazlar',
    'device-type' => 'Cihaz Tipleri',
    'machine' => 'Makineler',
    'machine-type' => 'Makine Tipleri',
    'customer' => 'Müşteriler',
    'supplier' => 'Tedarikçiler',
    // Evaluate suppliers, change their approval status, request SCARs, manage criteria
    'supplier-evaluation' => 'Tedarikçi Değerlendirme',
    'quality-objective' => 'Kalite Hedefleri',
    'management-review' => 'Yönetimin Gözden Geçirmesi',
    'distributor' => 'Dağıtıcılar',
    'audit-firm' => 'Denetim Firmaları',

    // Human Resources
    'employee' => 'Çalışanlar',
    'job-description' => 'Görev Tanımları',
    'job-description-assignment' => 'Görev Tanımı Atamaları',
    'take-time-off' => 'İzin Yönetimi',
    'education' => 'Eğitimler',
    'education-plan' => 'Eğitim Planları',
    'education-type' => 'Eğitim Türleri',
    'education-instructor' => 'Eğitim Eğitmenleri',
    'job-posting' => 'İş İlanları',
    'job-application' => 'İş Başvuruları',
    'interview-type' => 'Görüşme Türleri',
    'interview-invitation-method' => 'Görüşmeye Çağırma Yöntemleri',
    'job-application-source' => 'Başvuru Kaynakları',
    'interview-outcome-reason' => 'Olumsuz Sonuç Nedenleri',

    // Documentation
    'document' => 'Dokümanlar',
    'document-type' => 'Doküman Tipleri',
    'document-revision-request' => 'Revizyon Talepleri',
    'distribution-point' => 'Dağıtım Noktaları',
    'document-action' => 'Doküman Aksiyonları',
    'document-criteria' => 'Doküman Kalite Kriterleri',
    'document-approval-rule' => 'Doküman Otomatik Onay Kuralları',

    // Measurement Devices / Calibration
    'measurement-device' => 'Ölçüm Cihazları',
    'measurement-device-type' => 'Ölçüm Cihazı Tipleri',
    'measurement-device-calibration' => 'Kalibrasyon Emirleri',
    'calibration-firm' => 'Kalibrasyon Firmaları',
    'calibration-technician' => 'Kalibrasyon Teknisyenleri',
    'measurement-device-action' => 'Cihaz Aksiyonları',
    'measurement-device-action-type' => 'Cihaz Aksiyon Tipleri',

    // Certification
    'standard' => 'Standartlar',
    'audit' => 'Denetimler',
    'audit-type' => 'Denetim Tipleri',
    'audit-scope' => 'Denetim Kapsamları',
    'internal-auditor' => 'İç Denetçiler',
    'audit-checklist-template' => 'Denetim Kontrol Listesi Şablonları',
    'certificate' => 'Sertifikalar',

    // Risk Management
    'risk' => 'Riskler',
    'risk-category' => 'Risk Kategorileri',
    'risk-hazard-class' => 'Risk Tehlike Sınıfları',

    // Customer Complaints
    'customer-complaint' => 'Müşteri Şikayetleri',
    'customer-complaint-analytics' => 'Şikayet Analizi',
    'complaint-source-type' => 'Şikayet Kaynak Türleri',
    'complaint-subject' => 'Şikayet Konuları',

    // CAPA System
    'problem' => 'Uygunsuzluklar',
    'problem-source-type' => 'Uygunsuzluk Kaynak Türleri',
    'capa' => 'DÖF Kayıtları',
    'capa-source-type' => 'DÖF Kaynak Türleri',

    // Integrated management system: legal and other requirements (Kalite, İSG, Çevre)
    'legal-requirement' => 'Yasal Şartlar',

    // Occupational health and safety (ISO 45001)
    // ohs-incident.view+create = report and see one's own reports; .update = investigate every report
    'ohs-incident' => 'Kaza ve Ramak Kala Bildirimleri',
    'ohs-risk-assessment' => 'İSG Risk Değerlendirmesi',
    // ppe / health-examination .view alone = only one's own records
    'ppe' => 'KKD Zimmetleri',
    'health-examination' => 'Sağlık Muayeneleri',
    'emergency-drill' => 'Acil Durum Tatbikatları',

    // Environment (ISO 14001)
    'environmental-aspect' => 'Çevre Boyutları',
    'waste' => 'Atık Kayıtları',
    'consumption' => 'Kaynak Tüketimleri',

    // Organizational knowledge (ISO 9001 7.1.6); .view+create = read published, propose; .update = publish
    'knowledge' => 'Kurumsal Bilgi',

    // Change management (ISO 9001 6.3, 8.5.6); .view+create = request and follow one's own; .update = analyse; .delete = decide any
    'change-request' => 'Değişiklik Talepleri',

    // Context of the organization (ISO 9001 / 14001 / 45001 4.1–4.2)
    'context-issue' => 'Bağlam (SWOT / PESTLE)',
    'interested-party' => 'İlgili Taraflar',
    'process' => 'Süreçler',

    // Machine maintenance (ISO 9001 7.1.3); maintenance-record.view+create lets operators report breakdowns
    'maintenance-plan' => 'Bakım Planları',
    'maintenance-record' => 'Bakım ve Arıza Kayıtları',
    'spare-part' => 'Yedek Parçalar',

    // FMEA studies and their rows (one module)
    'fmea' => 'FMEA',

    // Customer satisfaction surveys (ISO 9001 9.1.2)
    'customer-survey' => 'Müşteri Memnuniyeti',

    // Gauge R&R studies of measuring devices
    'msa-study' => 'Ölçüm Sistemi Analizi (MSA)',

    // Lot traceability (ISO 9001 8.5.2)
    'production-lot' => 'Lot İzlenebilirliği',

    // Production Management
    'product' => 'Ürünler',
    'product-tree' => 'Ürün Ağaçları',
    'raw-material' => 'Hammaddeler',
    'consumable-material' => 'Sarf Malzemeler',

    // Continuous Improvement
    'continuous-improvement' => 'Sürekli İyileştirme Panosu',
    'kaizen-suggestion' => 'Kaizen Önerileri',
    'kaizen-category' => 'Kaizen Kategorileri',
    'five-s-audit' => '5S Denetimleri',
    'gemba-walk' => 'Gemba Yürüyüşleri',

    // Notifications
    // notification.create = send announcements to one's own team (managed departments)
    // notification-center.view = see every notification and its read status;
    // notification-center.create = address announcements to anyone
    'notification' => 'Bildirim Gönderme',
    'notification-center' => 'Bildirim Merkezi',

    // Production quality: designable check sheets filled in at quality points
    // quality-measurement.view = see every measurement record (not only one's own points)
    'quality-form' => 'Kalite Formları',
    'quality-point' => 'Kalite Noktaları',
    'quality-measurement' => 'Ölçüm Kayıtları',

    // AI Agent Management (Sistem Yöneticisi only; never assigned in role_templates.php,
    // only via PermissionSeeder's Sistem Yöneticisi sync + the Gate::before bypass)
    'ai-provider' => 'AI Servisleri',
    'ai-agent' => 'AI Ajanları',

    // System / Settings
    'tag-type' => 'Etiket Yönetimi',
    'role' => 'Roller',
    'user' => 'Kullanıcılar',
    // Every recorded change in the system (who, when, old/new value, reason)
    'audit-trail' => 'Denetim İzi',
];
