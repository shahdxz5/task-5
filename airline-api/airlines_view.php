<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Airlines</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .all-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .themain-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 280px;
            overflow: hidden;
        }

        .card-one {
            padding: 15px;
        }

        .card-content h4 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #333;
        }

        .card-content p {
            margin: 4px 0;
            color: #666;
            font-size: 14px;
        }

        .card-content .balance {
            color: #27ae60;
            font-weight: bold;
            font-size: 15px;
        }

        .cta {
            background: #2c3e50;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            width: calc(100% - 30px);
            justify-content: center;
            margin: 0 15px 15px 15px;
            text-decoration: none;
        }

        .cta:hover { background: #1a252f; }

        .cta svg path,
        .cta svg polyline {
            stroke: white;
            fill: none;
            stroke-width: 2;
        }

        #loading {
            text-align: center;
            font-size: 18px;
            color: #888;
            margin-top: 50px;
        }

        #error-msg {
            text-align: center;
            color: red;
            font-size: 16px;
            margin-top: 20px;
            display: none;
        }
    </style>
</head>
<body>

<h1>All Airlines</h1>
<p id="loading">Loading...</p>
<p id="error-msg"></p>

<!-- CARDS START -->
<div class="all-cards" id="cards-container">
    <!-- Cards injected here by JavaScript after API call -->
</div>
<!-- CARDS END -->

<script>
    const API_URL = 'http://localhost/airline-api/airlines.php';

    fetch(API_URL)
        .then(response => response.json())
        .then(result => {
            document.getElementById('loading').style.display = 'none';

            if (result.status !== 'success') {
                showError('API error: ' + result.message);
                return;
            }

            const airlines = result.data;

            if (airlines.length === 0) {
                document.getElementById('cards-container').innerHTML =
                    '<p style="text-align:center;color:#888;">No airlines found.</p>';
                return;
            }

            const container = document.getElementById('cards-container');

            // Same idea as PHP foreach ($runselect as $row) — but in JavaScript
            airlines.forEach(row => {
                container.innerHTML += `
                    <div class="themain-card">
                        <div class="card-one">
                            <div class="card-content">
                                <h4>${row.airline_name}</h4>
                                <p>📞 ${row.phone_number}</p>
                                <p>📍 ${row.address}</p>
                                <p>👤 ${row.contact_person}</p>
                                <p class="balance">💰 $${parseFloat(row.current_balance).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                            </div>
                        </div>
                        <a class="cta" href="airline_detail.php?id=${row.airline_id}">
                            See More..
                            <svg width="20px" height="10px" viewBox="0 0 13 10">
                                <path d="M1,5 L11,5"></path>
                                <polyline points="8 1 12 5 8 9"></polyline>
                            </svg>
                        </a>
                    </div>
                `;
            });
        })
        .catch(err => {
            document.getElementById('loading').style.display = 'none';
            showError('Could not connect to API. Make sure XAMPP is running. Error: ' + err.message);
        });

    function showError(msg) {
        const el = document.getElementById('error-msg');
        el.textContent = msg;
        el.style.display = 'block';
    }
</script>

</body>
</html>
