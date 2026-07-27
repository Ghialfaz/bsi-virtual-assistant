<template>
    <div class="voice-output-wrapper"></div>
</template>

<script setup>
import { ref } from 'vue'
import api from '@/services/api.js'

const emit = defineEmits([
    'speaking-start',
    'speaking-end'
])

const isSpeaking = ref(false)

let currentAudio = null
let currentAudioUrl = null


async function speak(text) {

    if (!text) {
        return
    }


    if (isSpeaking.value) {
        stop()
    }


    isSpeaking.value = true


    try {

        const response = await api.post(
            '/tts',
            {
                text
            },
            {
                responseType: 'blob'
            }
        )


        currentAudioUrl =
            URL.createObjectURL(
                response.data
            )


        currentAudio =
            new Audio(
                currentAudioUrl
            )


        currentAudio.onended = () => {

            cleanupAudio()

            isSpeaking.value = false

            emit(
                'speaking-end'
            )


            window.dispatchEvent(
                new CustomEvent(
                    'avatar-speaking-end'
                )
            )

        }


        currentAudio.onerror = () => {

            cleanupAudio()

            isSpeaking.value = false

            emit(
                'speaking-end'
            )


            window.dispatchEvent(
                new CustomEvent(
                    'avatar-speaking-end'
                )
            )

        }


        /*
        |--------------------------------------------------------------------------
        | START SPEAKING
        |--------------------------------------------------------------------------
        */

        emit(
            'speaking-start'
        )


        window.dispatchEvent(
            new CustomEvent(
                'avatar-speaking-start'
            )
        )


        await currentAudio.play()

    } catch (error) {

        cleanupAudio()

        isSpeaking.value = false


        emit(
            'speaking-end'
        )


        window.dispatchEvent(
            new CustomEvent(
                'avatar-speaking-end'
            )
        )

    }

}


function stop() {

    if (currentAudio) {

        currentAudio.pause()

        currentAudio.currentTime = 0

    }


    cleanupAudio()


    isSpeaking.value = false


    emit(
        'speaking-end'
    )


    window.dispatchEvent(
        new CustomEvent(
            'avatar-speaking-end'
        )
    )

}


function cleanupAudio() {

    if (currentAudio) {

        currentAudio.onended = null

        currentAudio.onerror = null

        currentAudio = null

    }


    if (currentAudioUrl) {

        URL.revokeObjectURL(
            currentAudioUrl
        )

        currentAudioUrl = null

    }

}


defineExpose({

    speak,

    stop,

    isSpeaking

})
</script>