<?php

/*
 * Ready-made roles for an integrated management system where every employee
 * has an account. Each role lists the modules it may use and the actions
 * allowed there ('*' = view, create, update, delete). The seeder creates a
 * role only once and fills its permissions only while it has none, so
 * changes made in Ayarlar > Roller are never overwritten.
 *
 * `default_employee_role` is given to accounts opened from an employee card
 * when no role is chosen.
 */

$all = ['view', 'create', 'update', 'delete'];
$read = ['view'];
$write = ['view', 'create', 'update'];

return [
    'default_employee_role' => 'Çalışan',

    'roles' => [
        'Çalışan' => [
            'description' => 'Her çalışan: dokümanları okur, öneri ve olay bildirir, kendi işlerini görür.',
            'modules' => [
                'document' => $read,
                'kaizen-suggestion' => ['view', 'create'],
                'continuous-improvement' => $read,
                'ohs-incident' => ['view', 'create'],
                // Only their own records (the registers narrow the list)
                'ppe' => $read,
                'health-examination' => $read,
                'knowledge' => ['view', 'create'],
                'change-request' => ['view', 'create'],
                'process' => ['view'],
                'maintenance-record' => ['view', 'create'],
            ],
        ],
        'Birim Yöneticisi' => [
            'description' => 'Birim/departman yöneticisi: ekibinin işlerini, uygunsuzlukları ve eğitimleri izler.',
            'modules' => [
                'document' => $read,
                'document-revision-request' => ['view', 'create'],
                'employee' => $read,
                'education' => $read,
                'education-plan' => $read,
                'take-time-off' => $write,
                'problem' => $write,
                'capa' => $write,
                'risk' => $read,
                'kaizen-suggestion' => $write,
                'continuous-improvement' => $read,
                'five-s-audit' => $write,
                'gemba-walk' => $write,
                'quality-objective' => $read,
                'notification' => ['view', 'create'],
                'ohs-incident' => $write,
                'ohs-risk-assessment' => $read,
                'environmental-aspect' => $read,
                'knowledge' => $write,
                'change-request' => $write,
                'process' => $write,
            ],
        ],
        'Kalite Yöneticisi' => [
            'description' => 'Kalite yönetim sistemi sorumlusu.',
            'modules' => [
                'document' => $all, 'document-type' => $all, 'document-revision-request' => $all, 'distribution-point' => $all,
                'problem' => $all, 'capa' => $all, 'risk' => $all, 'audit' => $all, 'audit-checklist-template' => $all,
                'customer-complaint' => $all, 'customer-complaint-analytics' => $read, 'supplier' => $all, 'supplier-evaluation' => $all,
                'quality-objective' => $all, 'management-review' => $all, 'quality-form' => $all, 'quality-point' => $all,
                'quality-measurement' => $all, 'measurement-device' => $all, 'measurement-device-calibration' => $all,
                'education' => $all, 'education-plan' => $all, 'legal-requirement' => $all, 'knowledge' => $all, 'change-request' => $all, 'context-issue' => $all, 'interested-party' => $all, 'process' => $all, 'audit-trail' => $read,
                'maintenance-plan' => $read, 'maintenance-record' => $read, 'spare-part' => $read, 'fmea' => $all, 'customer-survey' => $all, 'msa-study' => $all, 'production-lot' => $all,
                'notification' => ['view', 'create'], 'notification-center' => $read,
            ],
        ],
        'İç Denetçi' => [
            'description' => 'İç denetimleri yürütür, bulguları uygunsuzluk olarak kaydeder.',
            'modules' => [
                'document' => $read,
                'audit' => $write,
                'audit-checklist-template' => $read,
                'problem' => ['view', 'create'],
                'capa' => $read,
                'standard' => $read,
                'certificate' => $read,
            ],
        ],
        'İSG Uzmanı' => [
            'description' => 'İş sağlığı ve güvenliği: olaylar, risk değerlendirmesi, KKD, sağlık muayeneleri, tatbikatlar.',
            'modules' => [
                'document' => $read,
                'employee' => $read,
                'ohs-incident' => $all,
                'ohs-risk-assessment' => $all,
                'ppe' => $all,
                'health-examination' => $all,
                'emergency-drill' => $all,
                'legal-requirement' => $all,
                'context-issue' => $write,
                'interested-party' => $write,
                'problem' => $write,
                'capa' => $write,
                'education' => $write,
                'education-plan' => $write,
                'notification' => ['view', 'create'],
            ],
        ],
        'Çevre Sorumlusu' => [
            'description' => 'Çevre yönetimi: boyut/etki, atık, tüketim izleme, yasal şartlar.',
            'modules' => [
                'document' => $read,
                'environmental-aspect' => $all,
                'waste' => $all,
                'consumption' => $all,
                'legal-requirement' => $all,
                'context-issue' => $write,
                'interested-party' => $write,
                'problem' => $write,
                'capa' => $write,
                'notification' => ['view', 'create'],
            ],
        ],
        'Üretim Müdürü' => [
            'description' => 'Üretim: kalite noktaları, ölçümler, uygunsuzluklar, makineler.',
            'modules' => [
                'document' => $read,
                'quality-form' => $read,
                'quality-point' => $write,
                'quality-measurement' => $write,
                'problem' => $write,
                'capa' => $write,
                'machine' => $write,
                'maintenance-plan' => $write,
                'maintenance-record' => $all,
                'spare-part' => $read,
                'fmea' => $write,
                'measurement-device' => $read,
                'msa-study' => $read,
                'production-lot' => $write,
                'employee' => $read,
                'ohs-incident' => $write,
                'kaizen-suggestion' => $write,
                'notification' => ['view', 'create'],
            ],
        ],
        'Bakım Sorumlusu' => [
            'description' => 'Bakım ekibi: makineler, bakım planları, arıza ve bakım kayıtları.',
            'modules' => [
                'document' => $read,
                'machine' => $write,
                'maintenance-plan' => $all,
                'maintenance-record' => $all,
                'spare-part' => $all,
                'measurement-device' => $read,
                'problem' => ['view', 'create'],
                'capa' => $write,
                'ohs-incident' => ['view', 'create'],
                'kaizen-suggestion' => $write,
                'notification' => ['view', 'create'],
            ],
        ],
        'İnsan Kaynakları Uzmanı' => [
            'description' => 'İK: çalışanlar, eğitimler, iş başvuruları ve görüşme süreçleri (aday kişisel verileri dahil).',
            'modules' => [
                'document' => $read,
                'employee' => $all,
                'job-description' => $all,
                'job-description-assignment' => $all,
                'education' => $all,
                'education-plan' => $all,
                'take-time-off' => $all,
                'job-posting' => $all,
                'job-application' => $all,
                'interview-type' => $all,
                'interview-invitation-method' => $all,
                'job-application-source' => $all,
                'interview-outcome-reason' => $all,
                'notification' => ['view', 'create'],
            ],
        ],
    ],
];
