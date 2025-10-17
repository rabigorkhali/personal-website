@extends('frontend.layouts.master')

@section('styles')
<style>
    .ai-detector-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 60px 20px;
        min-height: 100vh;
    }

    .detector-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .detector-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #0c4a6e;
        margin-bottom: 15px;
    }

    .detector-header p {
        font-size: 1.1rem;
        color: #64748b;
        max-width: 700px;
        margin: 0 auto;
    }

    .detector-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-bottom: 30px;
    }

    .input-section {
        margin-bottom: 30px;
    }

    .text-input-area {
        width: 100%;
        min-height: 300px;
        padding: 20px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        font-family: 'Roboto', sans-serif;
        resize: vertical;
        transition: border-color 0.3s ease;
    }

    .text-input-area:focus {
        outline: none;
        border-color: #0c4a6e;
    }

    .text-input-area::placeholder {
        color: #94a3b8;
    }

    .char-count {
        text-align: right;
        color: #64748b;
        font-size: 14px;
        margin-top: 8px;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .btn-analyze,
    .btn-humanize {
        flex: 1;
        min-width: 150px;
        padding: 15px 30px;
        background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-analyze:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(12, 74, 110, 0.3);
    }

    .btn-analyze:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
        transform: none;
    }

    .btn-humanize {
        background: linear-gradient(135deg, #7c3aed 0%, #9333ea 100%);
    }

    .btn-humanize:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(124, 58, 237, 0.3);
    }

    .btn-humanize:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
        transform: none;
    }

    .btn-clear {
        padding: 15px 30px;
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .btn-clear:hover {
        background: #e2e8f0;
    }

    .results-section {
        display: none;
    }

    .results-section.show {
        display: block;
        animation: slideIn 0.5s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .result-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 20px;
    }

    .result-header h2 {
        font-size: 1.8rem;
        color: #0f172a;
        margin: 0;
    }

    .overall-score {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .score-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        color: white;
        position: relative;
    }

    .score-circle.human {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .score-circle.ai {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    .score-circle.mixed {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .score-label {
        font-size: 12px;
        font-weight: 500;
        margin-top: 5px;
    }

    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .metric-card {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #0c4a6e;
    }

    .metric-title {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 500;
    }

    .metric-value {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
    }

    .progress-bar {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        margin-top: 8px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #0c4a6e 0%, #0369a1 100%);
        transition: width 0.5s ease;
    }

    .highlighted-text {
        background: #ffffff;
        padding: 25px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        line-height: 1.8;
        font-size: 16px;
        margin-top: 20px;
    }

    .highlighted-text h3 {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: #0f172a;
    }

    .ai-text {
        background: rgba(254, 240, 138, 0.6);
        padding: 2px 6px;
        border-radius: 2px;
        position: relative;
        cursor: pointer;
        box-shadow: 0 0 0 2px rgba(253, 224, 71, 0.3);
    }

    .ai-text:hover::after {
        content: 'Possibly AI Generated';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #1e293b;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        white-space: nowrap;
        margin-bottom: 5px;
    }

    .legend {
        display: flex;
        gap: 20px;
        margin-top: 15px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #475569;
    }

    .legend-box {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }

    .legend-box.ai {
        background: rgba(254, 240, 138, 0.6);
        border: 1px solid rgba(253, 224, 71, 0.5);
    }

    .legend-box.human {
        background: transparent;
    }

    .loading {
        display: none;
        text-align: center;
        padding: 40px;
    }

    .loading.show {
        display: block;
    }

    .spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #e2e8f0;
        border-top: 4px solid #0c4a6e;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .features-section {
        margin-top: 50px;
        padding: 40px;
        background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
        border-radius: 20px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    .feature-item {
        display: flex;
        gap: 15px;
    }

    .feature-icon {
        width: 50px;
        height: 50px;
        background: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #0c4a6e;
        flex-shrink: 0;
    }

    .feature-content h4 {
        font-size: 1.1rem;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .feature-content p {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
    }

    .humanized-section {
        display: none;
        margin-top: 30px;
        padding: 30px;
        background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%);
        border-radius: 15px;
        border: 2px solid #9333ea;
    }

    .humanized-section.show {
        display: block;
        animation: slideIn 0.5s ease;
    }

    .humanized-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .humanized-header h3 {
        color: #7c3aed;
        font-size: 1.5rem;
        margin: 0;
    }

    .humanized-comparison {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .comparison-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .comparison-box h4 {
        color: #374151;
        font-size: 1.1rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .comparison-text {
        color: #1f2937;
        line-height: 1.8;
        font-size: 15px;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .copy-btn {
        margin-top: 15px;
        padding: 10px 20px;
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.2s ease;
    }

    .copy-btn:hover {
        background: #6d28d9;
    }

    .changes-badge {
        display: inline-block;
        padding: 4px 12px;
        background: #10b981;
        color: white;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }

    /* QuillBot-style Category Breakdown */
    .category-breakdown {
        margin-top: 30px;
        padding: 25px;
        background: #f8fafc;
        border-radius: 15px;
        border: 1px solid #e2e8f0;
    }

    .category-breakdown h3 {
        color: #0f172a;
        font-size: 1.3rem;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .category-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .category-item {
        background: white;
        padding: 15px;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .category-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .category-ai {
        border-color: #ef4444;
    }

    .category-ai-refined {
        border-color: #f59e0b;
    }

    .category-human-refined {
        border-color: #3b82f6;
    }

    .category-human {
        border-color: #10b981;
    }

    .category-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 8px;
    }

    .category-value {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .category-ai .category-value {
        color: #ef4444;
    }

    .category-ai-refined .category-value {
        color: #f59e0b;
    }

    .category-human-refined .category-value {
        color: #3b82f6;
    }

    .category-human .category-value {
        color: #10b981;
    }

    .category-bar {
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .category-fill {
        height: 100%;
        transition: width 0.8s ease;
        border-radius: 10px;
    }

    .category-ai .category-fill {
        background: #ef4444;
    }

    .category-ai-refined .category-fill {
        background: #f59e0b;
    }

    .category-human-refined .category-fill {
        background: #3b82f6;
    }

    .category-human .category-fill {
        background: #10b981;
    }

    @media (max-width: 768px) {
        .category-grid {
            grid-template-columns: 1fr;
        }
        .humanized-comparison {
            grid-template-columns: 1fr;
        }
        .detector-header h1 {
            font-size: 2rem;
        }

        .detector-card {
            padding: 25px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-analyze {
            width: 100%;
        }

        .result-header {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
@endsection

@section('content')
<div class="ai-detector-container">
    <div class="detector-header">
        <h1>🤖 Free AI Text Detector</h1>
        <p>Advanced AI detection tool powered by QuillBot-inspired algorithms. Uses perplexity and burstiness analysis to identify AI-generated content with precision. Minimum 80 words required.</p>
    </div>

    <div class="detector-card">
        <div class="input-section">
            <textarea 
                id="textInput" 
                class="text-input-area" 
                placeholder="Paste your text here to analyze if it's AI-generated or human-written. Minimum 80 words (approximately 400 characters) required for accurate analysis like QuillBot..."
            ></textarea>
            <div class="char-count">
                <span id="charCount">0</span> characters
            </div>
        </div>

        <div class="action-buttons">
            <button id="analyzeBtn" class="btn-analyze" disabled>
                <i class="bi bi-cpu"></i> Analyze Text
            </button>
            <button id="humanizeBtn" class="btn-humanize" disabled>
                <i class="bi bi-magic"></i> Humanize Text
            </button>
            <button id="clearBtn" class="btn-clear">
                <i class="bi bi-x-circle"></i> Clear
            </button>
        </div>

        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p>Analyzing your text with advanced AI detection algorithms...</p>
        </div>

        <div class="results-section" id="resultsSection">
            <div class="result-header">
                <h2>Analysis Results</h2>
                <div class="overall-score">
                    <div id="scoreCircle" class="score-circle">
                        <div>
                            <span id="scorePercentage">0</span>%
                            <div class="score-label" id="scoreLabel">AI Generated</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-title">AI Probability</div>
                    <div class="metric-value" id="aiProbability">0%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="aiProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-title">Human Probability</div>
                    <div class="metric-value" id="humanProbability">0%</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="humanProgress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-title">Sentences Analyzed</div>
                    <div class="metric-value" id="sentenceCount">0</div>
                </div>
                <div class="metric-card">
                    <div class="metric-title">Words Analyzed</div>
                    <div class="metric-value" id="wordCount">0</div>
                </div>
            </div>

            <!-- QuillBot-style 4-category breakdown -->
            <div class="category-breakdown">
                <h3>Content Classification</h3>
                <div class="category-grid">
                    <div class="category-item category-ai">
                        <div class="category-label">AI-generated</div>
                        <div class="category-value" id="catAiGenerated">0%</div>
                        <div class="category-bar">
                            <div class="category-fill" id="catAiGeneratedBar" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="category-item category-ai-refined">
                        <div class="category-label">AI-generated & AI-refined</div>
                        <div class="category-value" id="catAiRefined">0%</div>
                        <div class="category-bar">
                            <div class="category-fill" id="catAiRefinedBar" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="category-item category-human-refined">
                        <div class="category-label">Human-written & AI-refined</div>
                        <div class="category-value" id="catHumanRefined">0%</div>
                        <div class="category-bar">
                            <div class="category-fill" id="catHumanRefinedBar" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="category-item category-human">
                        <div class="category-label">Human-written</div>
                        <div class="category-value" id="catHuman">0%</div>
                        <div class="category-bar">
                            <div class="category-fill" id="catHumanBar" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="highlighted-text">
                <h3>Highlighted Analysis</h3>
                <div id="highlightedContent"></div>
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-box ai"></div>
                        <span>Likely AI-Generated</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box human"></div>
                        <span>Likely Human-Written</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="humanized-section" id="humanizedSection">
            <div class="humanized-header">
                <h3>✨ Humanized Text</h3>
                <span class="changes-badge" id="changesBadge">0% changed</span>
            </div>
            <div class="humanized-comparison">
                <div class="comparison-box">
                    <h4>
                        <i class="bi bi-robot"></i> Original Text
                    </h4>
                    <div class="comparison-text" id="originalText"></div>
                </div>
                <div class="comparison-box">
                    <h4>
                        <i class="bi bi-person-check"></i> Humanized Text
                    </h4>
                    <div class="comparison-text" id="humanizedText"></div>
                    <button class="copy-btn" id="copyHumanizedBtn">
                        <i class="bi bi-clipboard"></i> Copy Humanized Text
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="features-section">
        <div class="detector-header">
            <h2>Why Use Our AI Text Detector?</h2>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">🎯</div>
                <div class="feature-content">
                    <h4>High Accuracy</h4>
                    <p>Advanced algorithms analyze text patterns, vocabulary, and structure to provide accurate detection results.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⚡</div>
                <div class="feature-content">
                    <h4>Instant Results</h4>
                    <p>Get immediate analysis without waiting. Our tool processes your text in seconds.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎨</div>
                <div class="feature-content">
                    <h4>Visual Highlighting</h4>
                    <p>See exactly which parts of your text are likely AI-generated with color-coded highlighting.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <div class="feature-content">
                    <h4>Detailed Metrics</h4>
                    <p>Comprehensive statistics including AI probability, word count, and sentence analysis.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔒</div>
                <div class="feature-content">
                    <h4>100% Free</h4>
                    <p>Completely free to use with no hidden costs, registration, or credit card required.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🌐</div>
                <div class="feature-content">
                    <h4>No Data Storage</h4>
                    <p>Your text is analyzed in real-time and not stored on our servers, ensuring complete privacy.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // AI Detection with AJAX and PHP Backend
    const textInput = document.getElementById('textInput');
    const charCount = document.getElementById('charCount');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const humanizeBtn = document.getElementById('humanizeBtn');
    const clearBtn = document.getElementById('clearBtn');
    const loading = document.getElementById('loading');
    const resultsSection = document.getElementById('resultsSection');
    const humanizedSection = document.getElementById('humanizedSection');

    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    // Character count and word count
    textInput.addEventListener('input', function() {
        const count = this.value.length;
        const wordCount = this.value.trim().split(/\s+/).filter(w => w.length > 0).length;
        charCount.textContent = count + ' (' + wordCount + ' words)';
        analyzeBtn.disabled = wordCount < 80; // QuillBot requires 80 words
        humanizeBtn.disabled = count < 10;
    });

    // Clear button
    clearBtn.addEventListener('click', function() {
        textInput.value = '';
        charCount.textContent = '0';
        analyzeBtn.disabled = true;
        humanizeBtn.disabled = true;
        resultsSection.classList.remove('show');
        humanizedSection.classList.remove('show');
    });

    // Analyze button
    analyzeBtn.addEventListener('click', function() {
        analyzeText();
    });

    // Humanize button
    humanizeBtn.addEventListener('click', function() {
        humanizeText();
    });

    function analyzeText() {
        const text = textInput.value.trim();
        const wordCount = text.split(/\s+/).filter(w => w.length > 0).length;
        
        if (wordCount < 80) {
            alert('Please enter at least 80 words (approximately 400 characters) for accurate analysis, similar to QuillBot\'s requirement.');
            return;
        }

        // Show loading
        loading.classList.add('show');
        resultsSection.classList.remove('show');
        analyzeBtn.disabled = true;

        // Make AJAX request to backend
        fetch('{{ route("api.analyze-ai-text") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ text: text })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                displayResults(data);
            } else {
                throw new Error(data.message || 'Analysis failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while analyzing the text. Please try again.');
        })
        .finally(() => {
            loading.classList.remove('show');
            analyzeBtn.disabled = textInput.value.length < 50;
        });
    }

    function displayResults(analysis) {
        // Update score circle
        const scoreCircle = document.getElementById('scoreCircle');
        const scorePercentage = document.getElementById('scorePercentage');
        const scoreLabel = document.getElementById('scoreLabel');
        
        const aiProb = parseFloat(analysis.aiProbability);
        const humanProb = parseFloat(analysis.humanProbability);
        
        if (aiProb >= 70) {
            scoreCircle.className = 'score-circle ai';
            scoreLabel.textContent = 'AI Generated';
            scorePercentage.textContent = Math.round(aiProb);
        } else if (aiProb >= 40) {
            scoreCircle.className = 'score-circle mixed';
            scoreLabel.textContent = 'Mixed Content';
            scorePercentage.textContent = Math.round(aiProb);
        } else {
            scoreCircle.className = 'score-circle human';
            scoreLabel.textContent = 'Human Written';
            scorePercentage.textContent = Math.round(humanProb);
        }
        
        // Update metrics
        document.getElementById('aiProbability').textContent = Math.round(aiProb) + '%';
        document.getElementById('humanProbability').textContent = Math.round(analysis.humanProbability) + '%';
        document.getElementById('sentenceCount').textContent = analysis.sentenceCount;
        document.getElementById('wordCount').textContent = analysis.wordCount;
        
        // Update progress bars with animation
        setTimeout(() => {
            document.getElementById('aiProgress').style.width = aiProb + '%';
            document.getElementById('humanProgress').style.width = analysis.humanProbability + '%';
        }, 100);
        
        // Update QuillBot-style category breakdown
        if (analysis.categoryBreakdown) {
            document.getElementById('catAiGenerated').textContent = analysis.categoryBreakdown.aiGenerated + '%';
            document.getElementById('catAiRefined').textContent = analysis.categoryBreakdown.aiGeneratedAiRefined + '%';
            document.getElementById('catHumanRefined').textContent = analysis.categoryBreakdown.humanWrittenAiRefined + '%';
            document.getElementById('catHuman').textContent = analysis.categoryBreakdown.humanWritten + '%';
            
            setTimeout(() => {
                document.getElementById('catAiGeneratedBar').style.width = analysis.categoryBreakdown.aiGenerated + '%';
                document.getElementById('catAiRefinedBar').style.width = analysis.categoryBreakdown.aiGeneratedAiRefined + '%';
                document.getElementById('catHumanRefinedBar').style.width = analysis.categoryBreakdown.humanWrittenAiRefined + '%';
                document.getElementById('catHumanBar').style.width = analysis.categoryBreakdown.humanWritten + '%';
            }, 200);
        }
        
        // Highlight text
        const highlightedContent = document.getElementById('highlightedContent');
        let highlightedHtml = '';
        
        console.log('Analysis Results:', analysis);
        console.log('Total sentences:', analysis.sentences.length);
        console.log('AI sentences detected:', analysis.aiSentences.length);
        console.log('AI sentence indices:', analysis.aiSentences);
        
        analysis.sentences.forEach((sentence, index) => {
            // Escape HTML to prevent XSS
            const escapedSentence = escapeHtml(sentence);
            
            if (analysis.aiSentences.includes(index)) {
                highlightedHtml += `<span class="ai-text">${escapedSentence}</span> `;
            } else {
                highlightedHtml += `${escapedSentence} `;
            }
        });
        
        highlightedContent.innerHTML = highlightedHtml;
        
        // Show results with animation
        resultsSection.classList.add('show');
        
        // Smooth scroll to results
        setTimeout(() => {
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
        
        // Debug: Check if highlighting was applied
        const highlightedElements = document.querySelectorAll('.ai-text');
        console.log('Highlighted elements found:', highlightedElements.length);
    }

    function humanizeText() {
        const text = textInput.value.trim();
        
        if (text.length < 10) {
            alert('Please enter at least 10 characters to humanize.');
            return;
        }

        // Show loading
        loading.classList.add('show');
        humanizedSection.classList.remove('show');
        humanizeBtn.disabled = true;

        // Make AJAX request to backend
        fetch('{{ route("api.humanize-ai-text") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ text: text })
        })
        .then(response => response.json())
        .then(data => {
            loading.classList.remove('show');
            humanizeBtn.disabled = false;
            
            if (data.error) {
                alert(data.message || 'An error occurred while humanizing the text.');
                return;
            }
            
            // Display humanized results
            displayHumanizedResults(data);
        })
        .catch(error => {
            console.error('Error:', error);
            loading.classList.remove('show');
            humanizeBtn.disabled = false;
            alert('Failed to humanize text. Please try again.');
        });
    }

    function displayHumanizedResults(data) {
        // Update original text
        document.getElementById('originalText').textContent = data.original;
        
        // Update humanized text
        document.getElementById('humanizedText').textContent = data.humanized;
        
        // Update changes badge
        document.getElementById('changesBadge').textContent = data.changes_made + '% changed';
        
        // Show results with animation
        humanizedSection.classList.add('show');
        
        // Smooth scroll to results
        setTimeout(() => {
            humanizedSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    }

    // Copy humanized text button
    document.getElementById('copyHumanizedBtn').addEventListener('click', function() {
        const humanizedText = document.getElementById('humanizedText').textContent;
        
        navigator.clipboard.writeText(humanizedText).then(() => {
            // Change button text temporarily
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="bi bi-check-circle"></i> Copied!';
            this.style.background = '#10b981';
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.background = '#7c3aed';
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy:', err);
            alert('Failed to copy text. Please copy manually.');
        });
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Add Enter key support for textarea
    textInput.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'Enter') {
            if (this.value.trim().length >= 50) {
                analyzeText();
            }
        }
    });
</script>
@endsection

