        const pdfUpload = document.getElementById('pdfUpload');
        const uploadSection = document.getElementById('uploadSection');
        const fileInfoSection = document.getElementById('fileInfoSection');
        const fileNameDisplay = document.getElementById('fileName');
        const fileSizeDisplay = document.getElementById('fileSize');
        const btnRemoveFile = document.getElementById('btnRemoveFile');
        const btnSummarize = document.getElementById('btnSummarize');
        const submitForm = document.getElementById('SubmitForm');
     
        
        const loadingSection = document.getElementById('loadingSection');
        const summarySection = document.getElementById('summarySection');
        const btnStartOver = document.getElementById('btnStartOver');

        let selectedFile = null;
        let fileName = '';
        let base64File = '';



       
            
        // Helper to format file size
        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        // Handle File Selection
        pdfUpload.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            fileName = file.name;
            base64File = '';
            const reader = new FileReader();

            reader.onload = function(event) {
                const base64Files = event.target.result; // ✅ This is the Base64 string
                base64File = base64Files;


                

                // You can also update your UI here
                fileNameDisplay.textContent = file.name;
                fileSizeDisplay.textContent = formatBytes(file.size);

                // Toggle UI states
                uploadSection.classList.add('hidden');
                fileInfoSection.classList.remove('hidden');
                fileInfoSection.classList.add('flex');

                // Enable button
                btnSummarize.disabled = false;
            };

            reader.readAsDataURL(file); // Start reading the file
        });

        // Handle File Removal
        btnRemoveFile.addEventListener('click', function() {
            pdfUpload.value = ''; // Clear the input
            
            // Toggle UI states back
            fileInfoSection.classList.add('hidden');
            fileInfoSection.classList.remove('flex');
            uploadSection.classList.remove('hidden');
            
            // Disable button
            btnSummarize.disabled = true;
        });

        // Handle Summarize Action
        btnSummarize.addEventListener('click', function() {
            // Hide file info and summarize button
            fileInfoSection.classList.add('hidden');
            fileInfoSection.classList.remove('flex');
            btnSummarize.classList.add('hidden');

            // Show loading state
            loadingSection.classList.remove('hidden');
            loadingSection.classList.add('flex');

            
            
            submitForm.submit();

            
        });

        // Handle Start Over Action
        btnStartOver.addEventListener('click', function() {
            // Reset everything
            pdfUpload.value = '';
            
            summarySection.classList.add('hidden');
            btnSummarize.classList.remove('hidden');
            btnSummarize.disabled = true;
            
            uploadSection.classList.remove('hidden');
        });

        // Optional: Add drag and drop visual feedback
        const dropZone = uploadSection.querySelector('label');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults (e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.add('border-indigo-500', 'bg-indigo-100');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.classList.remove('border-indigo-500', 'bg-indigo-100');
            }, false);
        });

        dropZone.addEventListener('drop', (e) => {
            let dt = e.dataTransfer;
            let files = dt.files;
            
            
            if(files.length > 0) {
                pdfUpload.files = files;
                // Trigger change event manually
                const event = new Event('change');
                pdfUpload.dispatchEvent(event);
            }
        }, false);