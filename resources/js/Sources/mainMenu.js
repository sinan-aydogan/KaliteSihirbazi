/* Multi-language */
import {useI18n} from "vue-i18n";
import {computed} from "vue";

/**
 * A dropdown group with no visible children (or a route link the current
 * user has no "{module}.view" permission for) is dropped entirely rather
 * than shown empty/dead. Sistem Yöneticisi holds every permission (see
 * PermissionSeeder), so nothing is hidden for that role.
 */
function filterByPermission(items, permissionNames) {
    return items
        .map((item) => {
            if (item.links) {
                const links = filterByPermission(item.links, permissionNames);

                return links.length ? {...item, links} : null;
            }

            // `public` links are for every signed-in user; `permission`
            // overrides the default "{module}.view" requirement
            if (item.link && !item.public) {
                const module = item.link.split('.')[0];
                const required = item.permission ?? `${module}.view`;

                if (!permissionNames.includes(required)) {
                    return null;
                }
            }

            return item;
        })
        .filter(Boolean);
}

export default function ({roles, permissions}) {

    const {t} = useI18n()

    /*Main Menu Links*/
    const links = computed(() => {
        const permissionNames = permissions?.value ?? permissions ?? [];

        return filterByPermission([
            /*Business Management*/
            {
                id: 'bm',
                label: t('mainMenu.businessManagement'),
                icon: 'building',
                type: "dropdown",
                links: [
                    /*Departments*/
                    {
                        id: 'bm-dp',
                        label: t('mainMenu.departments'),
                        icon: 'sitemap',
                        type: "route",
                        link: 'department.index'
                    },
                    /*Warehouses*/
                    {
                        id: 'bm-wh',
                        label: t('mainMenu.warehouses'),
                        icon: 'warehouse',
                        type: "route",
                        link: 'warehouse.index'
                    },
                    /*Vehicles*/
                    {
                        id: 'bm-vh',
                        label: t('mainMenu.vehicles'),
                        icon: 'van-shuttle',
                        type: "route",
                        link: 'vehicle.index'
                    },
                    /*Devices*/
                    {
                        id: 'bm-dv',
                        label: t('mainMenu.devices'),
                        icon: 'desktop',
                        type: "route",
                        link: 'device.index'
                    },
                    /*Machines*/
                    {
                        id: 'bm-mc',
                        label: t('mainMenu.machines'),
                        icon: 'gears',
                        type: "route",
                        link: 'machine.index'
                    },
                    /*Customers*/
                    {
                        id: 'bm-cus',
                        label: t('mainMenu.customers'),
                        icon: 'handshake',
                        type: "route",
                        link: 'customer.index'
                    },
                    /*Suppliers*/
                    {
                        id: 'bm-sup',
                        label: t('mainMenu.suppliers'),
                        icon: 'store',
                        type: "route",
                        link: 'supplier.index'
                    },
                    /*Distributors*/
                    {
                        id: 'bm-dis',
                        label: t('mainMenu.distributors'),
                        icon: 'truck',
                        type: "route",
                        link: 'distributor.index'
                    },
                    /*Audit Firms*/
                    {
                        id: 'bm-aud',
                        label: t('mainMenu.auditFirms'),
                        icon: 'landmark',
                        type: "route",
                        link: 'audit-firm.index'
                    },
                    /*Areas*/
                    {
                        id: 'bm-area',
                        label: t('mainMenu.areas'),
                        icon: 'map-location-dot',
                        type: "route",
                        link: 'area.index'
                    }
                ]
            },
            /*Maintenance (ISO 9001 7.1.3)*/
            {
                id: 'mt',
                label: t('mainMenu.maintenanceManagement'),
                icon: 'screwdriver-wrench',
                type: "dropdown",
                links: [
                    {
                        id: 'mt-mp',
                        label: t('mainMenu.maintenancePlans'),
                        icon: 'calendar-check',
                        type: "route",
                        link: 'maintenance-plan.index'
                    },
                    {
                        id: 'mt-mr',
                        label: t('mainMenu.maintenanceRecords'),
                        icon: 'screwdriver-wrench',
                        type: "route",
                        link: 'maintenance-record.index'
                    },
                    {
                        id: 'mt-sp',
                        label: t('mainMenu.spareParts'),
                        icon: 'boxes-stacked',
                        type: "route",
                        link: 'spare-part.index'
                    }
                ]
            },
            /*Human Resources*/
            {
                id: 'hr',
                label: t('mainMenu.humanResources'),
                icon: 'user-group',
                type: "dropdown",
                links: [
                    /*Employees*/
                    {
                        id: 'hr-st',
                        label: t('mainMenu.employees'),
                        icon: 'users',
                        type: "route",
                        link: 'employee.index'
                    },
                    /*Job Descriptions*/
                    {
                        id: 'hr-jd',
                        label: t('mainMenu.jobDescriptions'),
                        icon: 'list-check',
                        type: "route",
                        link: 'job-description.index'
                    },
                    /*Education Planning*/
                    {
                        id: 'hr-edu-plan',
                        label: t('mainMenu.educationPlaning'),
                        icon: 'timeline',
                        type: "route",
                        link: 'education-plan.index'
                    },
                    /*Education*/
                    {
                        id: 'hr-edu',
                        label: t('mainMenu.education'),
                        icon: 'chalkboard-user',
                        type: "route",
                        link: 'education.index'
                    },
                    /*Job Postings*/
                    {
                        id: 'hr-job-posting',
                        label: t('mainMenu.jobPostings'),
                        icon: 'bullhorn',
                        type: "route",
                        link: 'job-posting.index'
                    },
                    /*Job Applications*/
                    {
                        id: 'hr-job-application',
                        label: t('mainMenu.jobApplications'),
                        icon: 'briefcase',
                        type: "route",
                        link: 'job-application.index'
                    },
                    /*Leave Management*/
                    {
                        id: 'hr-tto',
                        label: t('mainMenu.takeTimeOff'),
                        icon: 'person-running',
                        type: "route",
                        link: 'take-time-off.index'
                    }
                ]
            },
            /*Quality Planning (ISO 9001 6.2, 9.3)*/
            {
                id: 'qp',
                label: t('mainMenu.qualityPlanning'),
                icon: 'bullseye',
                type: "dropdown",
                links: [
                    /*Context of the organization: SWOT / PESTLE (4.1)*/
                    {
                        id: 'qp-ctx',
                        label: t('mainMenu.contextIssues'),
                        icon: 'compass',
                        type: "route",
                        link: 'context-issue.index'
                    },
                    /*Interested parties (4.2)*/
                    {
                        id: 'qp-ip',
                        label: t('mainMenu.interestedParties'),
                        icon: 'people-arrows',
                        type: "route",
                        link: 'interested-party.index'
                    },
                    /*Processes and process map (4.4)*/
                    {
                        id: 'qp-pr',
                        label: t('mainMenu.processes'),
                        icon: 'diagram-project',
                        type: "route",
                        link: 'process.index'
                    },
                    /*Quality Objectives*/
                    {
                        id: 'qp-obj',
                        label: t('mainMenu.qualityObjectives'),
                        icon: 'chart-line',
                        type: "route",
                        link: 'quality-objective.index'
                    },
                    /*Management Reviews*/
                    {
                        id: 'qp-mr',
                        label: t('mainMenu.managementReviews'),
                        icon: 'people-group',
                        type: "route",
                        link: 'management-review.index'
                    },
                    /*Change management (ISO 9001 6.3, 8.5.6)*/
                    {
                        id: 'qp-ch',
                        label: t('mainMenu.changeRequests'),
                        icon: 'code-branch',
                        type: "route",
                        link: 'change-request.index'
                    }
                ]
            },
            /*Compliance: legal and other requirements of quality, OHS and environment*/
            {
                id: 'cm',
                label: t('mainMenu.compliance'),
                icon: 'gavel',
                type: "dropdown",
                links: [
                    {
                        id: 'cm-lr',
                        label: t('mainMenu.legalRequirements'),
                        icon: 'scale-balanced',
                        type: "route",
                        link: 'legal-requirement.index'
                    }
                ]
            },
            /*Occupational health and safety (ISO 45001)*/
            {
                id: 'ohs',
                label: t('mainMenu.ohs'),
                icon: 'helmet-safety',
                type: "dropdown",
                links: [
                    {
                        id: 'ohs-inc',
                        label: t('mainMenu.ohsIncidents'),
                        icon: 'triangle-exclamation',
                        type: "route",
                        link: 'ohs-incident.index'
                    },
                    {
                        id: 'ohs-ra',
                        label: t('mainMenu.ohsRiskAssessments'),
                        icon: 'helmet-safety',
                        type: "route",
                        link: 'ohs-risk-assessment.index'
                    },
                    {
                        id: 'ohs-ppe',
                        label: t('mainMenu.ppeAssignments'),
                        icon: 'mitten',
                        type: "route",
                        link: 'ppe.index'
                    },
                    {
                        id: 'ohs-he',
                        label: t('mainMenu.healthExaminations'),
                        icon: 'stethoscope',
                        type: "route",
                        link: 'health-examination.index'
                    },
                    {
                        id: 'ohs-ed',
                        label: t('mainMenu.emergencyDrills'),
                        icon: 'fire-extinguisher',
                        type: "route",
                        link: 'emergency-drill.index'
                    }
                ]
            },
            /*Environment (ISO 14001)*/
            {
                id: 'env',
                label: t('mainMenu.environment'),
                icon: 'leaf',
                type: "dropdown",
                links: [
                    {
                        id: 'env-asp',
                        label: t('mainMenu.environmentalAspects'),
                        icon: 'leaf',
                        type: "route",
                        link: 'environmental-aspect.index'
                    },
                    {
                        id: 'env-wst',
                        label: t('mainMenu.wasteRecords'),
                        icon: 'recycle',
                        type: "route",
                        link: 'waste.index'
                    },
                    {
                        id: 'env-con',
                        label: t('mainMenu.consumptions'),
                        icon: 'bolt',
                        type: "route",
                        link: 'consumption.index'
                    }
                ]
            },
            /*Risk Management*/
            {
                id: 'risk',
                label: t('mainMenu.riskManagement'),
                icon: 'shield',
                type: "dropdown",
                links: [
                    /*Risks*/
                    {
                        id: 'risk-rk',
                        label: t('mainMenu.risks'),
                        icon: 'triangle-exclamation',
                        type: "route",
                        link: 'risk.index'
                    },
                    /*FMEA*/
                    {
                        id: 'rk-fmea',
                        label: t('mainMenu.fmea'),
                        icon: 'table-list',
                        type: "route",
                        link: 'fmea.index'
                    },
                    /*Risk Categories*/
                    {
                        id: 'risk-cat',
                        label: t('mainMenu.riskCategories'),
                        icon: 'layer-group',
                        type: "route",
                        link: 'risk-category.index'
                    },
                    /*Risk Hazard Classes*/
                    {
                        id: 'risk-hc',
                        label: t('mainMenu.riskHazardClasses'),
                        icon: 'radiation',
                        type: "route",
                        link: 'risk-hazard-class.index'
                    }
                ]
            },
            /*Customer Complaints*/
            {
                id: 'cc',
                label: t('mainMenu.customerComplaintManagement'),
                icon: 'comment-dots',
                type: "dropdown",
                links: [
                    /*Complaints*/
                    {
                        id: 'cc-complaints',
                        label: t('mainMenu.customerComplaints'),
                        icon: 'comment-dots',
                        type: "route",
                        link: 'customer-complaint.index'
                    },
                    /*Customer satisfaction surveys (9.1.2)*/
                    {
                        id: 'cc-sv',
                        label: t('mainMenu.customerSurveys'),
                        icon: 'face-smile',
                        type: "route",
                        link: 'customer-survey.index'
                    },
                    /*Customers*/
                    {
                        id: 'cc-customers',
                        label: t('mainMenu.customers'),
                        icon: 'handshake',
                        type: "route",
                        link: 'customer.index'
                    },
                    /*Analytics*/
                    {
                        id: 'cc-analytics',
                        label: t('mainMenu.customerComplaintAnalytics'),
                        icon: 'arrow-trend-up',
                        type: "route",
                        link: 'customer-complaint-analytics.index'
                    }
                ]
            },
            /*CAPA System*/
            {
                id: 'capa',
                label: t('mainMenu.capaSystem'),
                icon: 'highlighter',
                type: "dropdown",
                links: [
                    /*Problems*/
                    {
                        id: 'capa-pr',
                        label: t('mainMenu.problems'),
                        icon: 'bug',
                        type: "route",
                        link: 'problem.index'
                    },
                    /*CAPA Records*/
                    {
                        id: 'capa-ac',
                        label: t('mainMenu.capaRecords'),
                        icon: 'list-check',
                        type: "route",
                        link: 'capa.index'
                    }
                ]
            },
            /*Production Management*/
            {
                id: 'pr',
                label: t('mainMenu.productionManagement'),
                icon: 'shapes',
                type: "dropdown",
                links: [
                    /*Products*/
                    {
                        id: 'pr-pr',
                        label: t('mainMenu.products'),
                        icon: 'boxes',
                        type: "route",
                        link: 'product.index'
                    },
                    /*Raw Materials*/
                    {
                        id: 'pr-rm',
                        label: t('mainMenu.rawMaterials'),
                        icon: 'droplet',
                        type: "route",
                        link: 'raw-material.index'
                    },
                    /*Consumables Materials*/
                    {
                        id: 'pr-cm',
                        label: t('mainMenu.consumableMaterials'),
                        icon: 'diagram-predecessor',
                        type: "route",
                        link: 'consumable-material.index'
                    },
                    /*Product Trees*/
                    {
                        id: 'pr-pt',
                        label: t('mainMenu.productTrees'),
                        icon: 'code-pull-request',
                        type: "route",
                        link: 'product-tree.index'
                    }
                ]
            },
            /*Documentation Management*/
            {
                id: 'dc',
                label: t('mainMenu.documentation'),
                icon: 'file-lines',
                type: "dropdown",
                links: [
                    /*Documents*/
                    {
                        id: 'dc-dl',
                        label: t('mainMenu.documents'),
                        icon: 'folder-tree',
                        type: "route",
                        link: 'document.index'
                    },
                    /*Organizational knowledge and lessons learned (ISO 9001 7.1.6)*/
                    {
                        id: 'dc-kn',
                        label: t('mainMenu.knowledge'),
                        icon: 'book-open',
                        type: "route",
                        link: 'knowledge.index'
                    },
                    /*Revision Requests*/
                    {
                        id: 'dc-rr',
                        label: t('mainMenu.requestsOfTheRevision'),
                        icon: 'file-import',
                        type: "route",
                        link: 'document-revision-request.index'
                    },
                    /*Distribution Points*/
                    {
                        id: 'dc-dp',
                        label: t('mainMenu.distributionPoints'),
                        icon: 'location-dot',
                        type: "route",
                        link: 'distribution-point.index'
                    },
                    /*Actions*/
                    {
                        id: 'dc-ac',
                        label: t('mainMenu.actions'),
                        icon: 'arrow-right-arrow-left',
                        type: "route",
                        link: 'document-action.index'
                    }
                ]
            },
            /*Measurement Devices Management*/
            {
                id: 'md',
                label: t('mainMenu.measurementDeviceManagement'),
                icon: 'pen-ruler',
                type: "dropdown",
                links: [
                    /*Devices*/
                    {
                        id: 'md-mdl',
                        label: t('mainMenu.measurementDevices'),
                        icon: 'ruler-combined',
                        type: "route",
                        link: 'measurement-device.index'
                    },
                    /*Calibration Orders*/
                    {
                        id: 'md-ct',
                        label: t('mainMenu.calibrationTasks'),
                        icon: 'clipboard-check',
                        type: "route",
                        link: 'measurement-device-calibration.index'
                    },
                    /*Measurement system analysis*/
                    {
                        id: 'md-msa',
                        label: t('mainMenu.msa'),
                        icon: 'ruler-combined',
                        type: "route",
                        link: 'msa-study.index'
                    },
                    /*Calibration Firms*/
                    {
                        id: 'md-cf',
                        label: t('mainMenu.calibrationFirms'),
                        icon: 'building',
                        type: "route",
                        link: 'calibration-firm.index'
                    },
                    /*Calibration Technicians*/
                    {
                        id: 'md-cp',
                        label: t('mainMenu.calibrationTechnicians'),
                        icon: 'user-gear',
                        type: "route",
                        link: 'calibration-technician.index'
                    }
                ]
            },
            /*Certification Management*/
            {
                id: 'cr',
                label: t('mainMenu.certification'),
                icon: 'certificate',
                type: "dropdown",
                links: [
                    /*Audits*/
                    {
                        id: 'cr-au',
                        label: t('mainMenu.audits'),
                        icon: 'eye',
                        type: "route",
                        link: 'audit.index'
                    },
                    /*Internal Auditors*/
                    {
                        id: 'cr-ia',
                        label: t('mainMenu.internalAuditors'),
                        icon: 'user-group',
                        type: "route",
                        link: 'internal-auditor.index'
                    },
                    /*Checklist Templates*/
                    {
                        id: 'cr-ct',
                        label: t('mainMenu.checklistTemplates'),
                        icon: 'list-check',
                        type: "route",
                        link: 'audit-checklist-template.index'
                    },
                    /*Audit Types*/
                    {
                        id: 'cr-at',
                        label: t('mainMenu.auditTypes'),
                        icon: 'sitemap',
                        type: "route",
                        link: 'audit-type.index'
                    },
                    /*Audit Scopes*/
                    {
                        id: 'cr-as',
                        label: t('mainMenu.auditScopes'),
                        icon: 'diagram-project',
                        type: "route",
                        link: 'audit-scope.index'
                    },
                    /*Certificates*/
                    {
                        id: 'cr-cr',
                        label: t('mainMenu.certificates'),
                        icon: 'award',
                        type: "route",
                        link: 'certificate.index'
                    },
                    /*Standards*/
                    {
                        id: 'cr-st',
                        label: t('mainMenu.standards'),
                        icon: 'rectangle-list',
                        type: "route",
                        link: 'standard.index'
                    },
                ]
            },
            /*Continues Improvement Works*/
            {
                id: 'ci',
                label: t('mainMenu.continuesImprovement'),
                icon: 'bolt',
                type: "dropdown",
                links: [
                    /*Dashboard*/
                    {
                        id: 'ci-dashboard',
                        label: t('mainMenu.continuesImprovementDashboard'),
                        icon: 'gauge-high',
                        type: "route",
                        link: 'continuous-improvement.index'
                    },
                    /*Kaizen Suggestions*/
                    {
                        id: 'ci-kaizen',
                        label: t('mainMenu.kaizenSuggestions'),
                        icon: 'lightbulb',
                        type: "route",
                        link: 'kaizen-suggestion.index'
                    },
                    /*5S Audits*/
                    {
                        id: 'ci-5s',
                        label: t('mainMenu.fiveSAudits'),
                        icon: 'broom',
                        type: "route",
                        link: 'five-s-audit.index'
                    },
                    /*Gemba Walks*/
                    {
                        id: 'ci-gemba',
                        label: t('mainMenu.gembaWalks'),
                        icon: 'person-walking',
                        type: "route",
                        link: 'gemba-walk.index'
                    },
                    /*Kaizen Categories*/
                    {
                        id: 'ci-category',
                        label: t('mainMenu.kaizenCategories'),
                        icon: 'tags',
                        type: "route",
                        link: 'kaizen-category.index'
                    }
                ]
            },
            /*Production quality*/
            {
                id: 'pq',
                label: t('mainMenu.productionQuality'),
                icon: 'vial',
                type: "dropdown",
                links: [
                    {
                        id: 'pq-forms',
                        label: t('mainMenu.qualityForms'),
                        icon: 'clipboard-check',
                        type: "route",
                        link: 'quality-form.index'
                    },
                    {
                        id: 'pq-points',
                        label: t('mainMenu.qualityPoints'),
                        icon: 'location-dot',
                        type: "route",
                        link: 'quality-point.index'
                    },
                    {
                        id: 'pq-measurements',
                        label: t('mainMenu.qualityMeasurements'),
                        icon: 'list-check',
                        type: "route",
                        link: 'quality-measurement.index'
                    },
                    /*SPC: control charts and capability*/
                    {
                        id: 'pq-spc',
                        label: t('mainMenu.spc'),
                        icon: 'chart-line',
                        type: "route",
                        link: 'quality-spc.index',
                        permission: 'quality-measurement.view'
                    },
                    /*Lot traceability*/
                    {
                        id: 'pq-lots',
                        label: t('mainMenu.productionLots'),
                        icon: 'barcode',
                        type: "route",
                        link: 'production-lot.index'
                    },
                    {
                        id: 'pq-terminal',
                        label: t('mainMenu.qualityTerminal'),
                        icon: 'tablet-screen-button',
                        type: "route",
                        link: 'terminal.index',
                        permission: 'quality-point.view'
                    }
                ]
            },
            /*Notifications*/
            {
                id: 'nt',
                label: t('mainMenu.notifications'),
                icon: 'bell',
                type: "dropdown",
                links: [
                    /*Inbox*/
                    {
                        id: 'nt-inbox',
                        label: t('mainMenu.notificationInbox'),
                        icon: 'inbox',
                        type: "route",
                        link: 'notification.index',
                        public: true
                    },
                    /*Sent*/
                    {
                        id: 'nt-sent',
                        label: t('mainMenu.notificationSent'),
                        icon: 'paper-plane',
                        type: "route",
                        link: 'notification.sent.index',
                        permission: 'notification.create'
                    },
                    /*Center*/
                    {
                        id: 'nt-center',
                        label: t('mainMenu.notificationCenter'),
                        icon: 'tower-broadcast',
                        type: "route",
                        link: 'notification.center.index',
                        permission: 'notification-center.view'
                    }
                ]
            }
        ], permissionNames);
    });


    return {links}

};
