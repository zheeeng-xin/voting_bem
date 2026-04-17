<!DOCTYPE html>
<html>
<head>
    <title>Hasil Voting</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
    body{
    
        transition: background 0.8s ease;
        background: #ffffff;
    }

    .kandidat {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        text-align: center;
        color: white;
        transition: 0.3s;
    }

    /* background foto */
    .kandidat::before {
        content: "";
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 1;
        z-index: 0;
    }

    .k1::before {
        background-image: url('./assets/01.jpeg');
    }

    .k2::before {
        background-image: url('./assets/02.jpeg');
    }

    .kandidat h2, .kandidat h3 {
        position: relative;
        z-index: 1;
    }

    .kandidat h2 {
        font-size: 48px;
        font-weight: bold;
        color: #ffffff;
        text-shadow: 0 0 8px rgba(0, 0, 0, 0.8);
    }

    .kandidat h3 {
        color: #ddd;
    }

    /* if 01 wins */
    .winner.k1 {
        box-shadow: 
            0 0 20px rgba(0,191,255,0.8),
            0 0 40px rgba(0,191,255,0.6),
            0 0 60px rgba(0,191,255,0.4);
        transform: scale(1.05);
    }

    /* if 02 wins */
    .winner.k2 {
        box-shadow: 
            0 0 20px rgba(255,50,50,0.8),
            0 0 40px rgba(255,50,50,0.6),
            0 0 60px rgba(255,50,50,0.4);
        transform: scale(1.05);
    }

    .kandidat:not(.winner) {
        opacity: 0.9;
    }

    /* BACKGROUND GLOBAL */
    .bg-blue {
        background: radial-gradient(circle at top, rgba(255, 255, 255, 0.35), #004cff 70%);
    }

    .bg-red {
        background: radial-gradient(circle at top, rgba(255, 255, 255, 0.35), #ff0000 70%);
    }

    .btn-export {
    display: inline-block;
    padding: 12px 25px;
    background: linear-gradient(45deg, #004cff, #004cff);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: 0.3s;
    box-shadow: 0 0 15px rgba(0,76,255,0.5);
    }

    .btn-export:hover {
    transform: scale(1.07);
    box-shadow: 0 0 25px rgba(0,76,255,0.9);
    }

    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="total">Total Vote: <span id="total">0</span></div>
    </div>

    <div class="grid">
        <div class="card kandidat k1" id="card1">
            <h2 id="k1">?</h2>
        </div>
        <div class="card kandidat k2" id="card2">
            <h2 id="k2">?</h2>
        </div>
    </div>

    <button id="btnBuka" onclick="bukaHasil()">Buka Hasil</button>
    <div style="text-align:center; margin-top:30px;">
    <a href="export.php" class="btn-export">Export Data Pemilih</a>
    </div>
</div>



<script>
let hasilDibuka = false;
let sudahAnimasi = false;

function loadTotal(){
    fetch('get_total.php')
    .then(res => res.text())
    .then(data => {
        document.getElementById('total').innerText = data;
    });
}

// animasi
function animateEaseOut(k1Target, k2Target){
    let k1 = 0;
    let k2 = 0;

    let interval = setInterval(() => {

        if(k1 < k1Target){
            let diff1 = k1Target - k1;
            let step1 = Math.ceil(diff1 * 0.12);
            if(step1 < 1) step1 = 1;
            k1 += step1;
            if(k1 > k1Target) k1 = k1Target;
        }

        if(k2 < k2Target){
            let diff2 = k2Target - k2;
            let step2 = Math.ceil(diff2 * 0.12);
            if(step2 < 1) step2 = 1;
            k2 += step2;
            if(k2 > k2Target) k2 = k2Target;
        }

        document.getElementById('k1').innerText = k1;
        document.getElementById('k2').innerText = k2;

        let card1 = document.getElementById('card1');
        let card2 = document.getElementById('card2');
        let body = document.body;

        card1.classList.remove('winner');
        card2.classList.remove('winner');
        body.classList.remove('bg-blue','bg-red');

        // color
        if(k1 > k2){
            card1.classList.add('winner','k1');
            body.classList.add('bg-blue');
        } 
        else if(k2 > k1){
            card2.classList.add('winner','k2');
            body.classList.add('bg-red');
        }

        if(k1 >= k1Target && k2 >= k2Target){
            clearInterval(interval);
        }

    }, 50);
}

function loadHasil(){
    fetch('get_hasil.php')
    .then(res => res.json())
    .then(data => {
        if(hasilDibuka && !sudahAnimasi){
            animateEaseOut(
                parseInt(data.kandidat1),
                parseInt(data.kandidat2)
            );
            sudahAnimasi = true;
        }
    });
}

function bukaHasil(){
    hasilDibuka = true;
    loadHasil();

    const btn = document.getElementById('btnBuka');
    btn.disabled = true;
    btn.innerText = "Hasil Dibuka";
}

// update total
setInterval(() => {
    loadTotal();
}, 2000);

loadTotal();
</script>

</body>
</html>