<template>
    <div class="chatbox-root">
        <VoiceOutput ref="voiceOutputRef" />

        <!-- Bubble area -->
        <div class="chat-bubbles-area" ref="bubblesRef">
            <div
                v-for="(msg, index) in messages"
                :key="index"
                class="bubble"
                :class="msg.sender === 'user'
                    ? 'bubble-user'
                    : 'bubble-assistant'"
            >
                <p>{{ msg.content }}</p>
            </div>

            <div
                v-if="isLoading"
                class="bubble bubble-assistant bubble-loading"
            >
                <span class="loading-dot"></span>
                <span class="loading-dot"></span>
                <span class="loading-dot"></span>
            </div>
        </div>

        <!-- Input -->
        <div class="chat-input-bar">

            <div
                v-if="limitReached"
                class="limit-notice"
            >
                Batas pesan harian tercapai. Silakan kembali besok.
            </div>

            <div
                v-else
                class="input-inner"
            >

                <div class="input-actions-left">

                    <button
                        class="input-tool-btn"
                        type="button"
                        disabled
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <rect
                                x="3"
                                y="3"
                                width="18"
                                height="18"
                                rx="3"
                            />
                            <circle
                                cx="8.5"
                                cy="8.5"
                                r="1.5"
                            />
                            <path d="M21 15l-5-5L5 21"/>
                        </svg>
                    </button>

                    <button
                        class="input-tool-btn"
                        type="button"
                        disabled
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path d="M12 14a3 3 0 0 0 3-3V6a3 3 0 0 0-6 0v5a3 3 0 0 0 3 3z"/>
                            <path d="M19 11a7 7 0 0 1-14 0"/>
                            <line
                                x1="12"
                                y1="18"
                                x2="12"
                                y2="22"
                            />
                            <line
                                x1="8"
                                y1="22"
                                x2="16"
                                y2="22"
                            />
                        </svg>
                    </button>

                </div>

                <textarea
                    ref="inputRef"
                    v-model="inputText"
                    class="chat-input chat-textarea"
                    placeholder="Tanya aku yuk..."
                    rows="1"
                    maxlength="500"
                    @keydown.enter.exact.prevent="sendMessage"
                    @input="autoResize"
                ></textarea>

                <button
                    class="send-btn"
                    :disabled="isLoading || !inputText.trim()"
                    @click="sendMessage"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <line
                            x1="22"
                            y1="2"
                            x2="11"
                            y2="13"
                        />
                        <polygon
                            points="22 2 15 22 11 13 2 9 22 2"
                        />
                    </svg>
                </button>

            </div>

        </div>
    </div>
</template>

<script setup>
import { ref, nextTick, onMounted } from 'vue'
import api from '@/services/api'
import VoiceOutput from '@/components/VoiceOutput.vue'

const bubblesRef = ref(null)
const inputRef = ref(null)

const inputText = ref('')
const isLoading = ref(false)
const limitReached = ref(false)
const conversationId = ref(null)
const voiceOutputRef = ref(null)

const messages = ref([
    {
        sender: 'assistant',
        content:
            "Assalamu'alaikum! Aku Asvia, asisten digital BSI. Ada yang bisa aku bantu hari ini?"
    }
])

onMounted(() => {

    const user = window.BSI_USER ?? {}

    if (!user.isAdmin) {
        if ((user.usageCount ?? 0) >= (user.maxUsage ?? 5)) {
            limitReached.value = true
        }
    }

})

async function sendMessage() {

    const text = inputText.value.trim()

    if (!text || isLoading.value || limitReached.value) {
        return
    }

    messages.value.push({
        sender: 'user',
        content: text
    })

    inputText.value = ''
    resetInputHeight()
    await scrollToBottom()

    isLoading.value = true

    try {

        const { data } = await api.post('/chat', {
            message: text,
            conversation_id: conversationId.value
        })

        conversationId.value = data.conversation_id

        messages.value.push({
            sender: 'assistant',
            content: data.reply
        })

        if (voiceOutputRef.value && data.reply) {
            await voiceOutputRef.value.speak(data.reply)
        }

        const user = window.BSI_USER ?? {}

        if (!user.isAdmin && data.usage_remaining <= 0) {
            limitReached.value = true
        }

    } catch (error) {

        const status = error.response?.status
        const errCode = error.response?.data?.error

        if (status === 429 || errCode === 'limit_reached') {

            limitReached.value = true

            messages.value.push({
                sender: 'assistant',
                content:
                    'Batas pesan harian kamu sudah tercapai. Sampai jumpa besok ya!'
            })

        } else {

            messages.value.push({
                sender: 'assistant',
                content:
                    error.response?.data?.message ??
                    error.response?.data?.error ??
                    'Maaf, terjadi kesalahan. Silakan coba beberapa saat lagi.'
            })

        }

    } finally {

        isLoading.value = false
        await scrollToBottom()

    }

}

function autoResize() {

    const el = inputRef.value

    if (!el) return

    el.style.height = 'auto'
    el.style.height = Math.min(el.scrollHeight, 120) + 'px'

}

function resetInputHeight() {

    if (!inputRef.value) return

    inputRef.value.style.height = 'auto'

}

async function scrollToBottom() {

    await nextTick()

    if (!bubblesRef.value) return

    bubblesRef.value.scrollTop = bubblesRef.value.scrollHeight

}
</script>