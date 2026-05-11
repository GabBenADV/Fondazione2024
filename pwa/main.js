const urlB64ToUint8Array = base64String => {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4)
    const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/')
    const rawData = atob(base64)
    const outputArray = new Uint8Array(rawData.length)
    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i)
    }
    return outputArray
}

const saveSubscription = async subscriptionData => {
    const SERVER_URL = 'https://admincp3.dev.adverteaser.com/ajax/dispatcher.ajax.php'
    const form_data = new FormData();

    for (var key in subscriptionData) {
        form_data.append(key, subscriptionData[key]);
    }
    form_data.append('req', 'notifications');
    form_data.append('action', 'addSubscription');
    const response = await fetch(SERVER_URL, {
        method: 'post',
        /* headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        }, */
        body: form_data,
    })
    //return response.json()
    return true
}

const applicationServerKey = urlB64ToUint8Array(
    'BGSqWgRNEUl4Fbvrk5WEcmQ44PapNAPfWVQqGBfvkPVcPepg6I7rovWK7DhuGZaZTBL5m6OFhh2dmnrEHwGulmA'
)
const options = {
    applicationServerKey,
    userVisibleOnly: true
}

const check = () => {
    if (!('serviceWorker' in navigator)) {
        throw new Error('No Service Worker support!')
    }
    if (!('PushManager' in window)) {
        throw new Error('No Push API Support!')
    }
}
const registerServiceWorker = async () => {
    const swRegistration = await navigator.serviceWorker.register('/service-worker.js')
    return swRegistration
}
const requestNotificationPermission = async () => {
    const permission = await window.Notification.requestPermission()
    if (permission !== 'granted') {
        throw new Error('Permission not granted for Notification')
    }
    if (Notification.permission == 'granted') {
        navigator.serviceWorker.ready.then(function (reg) {
            reg.pushManager.getSubscription().then((sub) => {
                if (sub === null) {
                    // Update UI to ask user to register for Push
                    //console.log('Not subscribed to push service!');
                    reg.pushManager.subscribe(options).then((subscription) => {
                        const subscriptionData = {
                            'endpoint': subscription.endpoint
                        }
                        const response = saveSubscription(subscriptionData)
                    })
                } else {
                    // We have a subscription, update the database
                    //console.log('Subscription object: ', sub);
                }
            })
        })
    }
}
const main = async () => {
    check()
    //const swRegistration = await registerServiceWorker()
    //const permission = await requestNotificationPermission()
}
window.addEventListener('load', () => {
    main();
})