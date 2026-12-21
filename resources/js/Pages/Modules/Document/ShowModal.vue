<script setup>
import Modal from "@/Components/Modal/Modal.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import FileInput from "@/Components/Form/FileInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import {router} from "@inertiajs/vue3";
import Alert from "@/Components/Alert/Alert.vue";
import Badge from "@/Components/Badge/Badge.vue";
import List from "@/Components/List/List.vue";
import DocumentAiPanel from "./Components/DocumentAiPanel.vue";
import DocumentAssistantPanel from "./Components/DocumentAssistantPanel.vue";
import DocumentAccessPanel from "./Components/DocumentAccessPanel.vue";

//Store
import {useShowDocument} from "./stores/showDocument";
const showDocument = useShowDocument();

// Multi-lang
import Translates from "./translates"
import {computed, ref} from "vue";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import {useFormat} from "@/Stores/useFormat.js";

const {t, tm} = Translates();
const format = useFormat();

const permissions = computed(() => showDocument.document?.permissions ?? {});
const latestVersion = computed(() => showDocument.document?.latest_version);
const isCancelled = computed(() => !!showDocument.document?.cancelled_at);

const refresh = () => showDocument.getDocument(showDocument.document.id);

const submitForReview = () => {
    router.post(route('document-version.submit', latestVersion.value.id), {}, {onSuccess: refresh});
}

/*Electronic signature: the approval steps carry the user's password when switched on*/
const signaturePassword = ref('');
const signatureError = ref('');
const signed = (data) => permissions.value.requiresSignature ? {...data, password: signaturePassword.value} : data;
const signedOptions = (onSuccess) => ({
    preserveScroll: true,
    onSuccess: () => { signaturePassword.value = ''; signatureError.value = ''; onSuccess(); },
    onError: (errors) => { signatureError.value = errors.password ?? Object.values(errors)[0] ?? ''; },
});

const approveReview = () => {
    router.post(route('document-version.review', latestVersion.value.id), signed({approved: true}), signedOptions(refresh));
}

const approveAndPublish = () => {
    router.post(route('document-version.approve', latestVersion.value.id), signed({}), signedOptions(refresh));
}

const acknowledge = () => {
    router.post(route('document-version.acknowledge', latestVersion.value.id), {}, {onSuccess: refresh});
}

const showRejectForm = ref(false);
const rejectReason = ref('');
const confirmReject = () => {
    router.post(route('document-version.reject', latestVersion.value.id), signed({reason: rejectReason.value}), signedOptions(() => {
        showRejectForm.value = false;
        rejectReason.value = '';
        refresh();
    }));
}

/*Revision Requests*/
const showRevisionRequestForm = ref(false);
const revisionRequestReason = ref('');
const submitRevisionRequest = () => {
    router.post(route('document-revision-request.store', showDocument.document.id), {reason: revisionRequestReason.value}, {
        onSuccess: () => {
            showRevisionRequestForm.value = false;
            revisionRequestReason.value = '';
            refresh();
        }
    });
}

const acceptRevisionRequest = (request) => {
    router.post(route('document-revision-request.accept', request.id), {}, {onSuccess: refresh});
}

/*Accepting a revision request is immediate and hard to undo, so both the tap and the full-swipe path route through this confirmation instead of calling acceptRevisionRequest directly.*/
const showAcceptConfirm = ref(false);
const acceptConfirmRequestId = ref(null);
const requestToAccept = computed(() => showDocument.document?.revision_requests?.find(r => r.id === acceptConfirmRequestId.value));
const requestAcceptConfirmation = (request) => {
    acceptConfirmRequestId.value = request.id;
    showAcceptConfirm.value = true;
}
const cancelAcceptConfirmation = () => {
    showAcceptConfirm.value = false;
    acceptConfirmRequestId.value = null;
}
const confirmAcceptRevisionRequest = () => {
    if (requestToAccept.value) acceptRevisionRequest(requestToAccept.value);
    showAcceptConfirm.value = false;
    acceptConfirmRequestId.value = null;
}

const rejectingRequestId = ref(null);
const rejectRequestNote = ref('');
const confirmRejectRevisionRequest = (request) => {
    router.post(route('document-revision-request.reject', request.id), {note: rejectRequestNote.value}, {
        onSuccess: () => {
            rejectingRequestId.value = null;
            rejectRequestNote.value = '';
            refresh();
        }
    });
}

/*New Revision (Version) Upload*/
const showNewVersionForm = ref(false);
const newVersionFile = ref(null);
const newVersionReason = ref('');
const newVersionDetail = ref('');
const fulfillingRequestId = ref(null);

const openNewVersionForm = (request = null) => {
    fulfillingRequestId.value = request?.id ?? null;
    showNewVersionForm.value = true;
}

const handleNewVersionFileChange = (files) => {
    newVersionFile.value = files?.[0] || null;
}

const submitNewVersion = () => {
    router.post(route('document-version.store', showDocument.document.id), {
        file: newVersionFile.value,
        revision_reason: newVersionReason.value,
        revision_detail: newVersionDetail.value,
        revision_request_id: fulfillingRequestId.value,
    }, {
        forceFormData: true,
        onSuccess: () => {
            showNewVersionForm.value = false;
            newVersionFile.value = null;
            newVersionReason.value = '';
            newVersionDetail.value = '';
            fulfillingRequestId.value = null;
            refresh();
        }
    });
}

/*Cancellation / Supersession*/
const showCancelForm = ref(false);
const cancelReason = ref('');
const supersededByDocumentId = ref(null);
const confirmCancel = () => {
    router.post(route('document.cancel', showDocument.document.id), {
        reason: cancelReason.value,
        superseded_by_document_id: supersededByDocumentId.value,
    }, {
        onSuccess: () => {
            showCancelForm.value = false;
            cancelReason.value = '';
            supersededByDocumentId.value = null;
            refresh();
        }
    });
}

/*A full (over-)swipe commits the row's primary action instead of just revealing the buttons.*/
const handleRevisionRequestFullSwipe = (request) => {
    if (permissions.value.canResolveRevisionRequest && request.status === 'pending') {
        requestAcceptConfirmation(request);
    } else if (permissions.value.canSubmitNewVersion && request.status === 'accepted') {
        openNewVersionForm(request);
    }
}

const revisionRequestStatusColor = (status) => ({
    pending: 'orange',
    accepted: 'green',
    rejected: 'red',
    completed: 'neutral',
}[status] ?? 'neutral')

const versionStatusColor = (status) => ({
    draft: 'neutral',
    in_review: 'orange',
    pending_approval: 'orange',
    approved: 'green',
    rejected: 'red',
    obsolete: 'neutral',
}[status] ?? 'neutral')

const iconFor = (url) => {
    const ext = (url ?? '').split('?')[0].split('.').pop().toLowerCase()
    return ext === 'pdf' ? 'fa-file-pdf' : ['doc', 'docx'].includes(ext) ? 'fa-file-word' : ['xls', 'xlsx'].includes(ext) ? 'fa-file-excel' : 'fa-file'
}
const documentIcon = computed(() => iconFor(showDocument.document?.file_info?.name ?? showDocument.document?.file))
const openPrint = () => window.open(route('document.print', showDocument.document.id), '_blank')
</script>

<template>
    <Modal
        closeable
        close-button
        v-model="showDocument.showDialog"
        :header="showDocument.document?.name"
        :subHeader="showDocument.document.department?.name + ' / ' +showDocument.document.document_type?.name"
    >
        <template #default>
            <!--Cancellation Banner-->
            <Alert v-if="isCancelled" type="danger" class="mb-3">
                <div class="flex flex-col gap-1 text-sm text-left">
                    <span class="font-bold" v-text="tm('term.cancelled')"></span>
                    <span v-text="showDocument.document.cancellation_reason"></span>
                    <span v-if="showDocument.document.superseded_by_document">
                        <span v-text="tm('term.supersededBy')"></span>:
                        <span v-text="showDocument.document.superseded_by_document.name"></span>
                    </span>
                </div>
            </Alert>

            <!--Creating Info-->
            <div class="flex flex-col gap-2">
                <div class="flex gap-2">
                    <span class="font-bold" v-text="tm('term.createdBy')"></span>
                    <span v-text="showDocument.document?.creator?.name"></span>
                </div>
                <div class="flex gap-2">
                    <span class="font-bold" v-text="tm('term.createdAt')"></span>
                    <span v-text="format.dateTime(showDocument.document?.created_at)"></span>
                </div>
                <div v-if="latestVersion" class="flex gap-2 items-center">
                    <span class="font-bold" v-text="tm('term.versionStatus')"></span>
                    <Badge :color="versionStatusColor(latestVersion.status)">{{ latestVersion.status_label }}</Badge>
                </div>
                <div v-if="showDocument.document?.tags?.length" class="flex gap-2 items-center">
                    <span class="font-bold" v-text="tm('term.tags')"></span>
                    <div class="flex flex-wrap gap-1">
                        <span v-for="tag in showDocument.document.tags" :key="tag.id" v-text="tag.name"
                              class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-xs"/>
                    </div>
                </div>
            </div>

            <!--Workflow Actions-->
            <div v-if="latestVersion && (permissions.canSubmitForReview || permissions.canReview || permissions.canApprove || permissions.canReject || permissions.canAcknowledge || permissions.canManageAuthorities)"
                 class="flex flex-col gap-2 mt-4 pt-3 border-t border-slate-200 dark:border-slate-700">
                <h5 class="text-xs font-semibold uppercase tracking-wide text-slate-400" v-text="tm('term.workflowActions')"></h5>
                <div class="flex flex-wrap gap-2">
                    <SimpleButton v-if="permissions.canSubmitForReview" :label="tm('action.submitForReview')" color="blue" size="slim" @click="submitForReview"/>
                    <SimpleButton v-if="permissions.canReview" :label="tm('action.approveReview')" color="green" size="slim" @click="approveReview"/>
                    <SimpleButton v-if="permissions.canApprove" :label="tm('action.approveAndPublish')" color="green" size="slim" @click="approveAndPublish"/>
                    <SimpleButton v-if="permissions.canReject" :label="tm('action.reject')" color="red" size="slim" @click="showRejectForm = !showRejectForm"/>
                    <SimpleButton v-if="permissions.canAcknowledge" :label="tm('action.acknowledge')" color="blue" size="slim" @click="acknowledge"/>
                    <SimpleButton v-if="permissions.canManageAuthorities" type="route" size="slim" :link="route('document-type-authority.index', showDocument.document.document_type?.id)" color="neutral">
                        <span v-text="tm('action.manageAuthorities')"/>
                    </SimpleButton>
                </div>

                <div v-if="showRejectForm" class="flex flex-col gap-2">
                    <TextAreaInput v-model="rejectReason"/>
                    <SimpleButton :label="tm('action.confirmReject')" color="red" size="slim" @click="confirmReject" :disabled="!rejectReason"/>
                </div>

                <!--Electronic signature-->
                <div v-if="permissions.requiresSignature && (permissions.canReview || permissions.canApprove || permissions.canReject)"
                     class="flex flex-col gap-1 rounded-lg bg-slate-50 dark:bg-slate-900/40 p-2">
                    <label class="text-xs text-slate-500 flex items-center gap-1">
                        <font-awesome-icon icon="signature"/>{{ t('show.signatureNote') }}
                    </label>
                    <input v-model="signaturePassword" type="password" autocomplete="current-password"
                           class="h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"/>
                    <p v-if="signatureError" class="text-xs text-red-600" v-text="signatureError"></p>
                </div>
            </div>

            <!--AI review: scorecard, the system's decision and why-->
            <DocumentAiPanel v-if="showDocument.document.ai" :ai="showDocument.document.ai" @refresh="refresh"/>
            <DocumentAssistantPanel v-if="showDocument.document.ai" :ai="showDocument.document.ai" @refresh="refresh"/>

            <!--Who can see and edit this document-->
            <DocumentAccessPanel v-if="permissions.canViewAccess" :key="showDocument.document.id" :document-id="showDocument.document.id" :can-manage="permissions.canManageAccess"/>

            <!--Signatures of the latest version-->
            <div v-if="showDocument.document.signatures?.length" class="flex flex-col gap-1 mt-4 pt-3 border-t border-slate-200 dark:border-slate-700">
                <h5 class="text-xs font-semibold uppercase tracking-wide text-slate-400" v-text="t('show.signatures')"></h5>
                <div v-for="sig in showDocument.document.signatures" :key="sig.id" class="flex flex-wrap items-center gap-2 text-sm">
                    <font-awesome-icon :icon="sig.intact ? 'signature' : 'triangle-exclamation'" :class="sig.intact ? 'text-emerald-600' : 'text-red-600'"/>
                    <span class="font-semibold" v-text="sig.signer"></span>
                    <span v-text="sig.meaning"></span>
                    <span class="text-slate-400" v-text="format.dateTime(sig.signed_at)"></span>
                    <span v-if="!sig.intact" class="text-xs text-red-600">{{ t('show.notIntact') }}</span>
                    <span v-if="sig.note" class="text-xs text-slate-500 w-full pl-6" v-text="sig.note"></span>
                </div>
            </div>

            <!--Lifecycle Actions: revision request / new revision / cancel-->
            <div v-if="!isCancelled && (permissions.canRequestRevision || permissions.canSubmitNewVersion || permissions.canCancel)"
                 class="flex flex-col gap-2 mt-4 pt-3 border-t border-slate-200 dark:border-slate-700">
                <h5 class="text-xs font-semibold uppercase tracking-wide text-slate-400" v-text="tm('term.lifecycleActions')"></h5>
                <div class="flex flex-wrap gap-2">
                    <SimpleButton v-if="permissions.canRequestRevision" :label="tm('action.requestRevision')" color="neutral" size="slim" @click="showRevisionRequestForm = !showRevisionRequestForm"/>
                    <SimpleButton v-if="permissions.canSubmitNewVersion" :label="tm('action.uploadNewRevision')" color="blue" size="slim" @click="openNewVersionForm()"/>
                    <SimpleButton v-if="permissions.canCancel" :label="tm('action.cancelDocument')" color="red" size="slim" @click="showCancelForm = !showCancelForm"/>
                </div>

                <!--Revision Request Form-->
                <div v-if="showRevisionRequestForm" class="flex flex-col gap-2">
                    <TextAreaInput v-model="revisionRequestReason" :placeholder="tm('term.revisionRequestReason')"/>
                    <SimpleButton :label="tm('action.submitRevisionRequest')" color="neutral" size="slim" @click="submitRevisionRequest" :disabled="!revisionRequestReason"/>
                </div>

                <!--New Version Upload Form-->
                <div v-if="showNewVersionForm" class="flex flex-col gap-2">
                    <FileInput @change="handleNewVersionFileChange"/>
                    <TextAreaInput v-model="newVersionReason" :placeholder="tm('term.revisionReason')"/>
                    <TextAreaInput v-model="newVersionDetail" :placeholder="tm('term.revisionDetail')"/>
                    <SimpleButton :label="tm('action.submitNewVersion')" color="blue" size="slim" @click="submitNewVersion"/>
                </div>

                <!--Cancel Form-->
                <div v-if="showCancelForm" class="flex flex-col gap-2">
                    <TextAreaInput v-model="cancelReason" :placeholder="tm('term.cancellationReason')"/>
                    <SelectInput v-model="supersededByDocumentId" :options="showDocument.document.other_documents ?? []" searchable optionLabel="name" :selectText="tm('term.supersededByOptional')"/>
                    <SimpleButton :label="tm('action.confirmCancel')" color="red" size="slim" @click="confirmCancel" :disabled="!cancelReason"/>
                </div>
            </div>

            <!--Revision Requests-->
            <div v-if="showDocument.document?.revision_requests" class="mt-4 pt-3 border-t border-slate-200 dark:border-slate-700">
                <h5 class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2" v-text="tm('term.revisionRequests')"></h5>
                <List :items="showDocument.document.revision_requests" :actions-width="112"
                      @full-swipe="handleRevisionRequestFullSwipe">
                    <template #default="{item: request}">
                        <div class="flex flex-col gap-1 p-3 text-sm">
                            <div class="flex justify-between items-center gap-2">
                                <span class="font-medium" v-text="request.requested_by?.name"></span>
                                <Badge :color="revisionRequestStatusColor(request.status)">{{ tm('term.revisionRequestStatus.' + request.status) }}</Badge>
                            </div>
                            <span v-text="request.reason"></span>
                            <span v-if="request.resolution_note" class="italic text-slate-500" v-text="request.resolution_note"></span>

                            <div v-if="rejectingRequestId === request.id" class="flex flex-col gap-2 mt-1" @click.stop>
                                <TextAreaInput v-model="rejectRequestNote"/>
                                <SimpleButton :label="tm('action.confirmReject')" color="red" size="slim" @click="confirmRejectRevisionRequest(request)" :disabled="!rejectRequestNote"/>
                            </div>
                        </div>
                    </template>
                    <template v-if="permissions.canResolveRevisionRequest || permissions.canSubmitNewVersion" #actions="{item: request, close}">
                        <template v-if="permissions.canResolveRevisionRequest && request.status === 'pending'">
                            <button type="button" class="flex-1 flex items-center justify-center bg-green-600 hover:bg-green-500 text-green-50 text-xs font-medium"
                                    @click="requestAcceptConfirmation(request); close()" v-text="tm('action.accept')"></button>
                            <button type="button" class="flex-1 flex items-center justify-center bg-rose-600 hover:bg-red-500 text-rose-50 text-xs font-medium"
                                    @click="rejectingRequestId = request.id; close()" v-text="tm('action.reject')"></button>
                        </template>
                        <button v-else-if="permissions.canSubmitNewVersion && request.status === 'accepted'" type="button"
                                class="flex-1 flex items-center justify-center bg-sky-600 hover:bg-sky-500 text-sky-50 text-xs font-medium"
                                @click="openNewVersionForm(request); close()" v-text="tm('action.fulfillRevisionRequest')"></button>
                    </template>
                </List>
            </div>

            <!--Revisions-->
            <div class="mt-4 pt-3 border-t border-slate-200 dark:border-slate-700">
                <h5 class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2" v-text="tm('term.revisions')"></h5>
                <List :items="showDocument.document.revisions ?? []" :swipeable="false">
                    <template #default="{item: revision}">
                        <div class="flex flex-col gap-1 p-3 text-sm">
                        <div class="flex justify-between items-center gap-2">
                            <span class="font-medium" v-text="t('term.revisionNumber', [revision.version])"></span>
                            <div class="flex items-center gap-2">
                                <span v-if="revision.ai_decision === 'auto_approved'" class="rounded bg-emerald-100 px-1.5 py-0.5 text-xs text-emerald-800" :title="t('show.aiApprovedTitle')">{{ t('show.aiApproved') }}</span>
                                <span v-else-if="revision.ai_decision === 'ai_revoked'" class="rounded bg-amber-100 px-1.5 py-0.5 text-xs text-amber-800" :title="t('show.aiRevokedTitle')">{{ t('show.aiRevoked') }}</span>
                                <span v-if="revision.ai_origin" class="rounded bg-violet-100 px-1.5 py-0.5 text-xs text-violet-800" :title="t(revision.ai_origin === 'authored' ? 'show.aiAuthoredTitle' : 'show.aiCorrectedTitle')">{{ t('show.aiAssisted') }}</span>
                                <a v-if="revision.file" :href="revision.file + '&mode=view'" target="_blank" class="text-sky-600 hover:text-sky-800" :title="t('show.revisionFile')">
                                    <font-awesome-icon :icon="iconFor(revision.file_name)"/>
                                </a>
                                <Badge :color="versionStatusColor(revision.status)">{{ revision.status_label }}</Badge>
                                <span v-if="revision.retention_until" class="text-xs text-slate-400" :title="t('show.retentionEnd')">{{ t('show.retention') }}: {{ format.date(revision.retention_until) }}</span>
                                <span class="text-slate-500" v-text="format.dateTime(revision.created_at)"></span>
                            </div>
                        </div>
                        <p v-if="revision.ai_change_summary" class="whitespace-pre-line rounded bg-slate-50 p-2 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300"><strong>{{ t('show.changeSummary') }}:</strong> {{ revision.ai_change_summary }}</p>
                        </div>
                    </template>
                </List>
            </div>
        </template>

        <template #footer>
            <!--Download: the approved revision's file; the pending one for its authors and approvers-->
            <div class="flex flex-wrap gap-2">
                <SimpleButton v-if="showDocument.document.pending_file" :link="showDocument.document.pending_file" type="external" color="orange" download>
                    <div class="flex gap-2 items-center">
                        <font-awesome-icon :icon="iconFor(showDocument.document.pending_file_name)"/>
                        <span v-text="t('show.pendingFile')"></span>
                    </div>
                </SimpleButton>
                <SimpleButton v-if="permissions.canPrint" color="neutral" @click="openPrint">
                    <div class="flex gap-2 items-center">
                        <font-awesome-icon icon="print"/>
                        <span v-text="t('show.print')"></span>
                    </div>
                </SimpleButton>
                <SimpleButton v-if="showDocument.document.file" :link="showDocument.document.file" type="external" download>
                    <div class="flex gap-2 items-center">
                        <font-awesome-icon :icon="documentIcon"/>
                        <span v-text="$t('term.download')"></span>
                    </div>
                </SimpleButton>
            </div>
        </template>
    </Modal>

    <!--Accept Revision Request Confirmation: guards both the tap and the full-swipe-commit gesture-->
    <Modal
        closeable
        v-model="showAcceptConfirm"
        :header="tm('message.confirm.acceptRevisionRequestTitle')"
        max-width="sm"
        position="center"
        @closed="cancelAcceptConfirmation"
    >
        <p v-text="tm('message.confirm.acceptRevisionRequestMessage')" class="text-sm"></p>
        <template #footer>
            <SimpleButton :label="$t('action.cancel')" color="neutral" @click="cancelAcceptConfirmation"/>
            <SimpleButton :label="tm('action.accept')" color="green" @click="confirmAcceptRevisionRequest"/>
        </template>
    </Modal>
</template>
