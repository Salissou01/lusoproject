@extends('layouts.app')

@section('content')
<div style="background:#f8f9fa; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center;">

    <h1 style="margin-bottom:15px; font-weight:bold;">Plan de Tables Interactif</h1>

    <div style="position:relative; display:inline-block;">
        <img src="{{ asset('images/plan.png') }}" style="width:1200px; max-width:95vw;">

        <!-- Zones cliquables -->
        <div onclick="showZoom('angola')" style="position:absolute; top:125px; left:1000px; width:120px; height:130px; cursor:pointer; background:rgba(255,255,0,0.3);"></div>
        <div onclick="showZoom('portugal')" style="position:absolute; top:150px; left:700px; width:120px; height:100px; cursor:pointer; background:rgba(255,0,0,0.3);"></div>
        <div onclick="showZoom('bresil')" style="position:absolute; top:550px; left:1000px; width:120px; height:120px; cursor:pointer; background:rgba(0,255,0,0.3);"></div>
        <div onclick="showZoom('capvert')" style="position:absolute; top:700px; left:1000px; width:120px; height:120px; cursor:pointer; background:rgba(0,0,255,0.3);"></div>
        <div onclick="showZoom('guinee')" style="position:absolute; top:700px; left:400px; width:150px; height:120px; cursor:pointer; background:rgba(255,0,255,0.3);"></div>
        <div onclick="showZoom('mozambique')" style="position:absolute; top:420px; left:100px; width:130px; height:120px; cursor:pointer; background:rgba(255,165,0,0.3);"></div>
        <div onclick="showZoom('saotome')" style="position:absolute; top:580px; left:100px; width:130px; height:120px; cursor:pointer; background:rgba(0,255,255,0.3);"></div>
        <div onclick="showZoom('timor')" style="position:absolute; top:80px; left:100px; width:130px; height:120px; cursor:pointer; background:rgba(128,0,128,0.3);"></div>
    </div>

    <!-- Modal Tables -->
    <div id="zoom-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; z-index:999;">
        <div style="background:#fff; padding:20px; border-radius:8px; display:flex; gap:20px; align-items:flex-start; position:relative;">
            <button onclick="closeZoom()" style="position:absolute; top:5px; right:5px; background:red; color:#fff; border:none; padding:5px 10px; cursor:pointer;">X</button>
            <div style="position:relative;">
                <img id="zoom-image" src="" style="width:400px; display:block;">
            </div>
            <!-- 🔥 Le titre en dehors de tables-list -->
            <div style="display:flex; flex-direction:column; gap:10px;">
                <h3 style="margin:0; text-align:center;" id="zone-title"></h3>
                <div id="tables-list" style="display:flex; flex-direction:column; gap:10px;"></div>
            </div>
        </div>
    </div>

    <!-- Modal Places -->
    <div id="places-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); align-items:center; justify-content:center; z-index:1000;">
        <div style="background:#fff; padding:20px; border-radius:8px; display:flex; flex-direction:column; align-items:center; gap:10px; position:relative;">
            <button onclick="closePlaces()" style="position:absolute; top:5px; right:5px; background:red; color:#fff; border:none; padding:5px 10px; cursor:pointer;">X</button>
            <h3 id="table-title"></h3>
            <p id="places-left" style="font-weight:bold; color:#333;"></p>
            <div id="places-container" style="display:grid; grid-template-columns:repeat(5,50px); gap:10px;"></div>
            <button id="validate-btn" onclick="validateSelection()" style="margin-top:15px; padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:5px; font-weight:bold; cursor:pointer;">Valider</button>
        </div>
    </div>
</div>

<script>
let reservations = {};
let currentKey = null;

const zones = {
    angola: { title: "Tables Angola", img: "{{ asset('images/zoom_angola.png') }}", start: 1, end: 10 },
    mozambique: { title: "Tables Mozambique", img: "{{ asset('images/zoom_mozambique.png') }}", start: 42, end: 52 },
    bresil: { title: "Tables Brésil", img: "{{ asset('images/zoom_bresil.png') }}", start: 11, end: 20 },
    capvert: { title: "Tables Cap-Vert", img: "{{ asset('images/zoom_capvert.png') }}", start: 21, end: 30 },
    guinee: { title: "Tables Guinée-Bissau", img: "{{ asset('images/zoom_guinee.png') }}", start: 31, end: 41 },
    saotome: { title: "Tables Sao Tomé", img: "{{ asset('images/zoom_saotome.png') }}", start: 63, end: 72 },
    portugal: { title: "Tables Portugal", img: "{{ asset('images/zoom_portugal.png') }}", start: 53, end: 62 },
    timor: { title: "Tables Timor Leste", img: "{{ asset('images/zoom_timor.png') }}", start: 73, end: 82 },
};

async function showZoom(zone) {
    const modal = document.getElementById('zoom-modal');
    const img = document.getElementById('zoom-image');
    const title = document.getElementById('zone-title');
    const list = document.getElementById('tables-list');

    const data = zones[zone];
    img.src = data.img;
    title.innerText = data.title;
    list.innerHTML = "";

  
    const promises = [];
    for (let i = data.start; i <= data.end; i++) {
        promises.push(fetch(`/api/reservations/${zone}/${i}`)
            .then(res => res.json())
            .then(res => ({ table: i, places: res.places })));
    }

    const results = await Promise.all(promises);

    results.forEach(result => {
        let key = zone + "-" + String(result.table).padStart(2,'0');
        reservations[key] = result.places;

        let allConfirmed = result.places.every(p => p === "confirmed");

        let btn = document.createElement("button");
        btn.innerText = "Table " + String(result.table).padStart(2,'0');
        btn.className = "table-btn";
        btn.style.cssText = `padding:10px; font-weight:bold; color:#fff; border:none; border-radius:4px;
                             background:${allConfirmed ? '#dc3545' : '#28a745'};
                             ${allConfirmed ? 'cursor:not-allowed; opacity:0.6;' : 'cursor:pointer;'}`;

        if (!allConfirmed) {
            btn.onclick = () => showPlaces(zone, result.table);
        } else {
            btn.disabled = true;
        }

        list.appendChild(btn);
    });

    modal.style.display = 'flex';
}

function showPlaces(zone, tableNum) {
    currentKey = zone + "-" + String(tableNum).padStart(2,'0');

    fetch(`/api/reservations/${zone}/${tableNum}`)
        .then(res => res.json())
        .then(data => {
            reservations[data.key] = data.places;
            renderPlaces(zone, tableNum);
        })
        .catch(err => console.error(err));
}

function renderPlaces(zone, tableNum) {
    const modal = document.getElementById('places-modal');
    modal.style.display = 'flex';

    const container = document.getElementById('places-container');
    const title = document.getElementById('table-title');
    const left = document.getElementById('places-left');

    currentKey = zone + "-" + String(tableNum).padStart(2,'0');

    title.innerText = zones[zone].title + " - Table " + String(tableNum).padStart(2,'0');

    container.innerHTML = "";
    reservations[currentKey].forEach((reserved, index) => {
        let btn = document.createElement("button");
        btn.innerText = index+1;

        if (reserved === "confirmed") {
            btn.disabled = true;
            btn.style.cssText = `width:50px;height:50px;cursor:not-allowed;font-weight:bold;
                                 background:#dc3545;color:#fff;border:none;border-radius:4px;`;
        } else if (reserved === true) {
            btn.style.cssText = `width:50px;height:50px;cursor:pointer;font-weight:bold;
                                 background:#ff4d4d;color:#fff;border:none;border-radius:4px;`;
            btn.onclick = () => togglePlace(index);
        } else {
            btn.style.cssText = `width:50px;height:50px;cursor:pointer;font-weight:bold;
                                 background:#28a745;color:#fff;border:none;border-radius:4px;`;
            btn.onclick = () => togglePlace(index);
        }

        container.appendChild(btn);
    });

    let remaining = reservations[currentKey].filter(p => p !== "confirmed" && p !== true).length;
    left.innerText = "Places restantes : " + remaining + "/10";
}

function togglePlace(index) {
    if (reservations[currentKey][index] !== "confirmed") {
        reservations[currentKey][index] = !reservations[currentKey][index];
    }
    renderPlaces(currentKey.split("-")[0], parseInt(currentKey.split("-")[1]));
}

function validateSelection() {
    let parts = currentKey.split("-");
    let zone = parts[0];
    let table = parts[1];
    let selectedPlaces = [];

    reservations[currentKey].forEach((reserved, index) => {
        if (reserved === true) selectedPlaces.push(index + 1);
    });

    if (selectedPlaces.length === 0) {
        alert("⚠️ Sélectionnez au moins une nouvelle place !");
        return;
    }

    let data = {
        zone: zone,
        table: table,
        places: selectedPlaces
    };

    fetch("/api/reservations", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(async result => {
        if (result.success) {
            alert("✅ Réservation validée pour " + zone + " - Table " + table);

           
            const updated = await fetch(`/api/reservations/${zone}/${parseInt(table)}`)
                .then(res => res.json());

            reservations[updated.key] = updated.places;

            await showZoom(zone);
            renderPlaces(zone, parseInt(table));
        } else {
            alert("❌ Erreur : " + result.message);
        }
    })
    .catch(err => console.error(err));
}

function closeZoom() {
    document.getElementById('zoom-modal').style.display = 'none';
}

function closePlaces() {
    document.getElementById('places-modal').style.display = 'none';
}
</script>
@endsection
