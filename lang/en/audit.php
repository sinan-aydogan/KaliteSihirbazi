<?php

return [
    'events' => [
        'created' => 'Created',
        'updated' => 'Updated',
        'deleted' => 'Deleted',
        'trashed' => 'Deleted',
        'restored' => 'Restored',
        'roles_updated' => 'Roles changed',
        'permissions_updated' => 'Permissions changed',
        'procedures_updated' => 'Procedures changed',
        'evaluated' => 'Evaluated',
        'draft_published' => 'Agent draft published',
        'privacy_blocked' => 'Blocked by a privacy rule',
        'version_restored' => 'Agent rolled back to an earlier version',
        'ai_run' => 'AI run',
        'ai_applied' => 'Suggestion applied to a form',
        'context_changed' => 'Agent memory/knowledge changed',
        'limit_boosted' => 'Limit raised temporarily',
        'agent_exported' => 'Agent template exported',
        'agent_imported' => 'Agent template imported',
        'document_changed' => 'Agent document changed',
        'ai_analysis' => 'AI analysis run',
        'ai_analysis_deleted' => 'AI analysis deleted',
        'ai_analysis_restored' => 'AI analysis restored',
        'ai_analysis_purged' => 'AI analysis permanently deleted',
    ],
    'system' => 'System',
    'yes' => 'Yes',
    'no' => 'No',
    // Unknown fields fall back to a readable form of the column name
    'fields' => [],
];
