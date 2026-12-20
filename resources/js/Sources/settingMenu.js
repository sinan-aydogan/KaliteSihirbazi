/* Multi-language */
import { useI18n } from "vue-i18n";
import { computed } from "vue";

export default function () {
    const { t } = useI18n();

    /*Setting Menu Links*/
    const links = computed(() => {
        return [
            {
                id: "gb",
                items: [
                    {
                        id: "gb-gs",
                        label: t("settingMenu.generalSettings"),
                        icon: "landmark",
                        type: "dropdown",
                        link: "global-setting.index",
                    },
                    {
                        id: "gb-ts",
                        label: t("settingMenu.timeSettings"),
                        icon: "clock",
                        type: "dropdown",
                        link: "global-setting.time",
                    },
                ],
            },
            {
                id: "cm",
                items: [
                    {
                        id: "cm-tm",
                        label: t("settingMenu.tagManagement"),
                        icon: "tags",
                        type: "link",
                        link: "tag-type.index",
                    },
                ],
            },
            {
                id: "ai",
                items: [
                    {
                        id: "ai-pr",
                        label: t("settingMenu.aiServices"),
                        icon: "server",
                        type: "link",
                        link: "ai-provider.index",
                    },
                    {
                        id: "ai-ag",
                        label: t("settingMenu.aiAgents"),
                        icon: "robot",
                        type: "link",
                        link: "ai-agent.index",
                    },
                    {
                        id: "ai-us",
                        label: t("settingMenu.aiUsage"),
                        icon: "chart-line",
                        type: "link",
                        link: "ai-usage.index",
                    },
                    {
                        id: "ai-lm",
                        label: t("settingMenu.aiLimits"),
                        icon: "gauge-high",
                        type: "link",
                        link: "ai-limit.index",
                    },
                    {
                        id: "ai-au",
                        label: t("settingMenu.aiAudit"),
                        icon: "clipboard-list",
                        type: "link",
                        link: "ai-audit.index",
                    },
                ],
            },
            {
                id: "au",
                items: [
                    {
                        id: "au-am",
                        label: t("settingMenu.authorizationManagement"),
                        icon: "shield",
                        type: "dropdown",
                        links: [
                            {
                                id: "au-am-us",
                                label: t("settingMenu.users"),
                                type: "link",
                                link: "user-management.index",
                            },
                            {
                                id: "au-am-r",
                                label: t("settingMenu.roles"),
                                type: "link",
                                link: "role.index",
                            },
                            {
                                id: "au-am-at",
                                label: t("settingMenu.auditTrail"),
                                type: "link",
                                link: "audit-trail.index",
                            },
                        ],
                    },
                ],
            },
        ];
    });

    return { links };
}
