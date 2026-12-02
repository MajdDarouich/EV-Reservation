@php
    $firebaseConfig = [
        'apiKey' => config('services.firebase.web.api_key'),
        'authDomain' => config('services.firebase.web.auth_domain'),
        'projectId' => config('services.firebase.web.project_id'),
        'storageBucket' => config('services.firebase.web.storage_bucket'),
        'messagingSenderId' => config('services.firebase.web.messaging_sender_id'),
        'appId' => config('services.firebase.web.app_id'),
        'measurementId' => config('services.firebase.web.measurement_id'),
    ];
    $vapidKey = config('services.firebase.web.vapid_key');
    $tokenUrl = route('fcm.store', [], false);
@endphp
<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.0/firebase-app.js";
    import {
        getMessaging,
        getToken,
        onMessage
    } from "https://www.gstatic.com/firebasejs/10.7.0/firebase-messaging.js";

    const firebaseConfig = {{ Illuminate\Support\Js::from($firebaseConfig) }};
    const vapidKey = {{ Illuminate\Support\Js::from($vapidKey) }};
    const tokenUrl = {{ Illuminate\Support\Js::from($tokenUrl) }};

    if (
        !firebaseConfig.apiKey
        || !firebaseConfig.projectId
        || !firebaseConfig.messagingSenderId
        || !firebaseConfig.appId
        || !vapidKey
    ) {
        console.error('Firebase web messaging is not configured.');
    } else if ('serviceWorker' in navigator && 'Notification' in window) {
        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        onMessage(messaging, payload => {
            const title = payload.notification?.title;
            if (title && Notification.permission === 'granted') {
                new Notification(title, {
                    body: payload.notification?.body ?? '',
                    icon: '/ev-reservation.svg'
                });
            }

            window.dispatchEvent(new CustomEvent('fcm-message', {
                detail: payload
            }));
        });

        try {
            const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
            const permission = Notification.permission === 'default'
                ? await Notification.requestPermission()
                : Notification.permission;

            if (permission === 'granted') {
                const token = await getToken(messaging, {
                    vapidKey,
                    serviceWorkerRegistration: registration
                });

                if (token) {
                    const response = await fetch(tokenUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
                        },
                        body: JSON.stringify({ token })
                    });

                    if (!response.ok) {
                        throw new Error(`FCM token registration failed (${response.status}).`);
                    }
                }
            }
        } catch (error) {
            console.error('Firebase messaging setup failed:', error);
        }
    }
</script>
