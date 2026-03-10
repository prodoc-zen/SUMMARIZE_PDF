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
            
            <div id="summarySection" class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <i class="ph-fill ph-sparkle text-amber-500"></i>
                        AI Summary
                    </h3>
                    <div class="flex gap-2">
                        <button class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors tooltip" title="Copy to clipboard">
                            <i class="ph ph-copy text-lg"></i>
                        </button>
                        <button class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors tooltip" title="Download TXT">
                            <i class="ph ph-download-simple text-lg"></i>
                        </button>
                    </div>
                </div>
                
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 text-slate-700 text-sm leading-relaxed space-y-4 shadow-inner">
                    <p>{{!! nl2br(e($answerText)) !!}}</p>
                </div>

                <button id="btnStartOver" class="w-full mt-4 bg-white border-2 border-slate-200 hover:border-indigo-600 hover:text-indigo-600 text-slate-600 px-6 py-3 rounded-xl text-sm font-semibold transition-all">
                    Summarize Another Document
                </button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/uploadpdf.js') }}"></script>
</body>
</html>

















            