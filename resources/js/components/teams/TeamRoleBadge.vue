<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { teamRoleLabel } from '@/lib/teamRoles';
import type { TeamRole } from '@/types';

defineProps<{
    role: TeamRole;
}>();
</script>

<template>
    <Badge :variant="role === 'member' ? 'secondary' : 'default'">
        {{ teamRoleLabel(role) }}
    </Badge>
</template>
