<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { computed, nextTick, onMounted, ref, watch } from 'vue';

const props = defineProps({
    conversations: {
        type: Array,
        default: () => [],
    },
    activeConversationId: {
        type: String,
        default: null,
    },
    messages: {
        type: Array,
        default: () => [],
    },
});

const conversations = ref([...props.conversations]);
const messages = ref([...props.messages]);
const activeConversationId = ref(props.activeConversationId);
const draft = ref('');
const isSending = ref(false);
const errorMessage = ref('');
const messagesContainer = ref(null);

const canSend = computed(() => !isSending.value && draft.value.trim().length > 0);

const activeConversationTitle = computed(() => {
    const activeConversation = conversations.value.find(
        (conversation) => conversation.id === activeConversationId.value,
    );

    return activeConversation?.title ?? 'New Chat';
});

watch(
    () => props.conversations,
    (value) => {
        conversations.value = [...value];
    },
    { deep: true },
);

watch(
    () => props.messages,
    (value) => {
        messages.value = [...value];
    },
    { deep: true },
);

watch(
    () => props.activeConversationId,
    (value) => {
        activeConversationId.value = value;
    },
);

const scrollToBottom = async () => {
    await nextTick();

    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
};

onMounted(scrollToBottom);
watch(messages, scrollToBottom, { deep: true });

const formatTime = (timestamp) => {
    if (!timestamp) {
        return '';
    }

    const parsed = new Date(timestamp);

    if (Number.isNaN(parsed.getTime())) {
        return '';
    }

    return new Intl.DateTimeFormat(undefined, {
        hour: 'numeric',
        minute: '2-digit',
    }).format(parsed);
};

const upsertConversation = (conversation) => {
    if (!conversation) {
        return;
    }

    const index = conversations.value.findIndex(
        (item) => item.id === conversation.id,
    );

    if (index === -1) {
        conversations.value.unshift(conversation);
    } else {
        conversations.value[index] = {
            ...conversations.value[index],
            ...conversation,
        };
    }

    conversations.value.sort((left, right) => {
        const leftTime = left.updated_at ? new Date(left.updated_at).getTime() : 0;
        const rightTime = right.updated_at
            ? new Date(right.updated_at).getTime()
            : 0;

        return rightTime - leftTime;
    });
};

const sendMessage = async () => {
    const message = draft.value.trim();

    if (!message || isSending.value) {
        return;
    }

    errorMessage.value = '';
    draft.value = '';

    const temporaryId = `temp-user-${Date.now()}`;

    messages.value.push({
        id: temporaryId,
        role: 'user',
        content: message,
        created_at: new Date().toISOString(),
    });

    isSending.value = true;

    try {
        const { data } = await axios.post(route('agent-chat.message'), {
            message,
            conversation_id: activeConversationId.value,
        });

        messages.value.push(data.assistant_message);

        if (data.conversation) {
            activeConversationId.value = data.conversation.id;
            upsertConversation(data.conversation);

            window.history.replaceState(
                {},
                '',
                route('agent-chat.index', {
                    conversation: data.conversation.id,
                }),
            );
        }
    } catch (error) {
        messages.value = messages.value.filter((item) => item.id !== temporaryId);
        errorMessage.value =
            error?.response?.data?.message ??
            'Unable to send your message right now.';
    } finally {
        isSending.value = false;
    }
};
</script>

<template>
    <Head title="Car Informer" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Car Informer
                </h2>

                <Link
                    :href="route('agent-chat.index')"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50"
                >
                    New Chat
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid gap-5 lg:grid-cols-[18rem,1fr]">
                    <section
                        class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                    >
                        <div
                            class="border-b border-gray-200 px-4 py-3 text-sm font-semibold text-gray-700"
                        >
                            Conversations
                        </div>

                        <div
                            v-if="conversations.length === 0"
                            class="px-4 py-6 text-sm text-gray-500"
                        >
                            Start a chat to create your first conversation.
                        </div>

                        <div v-else class="max-h-[36rem] overflow-y-auto p-2">
                            <Link
                                v-for="conversation in conversations"
                                :key="conversation.id"
                                :href="
                                    route('agent-chat.index', {
                                        conversation: conversation.id,
                                    })
                                "
                                class="mb-2 block rounded-md border px-3 py-2 text-sm transition"
                                :class="
                                    conversation.id === activeConversationId
                                        ? 'border-indigo-300 bg-indigo-50 text-indigo-700'
                                        : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300 hover:bg-gray-50'
                                "
                            >
                                <p class="truncate font-medium">
                                    {{ conversation.title }}
                                </p>
                                <p
                                    class="mt-1 text-xs text-gray-500"
                                    v-if="conversation.updated_at"
                                >
                                    {{ formatTime(conversation.updated_at) }}
                                </p>
                            </Link>
                        </div>
                    </section>

                    <section
                        class="flex min-h-[36rem] flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                    >
                        <div
                            class="border-b border-gray-200 px-5 py-4 text-sm font-semibold text-gray-700"
                        >
                            {{ activeConversationTitle }}
                        </div>

                        <div
                            ref="messagesContainer"
                            class="flex-1 space-y-4 overflow-y-auto bg-gray-50 px-5 py-5"
                        >
                            <div
                                v-if="messages.length === 0"
                                class="rounded-md border border-dashed border-gray-300 bg-white px-4 py-8 text-center text-sm text-gray-500"
                            >
                                Ask about cars in your inventory to begin this conversation.
                            </div>

                            <div
                                v-for="message in messages"
                                :key="message.id"
                                class="flex"
                                :class="
                                    message.role === 'user'
                                        ? 'justify-end'
                                        : 'justify-start'
                                "
                            >
                                <div
                                    class="max-w-[85%] rounded-2xl px-4 py-3 shadow-sm md:max-w-[70%]"
                                    :class="
                                        message.role === 'user'
                                            ? 'bg-indigo-600 text-white'
                                            : 'bg-white text-gray-900'
                                    "
                                >
                                    <p class="whitespace-pre-wrap text-sm leading-6">
                                        {{ message.content }}
                                    </p>

                                    <p
                                        class="mt-2 text-xs"
                                        :class="
                                            message.role === 'user'
                                                ? 'text-indigo-100'
                                                : 'text-gray-400'
                                        "
                                    >
                                        {{ formatTime(message.created_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <form
                            class="border-t border-gray-200 bg-white px-5 py-4"
                            @submit.prevent="sendMessage"
                        >
                            <label
                                for="chat-message"
                                class="mb-2 block text-xs font-medium uppercase tracking-wide text-gray-500"
                            >
                                Message
                            </label>

                            <textarea
                                id="chat-message"
                                v-model="draft"
                                rows="3"
                                class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ask about your cars..."
                                :disabled="isSending"
                                @keydown.enter.exact.prevent="sendMessage"
                            />

                            <p
                                v-if="errorMessage"
                                class="mt-2 text-sm text-red-600"
                            >
                                {{ errorMessage }}
                            </p>

                            <div class="mt-3 flex justify-end">
                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:bg-indigo-300"
                                    :disabled="!canSend"
                                >
                                    {{ isSending ? 'Sending...' : 'Send' }}
                                </button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
