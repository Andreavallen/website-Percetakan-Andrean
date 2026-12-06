document.querySelectorAll('.nav a').forEach(link => {
    if (link.textContent.trim() === 'Analisis Prediksi') {
        link.href = 'prediction.php';
    }
    if (link.textContent.trim() === 'Histori') {
        link.href = 'history.php';
    }
});

