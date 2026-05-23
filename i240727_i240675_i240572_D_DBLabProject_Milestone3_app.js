// app.js — Ivor Paine Memorial Hospital System

// Auto-filter care units when ward is selected
document.addEventListener('DOMContentLoaded', function () {

    // Care unit dependency data
    const careUnitMap = {
        'Ward A': ['CU-A1','CU-A2'], 'Ward B': ['CU-B1','CU-B2'],
        'Ward C': ['CU-C1','CU-C2'], 'Ward D': ['CU-D1','CU-D2'],
        'Ward E': ['CU-E1','CU-E2'], 'Ward F': ['CU-F1','CU-F2'],
        'Ward G': ['CU-G1','CU-G2'], 'Ward H': ['CU-H1','CU-H2'],
        'Ward I': ['CU-I1','CU-I2'], 'Ward J': ['CU-J1','CU-J2'],
        'Ward K': ['CU-K1','CU-K2'], 'Ward L': ['CU-L1','CU-L2'],
        'Ward M': ['CU-M1','CU-M2'], 'Ward N': ['CU-N1','CU-N2'],
        'Ward O': ['CU-O1','CU-O2'],
    };

    const bedMap = {
        'Ward A': ['B101','B102','B103','B104'],
        'Ward B': ['B201','B202','B203','B204'],
        'Ward C': ['B301','B302','B303','B304'],
        'Ward D': ['B401','B402','B403','B404'],
        'Ward E': ['B501','B502','B503','B504'],
        'Ward F': ['B601','B602','B603','B604'],
        'Ward G': ['B701','B702','B703','B704'],
        'Ward H': ['B801','B802','B803','B804'],
        'Ward I': ['B901','B902','B903','B904'],
        'Ward J': ['B1001','B1002','B1003','B1004'],
        'Ward K': ['B1101','B1102','B1103','B1104'],
        'Ward L': ['B1201','B1202','B1203','B1204'],
        'Ward M': ['B1301','B1302','B1303','B1304'],
        'Ward N': ['B1401','B1402','B1403','B1404'],
        'Ward O': ['B1501','B1502','B1503','B1504'],
    };

    const wardSel    = document.querySelector('select[name="WardName"]');
    const cuSel      = document.querySelector('select[name="CareUnitNo"]');
    const bedSel     = document.querySelector('select[name="BedNo"]');

    if (wardSel && cuSel) {
        wardSel.addEventListener('change', function () {
            const ward = this.value;
            // Filter care units
            cuSel.innerHTML = '<option value="">-- Select Care Unit --</option>';
            if (careUnitMap[ward]) {
                careUnitMap[ward].forEach(cu => {
                    cuSel.innerHTML += `<option value="${cu}">${cu}</option>`;
                });
            }
            // Filter beds
            if (bedSel) {
                bedSel.innerHTML = '<option value="">-- Select Bed --</option>';
                if (bedMap[ward]) {
                    bedMap[ward].forEach(b => {
                        bedSel.innerHTML += `<option value="${b}">${b}</option>`;
                    });
                }
            }
        });
    }

    // Confirm on all delete buttons
    document.querySelectorAll('button.btn-danger').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this record?')) {
                e.preventDefault();
            }
        });
    });

    // Highlight active nav link
    const page = window.location.pathname.split('/').pop();
    document.querySelectorAll('nav a').forEach(a => {
        if (a.getAttribute('href') === page) a.classList.add('active');
    });
});
