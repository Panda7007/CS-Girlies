@extends('master')

@push('styles')
<style>
    /* Kontainer untuk Mind Map */
    #mindmap-diagram {
        width: 100%;
        height: 70vh;
        /* Tinggi yang cukup untuk visualisasi */
        background-color: #f7f9fc;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    /* Styling tombol */
    .btn-visualize {
        background-color: var(--bs-primary-blue) !important;
        border-color: var(--bs-primary-blue) !important;
    }
</style>
@endpush

@section('main-panel')



<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 fw-bold mb-3">
            <span class="text-primary" style="color: var(--bs-primary-blue);">💡 Visualisasi</span> Mind Mapping
        </h1>
        <p class="text-muted">Diagram dibuat secara fleksibel berdasarkan data JSON yang dihasilkan oleh AI.</p>
    </div>
</div>

<div class="card shadow-lg border-0 mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-lg-4">
                <label for="jsonInput" class="form-label fw-bold">Data JSON (Output AI):</label>
                <textarea id="jsonInput" class="form-control" rows="15"
                    placeholder="Masukkan JSON data di sini..."></textarea>
                <button class="btn btn-visualize btn-primary mt-3 w-100" onclick="renderMindMap()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-diagram-3 me-2" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M16 14v1a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1v-1a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1ZM7 6h2v4H7V6Zm-3-1v2H1V5h3Zm6 0v2h3V5h-3Z" />
                    </svg>
                    Visualisasikan
                </button>
            </div>

            <div class="col-lg-8">
                <label class="form-label fw-bold">Mind Map:</label>
                <div id="mindmap-diagram"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/gojs/release/go.js"></script>

<script>
    // Data JSON Awal (Contoh Output AI)
    const initialJsonData = {
        "nodeDataArray": [{
                "key": 1,
                "text": "Topik Utama: Mobil F1 2024",
                "category": "Root",
                "fill": "#5a55c2",
                "loc": "0 0"
            },

            {
                "key": 2,
                "text": "Regulasi Aerodinamika",
                "category": "Subtopic",
                "parent": 1,
                "fill": "#007bff",
                "loc": "-200 100"
            },
            {
                "key": 3,
                "text": "Pengaruh Anggaran Tim",
                "category": "Subtopic",
                "parent": 1,
                "fill": "#007bff",
                "loc": "200 100"
            },
            {
                "key": 4,
                "text": "Strategi Ban Pirelli",
                "category": "Subtopic",
                "parent": 1,
                "fill": "#007bff",
                "loc": "-200 -100"
            },

            {
                "key": 5,
                "text": "Desain Sidepod Baru",
                "category": "Detail",
                "parent": 2,
                "fill": "#28a745",
                "loc": "-350 150"
            },
            {
                "key": 6,
                "text": "Dampak Cost Cap 2024",
                "category": "Detail",
                "parent": 3,
                "fill": "#28a745",
                "loc": "350 150"
            },
            {
                "key": 7,
                "text": "Degradasi pada High-Temp",
                "category": "Detail",
                "parent": 4,
                "fill": "#28a745",
                "loc": "-350 -150"
            }
        ]
    };

    // Tampilkan data JSON awal di textarea
    document.getElementById('jsonInput').value = JSON.stringify(initialJsonData, null, 2);

    let myDiagram = null;

    function initMindMap() {
        const $ = go.GraphObject.make; // Fungsi untuk membuat objek GoJS

        // Buat instance Diagram
        myDiagram = $(go.Diagram, "mindmap-diagram", {
            initialAutoScale: go.Diagram.Uniform, // Atur skala diagram agar pas di layar
            initialContentAlignment: go.Spot.Center,
            "undoManager.isEnabled": true,
            layout: $(go.TreeLayout, {
                arrangement: go.TreeLayout.ArrangementRadial, // Gunakan layout Radial/MindMap
                angle: 90,
                layerSpacing: 35
            })
        });

        // ----------------------------------------------------
        // 1. Template Node (Desain Kotak Informasi)
        // ----------------------------------------------------
        myDiagram.nodeTemplate =
            $(go.Node, "Auto", {
                    locationSpot: go.Spot.Center
                },

                // Shape latar belakang
                $(go.Shape, "RoundedRectangle", {
                        fill: "white",
                        stroke: "#ccc",
                        strokeWidth: 2
                    },
                    // Binding untuk mengisi warna dari data (jika ada)
                    new go.Binding("fill", "fill"),
                    // Mengubah bentuk untuk Root Node
                    new go.Binding("figure", "category", (c) => c === "Root" ? "Circle" : "RoundedRectangle")
                ),

                // Text Block
                $(go.TextBlock, {
                        margin: 10,
                        font: "14px Roboto, sans-serif",
                        stroke: "white"
                    },
                    // Binding teks
                    new go.Binding("text", "text"),
                    // Atur warna teks
                    new go.Binding("stroke", "category", (c) => c === "Root" || c === "Subtopic" ? "white" : "black")
                )
            );

        // ----------------------------------------------------
        // 2. Template Link (Garis Penghubung)
        // ----------------------------------------------------
        myDiagram.linkTemplate =
            $(go.Link, {
                    routing: go.Link.AvoidsNodes,
                    corner: 5
                },
                $(go.Shape, {
                    strokeWidth: 2,
                    stroke: "#333"
                })
            );

        // Panggil fungsi untuk mengisi data pertama kali
        renderMindMap();
    }

    // Fungsi Utama untuk Merender Mind Map dari JSON
    function renderMindMap() {
        const jsonText = document.getElementById('jsonInput').value;
        let data = {};

        try {
            data = JSON.parse(jsonText);
        } catch (e) {
            alert("Error: JSON tidak valid. Silakan periksa formatnya.");
            return;
        }

        if (!myDiagram) {
            initMindMap();
            return;
        }

        // Jika data mengandung parent, gunakan Model Hierarkis (TreeModel)
        if (data.nodeDataArray && data.nodeDataArray.some(n => n.parent !== undefined)) {
            const model = new go.TreeModel(data.nodeDataArray);
            myDiagram.model = model;
        } else {
            // Jika tidak ada parent, gunakan Model Biasa (GraphLinksModel)
            const model = new go.GraphLinksModel(data.nodeDataArray, data.linkDataArray);
            myDiagram.model = model;
        }

        // Center view
        myDiagram.commandHandler.resetView();
    }

    // Initialize the map when the script loads
    document.addEventListener('DOMContentLoaded', initMindMap);
</script>
@endpush