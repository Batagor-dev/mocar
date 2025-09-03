function getGreeting(timezone = 'WIB') {
    // Mapping offset jam UTC
    const offsets = {
        'WIB': 7,   // UTC+7
        'WITA': 8,  // UTC+8
        'WIT': 9    // UTC+9
    };

    const offset = offsets[timezone] || 7;

    // Ambil waktu UTC
    const now = new Date();
    const utc = now.getTime() + (now.getTimezoneOffset() * 60000);

    // Hitung waktu lokal sesuai offset
    const localTime = new Date(utc + (3600000 * offset));
    const hour = localTime.getHours();

    let greeting = "Halo";

    if (hour >= 4 && hour < 11) {
        greeting = "Selamat Pagi";
    } else if (hour >= 11 && hour < 15) {
        greeting = "Selamat Siang";
    } else if (hour >= 15 && hour < 18) {
        greeting = "Selamat Sore";
    } else {
        greeting = "Selamat Malam";
    }

    return greeting;
}

function startGreetingUpdater(elementId, timezone = 'WIB') {
    const element = document.getElementById(elementId);

    function updateGreeting() {
        if (element) {
            element.textContent = getGreeting(timezone);
        }
    }

    // Update pertama kali
    updateGreeting();

    // Update tiap 1 menit (60000 ms)
    setInterval(updateGreeting, 60000);
}

// Jalankan otomatis setelah DOM siap
document.addEventListener("DOMContentLoaded", function () {
    startGreetingUpdater("greeting", "WIB");
});
