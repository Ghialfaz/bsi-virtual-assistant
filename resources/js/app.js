import './bootstrap'
import { createApp } from 'vue'
import AvatarViewer from '@/components/AvatarViewer.vue'
import ChatBox from '@/components/ChatBox.vue'
import VoiceInput from '@/components/VoiceInput.vue'
const components = {
    '#avatar-viewer': AvatarViewer,
    '#chat-box': ChatBox,
    '#voice-input': VoiceInput,
}
Object.entries(components).forEach(([selector, Component]) => {
    const el = document.querySelector(selector)
    if (el) createApp(Component).mount(el)
})
const chatInput = document.getElementById('chatInput')
const sendBtn = document.getElementById('sendBtn')
const chatBubblesArea = document.getElementById('chatBubblesArea')
function scrollChatToBottom() {
    if (!chatBubblesArea) return
    chatBubblesArea.scrollTop = chatBubblesArea.scrollHeight
}
function resetInputScroll() {
    if (!chatInput) return
    chatInput.scrollTop = 0
}
function sendMessage() {
    if (!chatInput) return
    const message = chatInput.value.trim()
    if (!message) return
    console.log(message)
    chatInput.value = ''
    resetInputScroll()
    scrollChatToBottom()
}
if (chatInput) {
    chatInput.addEventListener('input', () => {
        chatInput.scrollTop = chatInput.scrollHeight
    })
    chatInput.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault()
            sendMessage()
        }
    })
}
if (sendBtn) {
    sendBtn.addEventListener('click', sendMessage)
}