<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Summarizer AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        /* Custom animation for the processing state */
        @keyframes pulse-ring {
            0% { transform: scale(0.8); box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(79, 70, 229, 0); }
            100% { transform: scale(0.8); box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
        }
        .animate-pulse-ring {
            animation: pulse-ring 2s infinite;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">

    <div class="bg-white rounded-3xl shadow-xl w-full max-w-3xl overflow-hidden border border-slate-100">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-8 py-8 text-white text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 backdrop-blur-sm">
                <i class="ph ph-file-pdf text-3xl text-white"></i>
            </div>
            <h2 class="text-3xl font-bold tracking-tight">Document Summarizer</h2>
            <p class="text-indigo-100 text-sm mt-2 max-w-lg mx-auto">Upload any PDF document, and our AI will extract the key points and provide a concise summary in seconds.</p>
        </div>

        <div class="p-8 space-y-8">
            
            <!-- Upload Section -->
            <div id="uploadSection" class="transition-all duration-300">
                <label for="pdfUpload" class="group flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-indigo-200 bg-indigo-50/50 rounded-2xl cursor-pointer hover:bg-indigo-50 hover:border-indigo-400 transition-all">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <div class="p-4 bg-white rounded-full shadow-sm mb-4 group-hover:scale-110 transition-transform">
                            <i class="ph ph-upload-simple text-3xl text-indigo-500"></i>
                        </div>
                        <p class="mb-2 text-sm text-slate-600 font-medium"><span class="text-indigo-600 font-semibold">Click to upload</span> or drag and drop</p>
                        <p class="text-xs text-slate-500">PDF documents only (Max 10MB)</p>
                    </div>
                    
                    
                </label>
            </div>

            <!-- File Selected State (Hidden by default) -->
            <div id="fileInfoSection" class="hidden bg-slate-50 border border-slate-200 rounded-2xl p-4 flex items-center justify-between transition-all">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-red-100 text-red-600 rounded-xl">
                        <i class="ph-fill ph-file-pdf text-2xl"></i>
                    </div>
                    <div>
                        <p id="fileName" class="text-sm font-semibold text-slate-800 line-clamp-1">document_name.pdf</p>
                        <p id="fileSize" class="text-xs text-slate-500">2.4 MB</p>
                    </div>
                </div>
                <button id="btnRemoveFile" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                    <i class="ph ph-trash text-lg"></i>
                </button>
            </div>
            

            <form id="SubmitForm" action="{{ route('upload.pdf') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input id="pdfUpload" name="pdfFile" type="file" class="hidden" accept=".pdf" />  <!-- moved inside -->
                <button id="btnSummarize" disabled class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white px-6 py-4 rounded-xl text-base font-bold transition-all shadow-sm focus:ring-4 focus:ring-indigo-200 flex items-center justify-center gap-2">
                    <i class="ph ph-magic-wand text-xl"></i>
                    <span>Generate Summary</span>
                </button>
            </form>
            <!-- Action Button -->

            <input type="hidden" id="base64FileInput" name="base64FileInput" value="">
            <!-- Loading State (Hidden by default) -->
            <div id="loadingSection" class="hidden flex-col items-center justify-center py-12 space-y-4">
                <div class="relative flex items-center justify-center w-16 h-16">
                    <div class="absolute w-full h-full bg-indigo-100 rounded-full animate-pulse-ring"></div>
                    <i class="ph ph-brain text-3xl text-indigo-600 relative z-10 animate-bounce"></i>
                </div>
                <div class="text-center">
                    <p class="text-indigo-600 font-semibold">Analyzing Document...</p>
                    <p class="text-xs text-slate-500 mt-1">Extracting key concepts and summarizing content.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/uploadpdf.js') }}"></script>
    
    
</body>
</html>