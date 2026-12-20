import {ref} from "vue"
// Multi-lang
import Translates from "../translates"

export default function (){

    const {t, tm} = Translates();

    const links = ref([
        {
            id: "gb",
            items: [
                {
                    'id': 'gb-general',
                    'label': tm('term.generalSettings'),
                    type: "link",
                    link: 'document-setting.index'
                },
                {
                    'id': 'gb-type',
                    'label': tm('term.type'),
                    type: "link",
                    link: 'document-type.index'
                },
                {
                    'id': 'gb-distribution-point',
                    'label': tm('term.distributionPoints'),
                    type: "link",
                    link: 'distribution-point.index'
                },
                {
                    'id': 'gb-tags',
                    'label': tm('term.tags'),
                    type: "link",
                    link: 'document-tag-setting.index'
                },
                {
                    'id': 'gb-retention',
                    'label': 'Saklama Süreleri',
                    type: "link",
                    link: 'document-retention.index'
                },
                {
                    'id': 'gb-criteria',
                    'label': 'Kalite Kriterleri',
                    type: "link",
                    link: 'document-criteria.index'
                },
                {
                    'id': 'gb-approval-rules',
                    'label': 'Otomatik Onay Kuralları',
                    type: "link",
                    link: 'document-approval-rule.index'
                },
            ]
        },

    ])

    return {
        links
    }
}
