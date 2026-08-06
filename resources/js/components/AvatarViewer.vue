<template>
    <div
        class="avatar-container"
        ref="containerRef"
    >
        <div class="avatar-bg"></div>

        <canvas
            ref="canvasRef"
            class="avatar-canvas-el"
        ></canvas>
    </div>
</template>

<script setup>
import {
    ref,
    onMounted,
    onUnmounted,
    nextTick
} from 'vue'

import * as THREE from 'three'

import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js'

import {
    VRMLoaderPlugin,
    VRMUtils,
    VRMHumanBoneName
} from '@pixiv/three-vrm'


/*
|--------------------------------------------------------------------------
| DOM
|--------------------------------------------------------------------------
*/

const containerRef = ref(null)
const canvasRef = ref(null)


/*
|--------------------------------------------------------------------------
| THREE
|--------------------------------------------------------------------------
*/

let renderer = null
let scene = null
let camera = null
let clock = null

let currentVrm = null
let animationId = null


/*
|--------------------------------------------------------------------------
| Avatar State
|--------------------------------------------------------------------------
|
| isSpeaking
| Menentukan apakah avatar sedang berbicara.
|
| gestureTime
| Waktu internal untuk gesture tangan.
|
| blinkTimer
| Timer untuk kedipan.
|
| nextBlinkTime
| Kapan avatar akan berkedip berikutnya.
|
*/

let isSpeaking = false

let gestureTime = 0

let blinkTimer = 0
let nextBlinkTime = 3

let isBlinking = false
let blinkProgress = 0


/*
|--------------------------------------------------------------------------
| Utility
|--------------------------------------------------------------------------
*/

function getViewportSize() {

    return {
        width: window.innerWidth,
        height: window.innerHeight,
    }

}


/*
|--------------------------------------------------------------------------
| INIT SCENE
|--------------------------------------------------------------------------
*/

function initScene() {

    const canvas = canvasRef.value

    if (!canvas) {
        return
    }


    const {
        width,
        height
    } = getViewportSize()


    /*
    |--------------------------------------------------------------------------
    | Renderer
    |--------------------------------------------------------------------------
    */

    renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
    })


    renderer.setPixelRatio(
        Math.min(window.devicePixelRatio, 2)
    )


    renderer.setSize(
        width,
        height,
        false
    )


    renderer.outputColorSpace =
        THREE.SRGBColorSpace


    renderer.setClearColor(
        0x000000,
        0
    )


    /*
    |--------------------------------------------------------------------------
    | Scene
    |--------------------------------------------------------------------------
    */

    scene = new THREE.Scene()


    /*
    |--------------------------------------------------------------------------
    | Camera
    |--------------------------------------------------------------------------
    */

    camera = new THREE.PerspectiveCamera(
        25,
        width / height,
        0.1,
        100
    )


    camera.position.set(
        0.42,
        1.03,
        2.7
    )


    camera.lookAt(
        0.34,
        0.88,
        0
    )


    camera.updateProjectionMatrix()


    /*
    |--------------------------------------------------------------------------
    | Lighting
    |--------------------------------------------------------------------------
    */

    const ambient =
        new THREE.AmbientLight(
            0xffffff,
            0.95
        )

    scene.add(ambient)


    const mainLight =
        new THREE.DirectionalLight(
            0xffffff,
            1.5
        )

    mainLight.position.set(
        1.8,
        2.4,
        2.2
    )

    scene.add(mainLight)


    const fillLight =
        new THREE.DirectionalLight(
            0xffffff,
            0.7
        )

    fillLight.position.set(
        -1.6,
        1.5,
        1.2
    )

    scene.add(fillLight)


    const rimLight =
        new THREE.DirectionalLight(
            0xa8d5c2,
            0.45
        )

    rimLight.position.set(
        -2.2,
        1.8,
        -2.4
    )

    scene.add(rimLight)


    /*
    |--------------------------------------------------------------------------
    | Clock
    |--------------------------------------------------------------------------
    */

    clock = new THREE.Clock()

}


/*
|--------------------------------------------------------------------------
| GET BONE
|--------------------------------------------------------------------------
|
| Helper agar kode animasi lebih pendek.
|
*/

function getBone(name) {

    if (!currentVrm) {
        return null
    }

    if (!currentVrm.humanoid) {
        return null
    }

    return currentVrm.humanoid
        .getNormalizedBoneNode(name)

}


/*
|--------------------------------------------------------------------------
| IDLE POSE
|--------------------------------------------------------------------------
|
| Posisi dasar karakter.
|
*/

function applyIdlePose(vrm) {

    const humanoid = vrm.humanoid

    if (!humanoid) {
        return
    }


    const leftUpperArm =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.LeftUpperArm
        )


    const rightUpperArm =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.RightUpperArm
        )


    const leftLowerArm =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.LeftLowerArm
        )


    const rightLowerArm =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.RightLowerArm
        )


    const leftHand =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.LeftHand
        )


    const rightHand =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.RightHand
        )


    const spine =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.Spine
        )


    const chest =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.Chest
        )


    const neck =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.Neck
        )


    const head =
        humanoid.getNormalizedBoneNode(
            VRMHumanBoneName.Head
        )


    /*
    |--------------------------------------------------------------------------
    | ARM
    |--------------------------------------------------------------------------
    */

    if (leftUpperArm) {

        leftUpperArm.rotation.z = 1.1
        leftUpperArm.rotation.x = 0.12

    }


    if (rightUpperArm) {

        rightUpperArm.rotation.z = -1.1
        rightUpperArm.rotation.x = 0.12

    }


    /*
    |--------------------------------------------------------------------------
    | FOREARM
    |--------------------------------------------------------------------------
    */

    if (leftLowerArm) {

        leftLowerArm.rotation.z = 0.2
        leftLowerArm.rotation.x = 0.05

    }


    if (rightLowerArm) {

        rightLowerArm.rotation.z = -0.2
        rightLowerArm.rotation.x = 0.05

    }


    /*
    |--------------------------------------------------------------------------
    | HAND
    |--------------------------------------------------------------------------
    */

    if (leftHand) {

        leftHand.rotation.z = 0.08

    }


    if (rightHand) {

        rightHand.rotation.z = -0.08

    }


    /*
    |--------------------------------------------------------------------------
    | BODY
    |--------------------------------------------------------------------------
    */

    if (spine) {

        spine.rotation.x = 0.015

    }


    if (chest) {

        chest.rotation.x = 0.025

    }


    /*
    |--------------------------------------------------------------------------
    | NECK
    |--------------------------------------------------------------------------
    */

    if (neck) {

        neck.rotation.x = 0.01

    }


    /*
    |--------------------------------------------------------------------------
    | FINGERS (RELAXED POSE)
    |--------------------------------------------------------------------------
    */
    const fingers = ['Thumb', 'Index', 'Middle', 'Ring', 'Little']
    const parts = ['Proximal', 'Intermediate', 'Distal']

    const applyFingerCurl = (side, curlAmount) => {
        fingers.forEach(finger => {
            parts.forEach(part => {
                const boneName = VRMHumanBoneName[`${side}${finger}${part}`]
                if (boneName) {
                    const bone = humanoid.getNormalizedBoneNode(boneName)
                    if (bone) {
                        if (finger === 'Thumb') {
                            // Jempol menekuk sedikit ke dalam
                            bone.rotation.y = side === 'Left' ? -0.1 : 0.1
                            bone.rotation.z = side === 'Left' ? -0.15 : 0.15
                        } else {
                            // Jari lain menekuk natural
                            bone.rotation.z = side === 'Left' ? curlAmount : -curlAmount
                            // Menambahkan sedikit offset X agar ujung jari lebih merapat ke tengah
                            bone.rotation.x = side === 'Left' ? 0.02 : -0.02
                        }
                    }
                }
            })
        })
    }

    // Terapkan tekukan (curl) sekitar 10-15 derajat (0.15 - 0.25 radian)
    applyFingerCurl('Left', 0.2)
    applyFingerCurl('Right', 0.2)

    /*
    |--------------------------------------------------------------------------
    | HEAD
    |--------------------------------------------------------------------------
    */

    if (head) {
        head.rotation.x = 0.025
        head.rotation.y = 0
    }

    vrm.update(0)

}


/*
|--------------------------------------------------------------------------
| FRAME AVATAR
|--------------------------------------------------------------------------
*/

function frameAvatar(vrm) {

    vrm.scene.position.set(
        0.34,
        -0.42,
        0
    )


    vrm.scene.rotation.y =
        Math.PI + -0.05


    vrm.scene.scale.set(
        1.0,
        1.0,
        1.0
    )


    vrm.scene.updateMatrixWorld(true)

}


/*
|--------------------------------------------------------------------------
| LOAD VRM
|--------------------------------------------------------------------------
*/

function loadVRM(url) {

    const loader =
        new GLTFLoader()


    loader.register(
        parser =>
            new VRMLoaderPlugin(parser)
    )


    loader.load(

        url,

        gltf => {

            const vrm =
                gltf.userData.vrm


            if (!vrm) {

                return

            }


            VRMUtils.removeUnnecessaryJoints(
                vrm.scene
            )


            currentVrm = vrm


            frameAvatar(vrm)


            applyIdlePose(vrm)


            scene.add(
                vrm.scene
            )

        },

        undefined,

        () => {

            // Sengaja tidak menggunakan console
            // untuk menghindari log debug di browser.

        }

    )

}


/*
|--------------------------------------------------------------------------
| BLINK
|--------------------------------------------------------------------------
|
| Sistem kedipan sederhana.
|
*/

function updateBlink(delta) {

    if (!currentVrm) {
        return
    }


    const expressionManager =
        currentVrm.expressionManager


    if (!expressionManager) {
        return
    }


    blinkTimer += delta


    /*
    |--------------------------------------------------------------------------
    | START BLINK
    |--------------------------------------------------------------------------
    */

    if (
        !isBlinking &&
        blinkTimer >= nextBlinkTime
    ) {

        isBlinking = true

        blinkProgress = 0

        blinkTimer = 0

        nextBlinkTime =
            2.5 +
            Math.random() * 4

    }


    /*
    |--------------------------------------------------------------------------
    | BLINK ANIMATION
    |--------------------------------------------------------------------------
    */

    if (isBlinking) {

        blinkProgress +=
            delta * 8


        let blinkValue = 0


        if (blinkProgress < 0.5) {

            blinkValue =
                blinkProgress * 2

        } else {

            blinkValue =
                1 -
                ((blinkProgress - 0.5) * 2)

        }


        blinkValue =
            THREE.MathUtils.clamp(
                blinkValue,
                0,
                1
            )


        expressionManager.setValue(
            'blink',
            blinkValue
        )


        if (blinkProgress >= 1) {

            isBlinking = false

            expressionManager.setValue(
                'blink',
                0
            )

        }

    }

}


/*
|--------------------------------------------------------------------------
| MOUTH / LIP SYNC
|--------------------------------------------------------------------------
|
| Ini bukan lip-sync berdasarkan phoneme.
|
| Ini adalah procedural mouth movement.
|
| Saat TTS aktif:
|
| mulut membuka-menutup dengan pola
| yang cukup natural untuk karakter virtual.
|
*/

function updateMouth(elapsed) {

    if (!currentVrm) {
        return
    }


    const expressionManager =
        currentVrm.expressionManager


    if (!expressionManager) {
        return
    }


    if (!isSpeaking) {

        expressionManager.setValue(
            'aa',
            0
        )

        expressionManager.setValue(
            'ih',
            0
        )

        expressionManager.setValue(
            'ou',
            0
        )

        return

    }


    /*
    |--------------------------------------------------------------------------
    | MULTI WAVE MOUTH
    |--------------------------------------------------------------------------
    */

    const wave1 =
        Math.sin(
            elapsed * 12
        )


    const wave2 =
        Math.sin(
            elapsed * 7.5
        )


    const wave3 =
        Math.sin(
            elapsed * 18
        )


    /*
    |--------------------------------------------------------------------------
    | OPEN MOUTH
    |--------------------------------------------------------------------------
    */

    const mouthOpen =
        Math.max(
            0,
            (
                wave1 * 0.5 +
                wave2 * 0.3 +
                wave3 * 0.2 +
                1
            ) / 2
        )


    /*
    |--------------------------------------------------------------------------
    | EXPRESSIONS
    |--------------------------------------------------------------------------
    */

    expressionManager.setValue(
        'aa',
        mouthOpen * 0.65
    )


    expressionManager.setValue(
        'ih',
        mouthOpen * 0.25
    )


    expressionManager.setValue(
        'ou',
        Math.max(
            0,
            Math.sin(
                elapsed * 5
            )
        ) * 0.15
    )

}


/*
|--------------------------------------------------------------------------
| IDLE ANIMATION
|--------------------------------------------------------------------------
|
| Gerakan karakter ketika tidak berbicara.
|
*/

function updateIdleAnimation(
    elapsed
) {

    if (!currentVrm) {
        return
    }


    const chest =
        getBone(
            VRMHumanBoneName.Chest
        )


    const spine =
        getBone(
            VRMHumanBoneName.Spine
        )


    const neck =
        getBone(
            VRMHumanBoneName.Neck
        )


    const head =
        getBone(
            VRMHumanBoneName.Head
        )

    const hips =
        getBone(
            VRMHumanBoneName.Hips
        )


    const leftUpperArm =
        getBone(
            VRMHumanBoneName.LeftUpperArm
        )


    const rightUpperArm =
        getBone(
            VRMHumanBoneName.RightUpperArm
        )


    const leftLowerArm =
        getBone(
            VRMHumanBoneName.LeftLowerArm
        )


    const rightLowerArm =
        getBone(
            VRMHumanBoneName.RightLowerArm
        )


    /*
    |--------------------------------------------------------------------------
    | BREATHING & VTUBER SWAY (WEIGHT SHIFT)
    |--------------------------------------------------------------------------
    */

    const breathing = Math.sin(elapsed * 1.8)
    const sway = Math.sin(elapsed * 0.6) // Ayunan tubuh lambat ke kiri-kanan

    if (hips) {
        hips.rotation.z = sway * 0.02
        hips.rotation.y = sway * 0.04
    }

    if (chest) {
        chest.rotation.x = 0.025 + breathing * 0.02
        chest.rotation.y = breathing * 0.006
        chest.rotation.z = -sway * 0.015
    }

    if (spine) {
        spine.rotation.x = 0.015 + breathing * 0.008
        spine.rotation.z = -sway * 0.01
    }

    /*
    |--------------------------------------------------------------------------
    | HEAD & NECK
    |--------------------------------------------------------------------------
    | Kepala dimiringkan mengikuti ayunan badan agar terlihat cute/natural
    */

    if (head) {
        head.rotation.y = Math.sin(elapsed * 0.45) * 0.025 + (sway * 0.03)
        head.rotation.x = 0.025 + Math.sin(elapsed * 0.7) * 0.008
        head.rotation.z = sway * 0.04
    }

    if (neck) {
        neck.rotation.y = Math.sin(elapsed * 0.35) * 0.015
        neck.rotation.z = sway * 0.02
    }


    /*
    |--------------------------------------------------------------------------
    | SHOULDER / ARM MICRO MOVEMENT
    |--------------------------------------------------------------------------
    */

    if (leftUpperArm) {
        leftUpperArm.rotation.x = 0.12 + Math.sin(elapsed * 0.8) * 0.04
        leftUpperArm.rotation.z = 1.1 + Math.sin(elapsed * 0.6) * 0.03
    }

    if (rightUpperArm) {
        rightUpperArm.rotation.x = 0.12 + Math.sin(elapsed * 0.85) * 0.04
        rightUpperArm.rotation.z = -1.1 + Math.sin(elapsed * 0.65) * 0.03
    }


    /*
    |--------------------------------------------------------------------------
    | ELBOW
    |--------------------------------------------------------------------------
    */

    if (leftLowerArm) {

        leftLowerArm.rotation.x =
            0.05 +
            Math.sin(
                elapsed * 0.7
            ) * 0.01

    }


    if (rightLowerArm) {

        rightLowerArm.rotation.x =
            0.05 +
            Math.sin(
                elapsed * 0.75
            ) * 0.01

    }

}


/*
|--------------------------------------------------------------------------
| SPEAKING ANIMATION
|--------------------------------------------------------------------------
|
| Gesture profesional seperti CS / teller.
|
*/

function updateSpeakingAnimation(
    elapsed,
    delta
) {

    if (!currentVrm) {
        return
    }


    gestureTime += delta


    /*
    |--------------------------------------------------------------------------
    | BONES
    |--------------------------------------------------------------------------
    */

    const chest =
        getBone(
            VRMHumanBoneName.Chest
        )


    const neck =
        getBone(
            VRMHumanBoneName.Neck
        )


    const head =
        getBone(
            VRMHumanBoneName.Head
        )


    const leftUpperArm =
        getBone(
            VRMHumanBoneName.LeftUpperArm
        )


    const rightUpperArm =
        getBone(
            VRMHumanBoneName.RightUpperArm
        )


    const leftLowerArm =
        getBone(
            VRMHumanBoneName.LeftLowerArm
        )


    const rightLowerArm =
        getBone(
            VRMHumanBoneName.RightLowerArm
        )


    const leftHand =
        getBone(
            VRMHumanBoneName.LeftHand
        )


    const rightHand =
        getBone(
            VRMHumanBoneName.RightHand
        )


    /*
    |--------------------------------------------------------------------------
    | BREATHING
    |--------------------------------------------------------------------------
    */

    const breathing =
        Math.sin(
            elapsed * 2
        )


    if (chest) {

        chest.rotation.x =
            0.025 +
            breathing * 0.015

    }


    /*
    |--------------------------------------------------------------------------
    | NATURAL HEAD MOVEMENT
    |--------------------------------------------------------------------------
    */

    if (head) {

        head.rotation.y =
            Math.sin(
                elapsed * 1.1
            ) * 0.045


        head.rotation.x =
            0.025 +
            Math.sin(
                elapsed * 1.5
            ) * 0.018

    }


    /*
    |--------------------------------------------------------------------------
    | NECK
    |--------------------------------------------------------------------------
    */

    if (neck) {

        neck.rotation.y =
            Math.sin(
                elapsed * 0.9
            ) * 0.025

    }


    /*
    |--------------------------------------------------------------------------
    | PROFESSIONAL HAND GESTURE
    |--------------------------------------------------------------------------
    |
    | Gerakan tangan kanan dan kiri
    | bergantian.
    |
    */

    const gesture =
        Math.sin(
            gestureTime * 2.2
        )


    const gestureSmooth =
        (gesture + 1) / 2


    /*
    |--------------------------------------------------------------------------
    | RIGHT ARM
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | RIGHT ARM (Waving Gesture)
    |--------------------------------------------------------------------------
    | Mengangkat tangan kanan dan melambaikannya dengan cepat ke kiri dan kanan.
    */

    const wavePhase = Math.sin(elapsed * 10) // Kecepatan melambai

    if (rightUpperArm) {
        // Angkat bahu ke atas menyamping (mendekati 0.2)
        rightUpperArm.rotation.z = -1.1 + (gestureSmooth * 1.3)
        rightUpperArm.rotation.x = 0.12 + (gestureSmooth * 0.2)
    }

    if (rightLowerArm) {
        // Tekuk siku ke atas, dan berikan ayunan pada sumbu X untuk melambai
        rightLowerArm.rotation.z = -0.2 - (gestureSmooth * 1.8)
        rightLowerArm.rotation.x = 0.05 + (gestureSmooth * wavePhase * 0.5)
    }

    /*
    |--------------------------------------------------------------------------
    | RIGHT HAND
    |--------------------------------------------------------------------------
    */

    if (rightHand) {
        // Telapak tangan menghadap depan dan ikut bergerak mengikuti lambaian
        rightHand.rotation.z = -0.08 + (gestureSmooth * 0.3)
        rightHand.rotation.y = gestureSmooth * 0.6
        rightHand.rotation.x = gestureSmooth * wavePhase * 0.3
    }

    /*
    |--------------------------------------------------------------------------
    | LEFT ARM (Relaxed / Idle)
    |--------------------------------------------------------------------------
    | Tangan kiri dibiarkan rileks di bawah (menggunakan animasi idle).
    */

    if (leftUpperArm) {
        leftUpperArm.rotation.x = 0.12 + Math.sin(elapsed * 0.8) * 0.04
        leftUpperArm.rotation.z = 1.1 + Math.sin(elapsed * 0.6) * 0.03
    }

    if (leftLowerArm) {
        leftLowerArm.rotation.z = 0.2 + Math.sin(elapsed * 0.7) * 0.01
        leftLowerArm.rotation.x = 0.05 + Math.sin(elapsed * 0.7) * 0.01
    }

    if (leftHand) {
        leftHand.rotation.z = 0.08 + Math.sin(elapsed * 2.7) * 0.06
    }

}


/*
|--------------------------------------------------------------------------
| SPEAKING START
|--------------------------------------------------------------------------
*/

function handleSpeakingStart() {

    isSpeaking = true

    gestureTime = 0

}


/*
|--------------------------------------------------------------------------
| SPEAKING END
|--------------------------------------------------------------------------
*/

function handleSpeakingEnd() {

    isSpeaking = false

    gestureTime = 0

}


/*
|--------------------------------------------------------------------------
| ANIMATION LOOP
|--------------------------------------------------------------------------
*/

function animate() {

    animationId =
        requestAnimationFrame(
            animate
        )


    if (
        !renderer ||
        !scene ||
        !camera ||
        !clock
    ) {

        return

    }


    const delta =
        clock.getDelta()


    const elapsed =
        clock.getElapsedTime()


    if (currentVrm) {

        /*
        |--------------------------------------------------------------------------
        | IDLE
        |--------------------------------------------------------------------------
        */

        updateIdleAnimation(
            elapsed
        )


        /*
        |--------------------------------------------------------------------------
        | SPEAKING
        |--------------------------------------------------------------------------
        */

        if (isSpeaking) {

            updateSpeakingAnimation(
                elapsed,
                delta
            )

        }


        /*
        |--------------------------------------------------------------------------
        | MOUTH
        |--------------------------------------------------------------------------
        */

        updateMouth(
            elapsed
        )


        /*
        |--------------------------------------------------------------------------
        | BLINK
        |--------------------------------------------------------------------------
        */

        updateBlink(
            delta
        )


        /*
        |--------------------------------------------------------------------------
        | VRM UPDATE
        |--------------------------------------------------------------------------
        */

        currentVrm.update(
            delta
        )

    }


    renderer.render(
        scene,
        camera
    )

}


/*
|--------------------------------------------------------------------------
| RESIZE
|--------------------------------------------------------------------------
*/

function onResize() {

    if (
        !renderer ||
        !camera
    ) {

        return

    }


    const {
        width,
        height
    } = getViewportSize()


    renderer.setSize(
        width,
        height,
        false
    )


    camera.aspect =
        width / height


    camera.clearViewOffset()


    camera.position.set(
        0.44,
        1.02,
        2.45
    )


    camera.lookAt(
        0.36,
        0.86,
        0
    )


    camera.updateProjectionMatrix()

}


/*
|--------------------------------------------------------------------------
| MOUNT
|--------------------------------------------------------------------------
*/

onMounted(async () => {

    await nextTick()


    initScene()


    loadVRM(
        '/models/asvia.vrm'
    )


    animate()


    window.addEventListener(
        'resize',
        onResize
    )


    /*
    |--------------------------------------------------------------------------
    | TTS EVENTS
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'avatar-speaking-start',
        handleSpeakingStart
    )


    window.addEventListener(
        'avatar-speaking-end',
        handleSpeakingEnd
    )


    setTimeout(() => {

        onResize()

    }, 100)

})


/*
|--------------------------------------------------------------------------
| UNMOUNT
|--------------------------------------------------------------------------
*/

onUnmounted(() => {

    window.removeEventListener(
        'resize',
        onResize
    )


    window.removeEventListener(
        'avatar-speaking-start',
        handleSpeakingStart
    )


    window.removeEventListener(
        'avatar-speaking-end',
        handleSpeakingEnd
    )


    if (animationId) {

        cancelAnimationFrame(
            animationId
        )

        animationId = null

    }


    if (currentVrm) {

        VRMUtils.deepDispose(
            currentVrm.scene
        )

        currentVrm = null

    }


    if (renderer) {

        renderer.dispose()

        renderer = null

    }


    scene = null

    camera = null

    clock = null

})
</script>