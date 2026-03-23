<!DOCTYPE html>
<html>
<head>
    <title>Anime Reviews</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <h1>Anime Reviews</h1>
    <div id="anime-list"></div>

    <script>
        async function fetchAnime() {
            const res = await fetch('anime.php');
            const data = await res.json();
            const container = document.getElementById('anime-list');
            container.innerHTML = '';
            data.forEach(a => {
                container.innerHTML += `<div>
                    <h3>${a.title} (${a.genre})</h3>
                    <p>${a.description}</p>
                </div>`;
            });
        }

        fetchAnime();
    </script>
</body>
</html>