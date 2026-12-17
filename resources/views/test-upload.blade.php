<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Upload</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #333; }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="file"] {
            border: 2px dashed #ddd;
            padding: 20px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }
        button {
            background: #059669;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #047857;
        }
        #result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            display: none;
        }
        .success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
            display: block !important;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            display: block !important;
        }
        .info {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
            display: block !important;
        }
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            margin-top: 10px;
        }
        .url {
            color: #059669;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📁 Test File Upload</h1>
        <p>This will test if your upload system is working properly.</p>

        <form id="uploadForm" action="/test-upload-simple" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="document">Choose a file to upload:</label>
                <input type="file" name="document" id="document" required 
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
            </div>
            <button type="submit">📤 Upload File</button>
        </form>

        <div id="result"></div>
    </div>

    <script>
    document.getElementById('uploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const resultDiv = document.getElementById('result');
        
        resultDiv.className = 'info';
        resultDiv.innerHTML = '⏳ Uploading... Please wait.';
        resultDiv.style.display = 'block';
        
        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                resultDiv.className = 'success';
                resultDiv.innerHTML = `
                    ✅ <strong>Upload Successful!</strong><br><br>
                    <strong>File Name:</strong> ${data.name}<br>
                    <strong>File Size:</strong> ${data.size} bytes<br>
                    <strong>MIME Type:</strong> ${data.mime}<br>
                    <strong>Storage Path:</strong> ${data.path}<br>
                    <strong>URL:</strong> <a href="${data.url}" target="_blank" class="url">${data.url}</a><br><br>
                    <pre>${JSON.stringify(data, null, 2)}</pre>
                `;
            } else {
                resultDiv.className = 'error';
                resultDiv.innerHTML = `
                    ❌ <strong>Upload Failed</strong><br><br>
                    Error: ${data.error || 'Unknown error'}<br><br>
                    <pre>${JSON.stringify(data, null, 2)}</pre>
                `;
            }
        } catch (error) {
            resultDiv.className = 'error';
            resultDiv.innerHTML = `
                ❌ <strong>Error</strong><br><br>
                ${error.message}<br><br>
                <pre>${error.stack}</pre>
            `;
        }
    });
    </script>
</body>
</html>