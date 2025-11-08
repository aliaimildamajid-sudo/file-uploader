<!DOCTYPE html>
<html>
<head>
    <title>CSV Uploads</title>
    <style>
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f6d365, #fda085);
            font-family: Arial, sans-serif;
            color: #fff;
        }

        .container {
            background: rgba(0, 0, 0, 0.5);
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            width: 600px;
            max-width: 90%;
        }

        h1, h2 {
            margin-bottom: 20px;
        }

        form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        input[type="file"] {
            padding: 8px;
            border-radius: 6px;
            border: none;
            background-color: rgba(255,255,255,0.2);
            color: #fff;
        }

        input[type="file"]::file-selector-button {
            background-color: #ff7e5f;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            background-color: #feb47b;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            background-color: #ff7e5f;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #feb47b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        th {
            background-color: rgba(0,0,0,0.3);
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Status colors */
        .status-pending { color: orange; font-weight: bold; }
        .status-processing { color: #00f; font-weight: bold; }
        .status-completed { color: #0f0; font-weight: bold; }
        .status-failed { color: #f00; font-weight: bold; }

        p.success-msg {
            color: #00ff00;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>CSV Uploads</h1>

        @if(session('success'))
            <p class="success-msg">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('uploads.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" required>
            <button type="submit">Upload CSV</button>
        </form>

        <h2>Uploaded Files</h2>
                                        <table id="uploads-table">
                                            <thead>
                                                <tr>
                                                    <th>Uploaded Time</th>
                                                    <th>File Name</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($uploads as $upload)
                                                    <tr id="upload-{{ $upload->id }}">
                                                        <td>{{ $upload->created_at->format('Y-m-d H:i:s') }}</td>
                                                        <td>{{ $upload->filename }}</td>
                                                        <td class="status status-{{ $upload->status }}">{{ ucfirst($upload->status) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

    </div>

    <!-- Script for auto-updating status -->
                                        <script>
                                        async function fetchStatuses() {
                                            try {
                                                const response = await fetch("{{ route('uploads.status') }}");
                                                const data = await response.json();

                                                data.forEach(upload => {
                                                    const row = document.querySelector(`#upload-${upload.id} .status`);
                                                    if(row) {
                                                        // Update text
                                                        row.textContent = upload.status.charAt(0).toUpperCase() + upload.status.slice(1);
                                                        
                                                        // Update class for color
                                                        row.className = `status status-${upload.status}`;
                                                    }
                                                });
                                            } catch (error) {
                                                console.error('Error fetching statuses:', error);
                                            }
                                        }

                                        // Poll every 5 seconds
                                        setInterval(fetchStatuses, 5000);
                                        </script>

</body>
</html>
