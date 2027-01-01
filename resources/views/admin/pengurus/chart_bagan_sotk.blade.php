<script type="text/javascript">
    $(document).ready(function() {
        function loadHighcharts(strukturPemerintah, strukturSotk) {
            Highcharts.chart('container', {
                chart: {
                    height: 600,
                    inverted: true
                },
                plotOptions: {
                    organization: {
                        nodePadding: 20,
                        hangingIndent: 30
                    }
                },
                title: {
                    text: 'Struktur Organisasi {{ ucwords(setting('sebutan_pemerintah_desa')) }}'
                },
                accessibility: {
                    point: {
                        descriptionFormatter: function (point) {
                            if (!point.toNode) {
                                return `${point.index}. ${point.fromNode.name}.`;
                            }

                            const nodeName = point.toNode.name;
                            const nodeId = point.toNode.id;

                            const nodeDesc = nodeName === nodeId
                                ? nodeName
                                : `${nodeName}, ${nodeId}`;

                            const parentDesc = point.fromNode.id;

                            return `${point.index}. ${nodeDesc}, reports to ${parentDesc}.`;
                        }
                    }
                },
                series: [{
                    type: 'organization',
                    name: "{{ ucwords(setting('sebutan_desa') . ' ' . $desa['nama_desa']) }}",
                    keys: ['from', 'to'],
                    data: strukturSotk,
                    levels: [{
                        level: 0,
                        color: 'gold',
                        dataLabels: {
                            color: 'black'
                        },
                        height: 25
                    }, {
                        level: 1,
                        color: 'MediumTurquoise',
                        dataLabels: {
                            color: 'white'
                        },
                        height: 25
                    }, {
                        level: 2,
                        color: '#980104',
                        dataLabels: {
                            color: 'white'
                        },
                        height: 25
                    }, {
                        level: 4,
                        color: '#359154',
                        dataLabels: {
                            color: 'white'
                        },
                        height: 25
                    }],

                    linkColor: "#ccc",
                    linkLineWidth: 2,
                    linkRadius: 0,
                    nodes: strukturPemerintah,
                    colorByPoint: false,
                    color: '#007ad0',
                    dataLabels: {
                        color: 'white'
                    },
                    shadow: {
                        color: '#ccc',
                        width: 10,
                        offsetX: 0,
                        offsetY: 0
                    },
                    borderColor: 'white',
                    nodeWidth: 75
                }],
                tooltip: {
                    outside: true
                },
                exporting: {
                    allowHTML: true,
                    sourceWidth: 800,
                    sourceHeight: 600
                }
            });
        }

        var strukturPemerintah = [];
        var strukturSotk = [];

        // Highcharts drops image sources whose prefix is not listed here.
        Highcharts.AST.allowedReferences.push('data:image/png;base64,', 'data:image/webp;base64,');

        /**
         * Browsers do not load external files referenced by an SVG that is drawn as an image, which is how
         * Highcharts builds the PNG and JPEG downloads, so the photo has to be part of the chart itself.
         * The original address is kept when the photo cannot be read.
         *
         * Highcharts refuses to download an SVG longer than two million characters, so the photo is scaled down
         * to the size of a node and stored as WebP. Browsers that cannot create WebP return a PNG instead.
         */
        function embedFoto(url) {
            return new Promise(resolve => {
                const foto = new Image();
                foto.crossOrigin = 'anonymous';
                foto.onerror = () => resolve(url);
                foto.onload = () => {
                    try {
                        const skala = Math.min(1, 150 / Math.max(foto.naturalWidth, foto.naturalHeight));
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(foto.naturalWidth * skala));
                        canvas.height = Math.max(1, Math.round(foto.naturalHeight * skala));
                        canvas.getContext('2d').drawImage(foto, 0, 0, canvas.width, canvas.height);
                        resolve(canvas.toDataURL('image/webp', 0.85));
                    } catch (error) {
                        resolve(url);
                    }
                };
                foto.src = url;
            });
        }

        function loadSotk() {
            const apiPemerintah = '{{ url('internal_api/pemerintah') }}';
            const $sotkList = $('#sotk-list');
            $sotkList.html('<p class="text-center">Memuat...</p>');

            $.get(apiPemerintah, async function(response) {
                const pemerintah = response.data;

                if (!pemerintah.length) {
                    $sotkList.html('<p class="py-2 text-center">Tidak ada SOTK yang tersedia</p>');
                    return;
                }

                @if ($ada_bpd)
                    const initialStructure = [
                        {
                            id: 'BPD',
                            color: 'gold',
                            column: 0,
                            offset: '-150'
                        },
                        {
                            id: 'LPM',
                            color: 'gold',
                            column: 0,
                            dataLabels: {
                                color: 'black'
                            },
                            offset: '150'
                        }
                    ];
                    strukturPemerintah.push(...initialStructure);
                    strukturSotk.push(['BPD', 'LPM']);
                @endif

                // An empty column makes Highcharts shrink every node to an unlabelled circle, so the levels in
                // use are mapped onto consecutive columns. Column 0 stays reserved for BPD and LPM when they are drawn.
                const firstColumn = {{ $ada_bpd ? 1 : 0 }};
                const bawahan = id => pemerintah.filter(item => parseInt(item.attributes.atasan) === parseInt(id));

                // Only officials with a superior or a subordinate are drawn, so only their levels may take up a column.
                const tingkatList = [...new Set(
                    pemerintah.filter(item => item.attributes.atasan || bawahan(item.id).length)
                        .map(item => parseInt(item.attributes.bagan_tingkat)).filter(tingkat => tingkat > 0)
                )].sort((a, b) => a - b);

                const daftarId = new Set(pemerintah.map(item => parseInt(item.id)));
                const daftarFoto = await Promise.all(pemerintah.map(item => embedFoto(item.attributes.foto)));

                pemerintah.forEach((item, index) => {
                    const tingkat = parseInt(item.attributes.bagan_tingkat);

                    // Highcharts gives every hanging subordinate its own column and also counts the ones that have
                    // a level, which leaves columns empty. Such a superior shows its subordinates side by side.
                    const adaBawahanBertingkat = bawahan(item.id).some(staf => parseInt(staf.attributes.bagan_tingkat) > 0);
                    const data = {
                        id: parseInt(item.id),
                        title: item.attributes.nama_jabatan,
                        name: item.attributes.nama,
                        image: daftarFoto[index],
                        column: tingkat > 0 ? firstColumn + tingkatList.indexOf(tingkat) : undefined,
                        offset: item.attributes.bagan_offset || undefined,
                        layout: adaBawahanBertingkat ? 'normal' : item.attributes.bagan_layout || undefined,
                        color: item.attributes.bagan_warna || undefined,
                    };

                    strukturPemerintah.push(data);

                    if (item.attributes.atasan) {
                        const atasan = parseInt(item.attributes.atasan);

                        // Highcharts draws an unknown superior as a box labelled with its id. An official whose
                        // superior is inactive or deleted is drawn without a connecting line instead.
                        strukturSotk.push(daftarId.has(atasan) ? [atasan, data.id] : [data.id]);
                    }
                });

                $sotkList.html(`
                    <center>
                        <figure class="highcharts-figure" style="max-width: 100%;">
                            <div id="container" style="max-width: 100%;"></div>
                        </figure>
                    </center>
                `);

                loadHighcharts(strukturPemerintah, strukturSotk);
            });
        }

        loadSotk();
    });
</script>
