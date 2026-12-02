importScripts('https://www.gstatic.com/firebasejs/10.7.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.7.0/firebase-messaging-compat.js');
importScripts('/firebase-messaging-config.js');

if (
  !self.firebaseConfig
  || !self.firebaseConfig.apiKey
  || !self.firebaseConfig.projectId
  || !self.firebaseConfig.messagingSenderId
  || !self.firebaseConfig.appId
) {
  throw new Error('Firebase web messaging is not configured.');
}

firebase.initializeApp(self.firebaseConfig);

const messaging = firebase.messaging();


messaging.onBackgroundMessage(payload => {
    self.registration.showNotification(payload.notification.title, {
        body: payload.notification.body,
        icon: '/ev-reservation.svg'
    });
});
