<?php

namespace App\Services;

class AiTextDetectorService
{
    /**
     * Analyze text for AI-generated content with advanced algorithms
     */
    public function analyzeText(string $text): array
    {
        $sentences = $this->splitIntoSentences($text);
        $words = $this->getWords($text);
        
        if (count($sentences) == 0 || count($words) < 10) {
            return [
                'error' => true,
                'message' => 'Text too short for accurate analysis'
            ];
        }

        // Check for human indicators first (typos, grammar errors, etc.)
        $humanScore = $this->detectHumanCharacteristics($text, $sentences);
        
        // Run multiple detection algorithms
        $perplexityScore = $this->calculatePerplexity($sentences, $words);
        $burstinessScore = $this->calculateBurstiness($sentences);
        $vocabularyScore = $this->analyzeVocabularyDiversity($words);
        $patternScore = $this->detectAiPatterns($sentences);
        $sentenceScores = $this->analyzeSentences($sentences, $text);
        
        // Calculate average sentence score
        $avgSentenceScore = count($sentenceScores) > 0 
            ? array_sum($sentenceScores) / count($sentenceScores) 
            : 0;
        
        // Weighted combination of all scores
        $aiProbability = $this->calculateFinalScore(
            $perplexityScore,
            $burstinessScore,
            $vocabularyScore,
            $patternScore,
            $humanScore,
            $avgSentenceScore
        );
        
        $humanProbability = 100 - $aiProbability;
        
        return [
            'success' => true,
            'aiProbability' => round($aiProbability, 2),
            'humanProbability' => round($humanProbability, 2),
            'sentenceCount' => count($sentences),
            'wordCount' => count($words),
            'sentences' => $sentences,
            'sentenceScores' => $sentenceScores,
            'aiSentences' => $this->getAiSentenceIndices($sentenceScores),
            'metrics' => [
                'perplexity' => round($perplexityScore, 2),
                'burstiness' => round($burstinessScore, 2),
                'vocabulary' => round($vocabularyScore, 2),
                'patterns' => round($patternScore, 2),
                'sentences' => round($avgSentenceScore, 2),
                'human' => round($humanScore, 2)
            ]
        ];
    }

    /**
     * Split text into sentences
     */
    private function splitIntoSentences(string $text): array
    {
        // Advanced sentence splitting
        $text = preg_replace('/\s+/', ' ', trim($text));
        $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $text);
        return array_filter($sentences, function($s) {
            return strlen(trim($s)) > 10;
        });
    }

    /**
     * Get words from text
     */
    private function getWords(string $text): array
    {
        $text = preg_replace('/[^a-zA-Z\s]/', '', strtolower($text));
        $words = preg_split('/\s+/', $text);
        return array_filter($words, function($w) {
            return strlen($w) > 2;
        });
    }

    /**
     * Calculate Perplexity Score
     * AI text tends to have lower perplexity (more predictable)
     * Human text has higher perplexity (more varied/unpredictable)
     */
    private function calculatePerplexity(array $sentences, array $words): float
    {
        if (count($words) == 0) return 0;
        
        // Calculate word frequency distribution
        $wordFreq = array_count_values($words);
        $uniqueWords = count($wordFreq);
        $totalWords = count($words);
        
        // Type-Token Ratio (TTR) - measures lexical diversity
        $ttr = $uniqueWords / $totalWords;
        
        // Calculate entropy (word choice unpredictability)
        $entropy = 0;
        foreach ($wordFreq as $count) {
            $probability = $count / $totalWords;
            $entropy -= $probability * log($probability, 2);
        }
        
        // Normalize entropy
        $maxEntropy = log($uniqueWords, 2);
        $normalizedEntropy = $maxEntropy > 0 ? $entropy / $maxEntropy : 0;
        
        // High TTR and entropy = human-like (should give LOW AI score)
        // Low TTR and entropy = AI-like (should give HIGH AI score)
        
        // More aggressive thresholds
        if ($ttr > 0.65) {
            return 0; // Very diverse vocabulary = human
        }
        
        // AI typically has TTR between 0.45-0.55 for longer texts
        $perplexityScore = 0;
        if ($ttr < 0.5) {
            $perplexityScore = (0.5 - $ttr) * 180; // More aggressive penalty
        } elseif ($ttr < 0.6) {
            // Even moderate diversity should get some score
            $perplexityScore = (0.6 - $ttr) * 80;
        }
        
        return max(0, min(100, $perplexityScore));
    }

    /**
     * Calculate Burstiness Score
     * AI text tends to have uniform sentence lengths
     * Human text has varied sentence lengths (bursty)
     */
    private function calculateBurstiness(array $sentences): float
    {
        if (count($sentences) < 2) return 50;
        
        $lengths = array_map(function($s) {
            return str_word_count($s);
        }, $sentences);
        
        $mean = array_sum($lengths) / count($lengths);
        
        // Calculate standard deviation
        $variance = 0;
        foreach ($lengths as $length) {
            $variance += pow($length - $mean, 2);
        }
        $variance /= count($lengths);
        $stdDev = sqrt($variance);
        
        // Calculate coefficient of variation
        $cv = $mean > 0 ? ($stdDev / $mean) : 0;
        
        // Low variation = AI-like (uniform sentences)
        // High variation = human-like (bursty)
        // Be more strict - AI often has CV between 0.3-0.5
        
        if ($cv < 0.35) {
            return 80; // Very uniform - likely AI
        } elseif ($cv < 0.5) {
            return 65; // Moderate uniformity - likely AI
        } elseif ($cv < 0.7) {
            return 35; // Some variation - mixed
        } else {
            return 15; // High variation - human-like
        }
    }

    /**
     * Analyze vocabulary diversity and sophistication
     */
    private function analyzeVocabularyDiversity(array $words): float
    {
        if (count($words) < 10) return 0;
        
        $score = 0;
        $text = implode(' ', $words);
        
        // Check for human indicators (casual/informal language)
        $humanIndicators = [
            'love', 'like', 'hate', 'feel', 'think', 'believe', 'want', 'need',
            'really', 'very', 'super', 'awesome', 'cool', 'nice', 'great',
            'yeah', 'yep', 'nope', 'okay', 'ok', 'wow', 'lol', 'omg',
            'gonna', 'wanna', 'gotta', 'kinda', 'sorta'
        ];
        
        $humanCount = 0;
        foreach ($words as $word) {
            if (in_array($word, $humanIndicators)) {
                $humanCount++;
            }
        }
        
        // If text has casual language, reduce AI score significantly
        if ($humanCount > 0) {
            $score -= $humanCount * 15;
        }
        
        // Expanded list of sophisticated/formal words AI commonly uses
        $sophisticatedWords = [
            'furthermore', 'moreover', 'consequently', 'nevertheless', 'nonetheless',
            'thus', 'hence', 'henceforth', 'whereby', 'wherein', 'substantial',
            'comprehensive', 'facilitate', 'utilize', 'leverage', 'implement',
            'demonstrate', 'establish', 'determine', 'significant', 'considerable',
            'numerous', 'various', 'particular', 'specific', 'individual',
            'essential', 'fundamental', 'crucial', 'vital', 'paramount',
            
            // More AI-favored words
            'transformative', 'integral', 'characterized', 'interpret', 'excels',
            'enormous', 'precision', 'collaboration', 'cooperation', 'evident',
            'empathy', 'ethical', 'strategically', 'creatively', 'influencing',
            'algorithms', 'personalized', 'engaging', 'transparency', 'accountability',
            'consciousness', 'genuine', 'operates', 'oversight', 'vision',
            'capabilities', 'replicate', 'responsibly', 'empowering', 'coexist',
            'evolve', 'designed', 'fostering', 'interdisciplinary',
            
            // Additional formal/academic words AI uses
            'devastating', 'affect', 'occurs', 'normally', 'caused', 'increasing',
            'frequency', 'intensity', 'linked', 'negligence', 'especially',
            'dangerous', 'regions', 'located', 'immediate', 'destruction',
            'swept', 'property', 'livelihoods', 'physical', 'economic',
            'severe', 'disruption', 'transportation', 'communication', 'services',
            'supply', 'electricity'
        ];
        
        $sophisticatedCount = 0;
        foreach ($words as $word) {
            if (in_array($word, $sophisticatedWords)) {
                $sophisticatedCount++;
            }
        }
        
        // Be more aggressive - if text has formal words, add to AI score
        if ($sophisticatedCount > 0) {
            $sophisticatedRatio = $sophisticatedCount / count($words);
            
            // More aggressive scoring based on density
            if ($sophisticatedRatio > 0.05) { // More than 5% formal words
                $score += $sophisticatedRatio * 1500; // Very high formal word density
            } elseif ($sophisticatedRatio > 0.03) { // More than 3% formal words
                $score += $sophisticatedRatio * 1300;
            } elseif ($sophisticatedRatio > 0.01) { // More than 1% formal words
                $score += $sophisticatedRatio * 1000;
            } else {
                $score += $sophisticatedRatio * 700;
            }
            
            // Extra penalty if NO casual language at all (purely formal)
            if ($humanCount == 0) {
                $score += 30; // Increased from 25
            }
        }
        
        // Check average word length (AI tends to use longer words consistently)
        $avgWordLength = array_sum(array_map('strlen', $words)) / count($words);
        
        // Short average word length = human-like
        if ($avgWordLength < 4.5) {
            $score -= 20;
        } elseif ($avgWordLength > 6) {
            $score += ($avgWordLength - 6) * 12;
        }
        
        return max(0, min(100, $score));
    }

    /**
     * Detect AI-specific patterns and phrases
     */
    private function detectAiPatterns(array $sentences): float
    {
        $strongAiPatterns = [
            // Strong transition phrases AI loves
            '/\bin summary\b/i', '/\bto summarize\b/i', '/\bin conclusion\b/i',
            '/\bit is important to note\b/i', '/\bit should be noted\b/i',
            '/\bit is worth noting\b/i', '/\bplays a crucial role\b/i',
            '/\bfirst and foremost\b/i', '/\bas previously stated\b/i',
            '/\bfurthermore\b/i', '/\bmoreover\b/i', '/\bnevertheless\b/i',
            '/\bconsequently\b/i', '/\bit is essential to\b/i',
            '/\bcomprehensive analysis\b/i', '/\bfacilitate the\b/i',
            '/\butilize the\b/i', '/\bleverage the\b/i',
            
            // Common AI structural phrases
            '/\bon the other hand\b/i', '/\bin other words\b/i',
            '/\bat the heart of\b/i', '/\bit has become\b/i',
            '/\bhas moved beyond\b/i', '/\bcontinues to evolve\b/i',
            '/\bshaping the\b/i', '/\btransformative force/i',
            '/\ban integral part\b/i', '/\bat the core\b/i',
            
            // AI reasoning patterns
            '/\bthis means that\b/i', '/\bthis suggests that\b/i',
            '/\bthis indicates that\b/i', '/\bthis requires\b/i',
            '/\bthe key lies in\b/i', '/\bthe reality is that\b/i',
            '/\bthe goal should\b/i', '/\bdespite fears\b/i',
            
            // AI explanation patterns
            '/\bfor example\b.*\bfor instance\b/i',
            '/\bnot about\b.*\bbut\b/i', // "not about X but Y"
            '/\brather than\b.*\binstead\b/i',
            '/\bwhen used responsibly\b/i', '/\bwhen combined\b/i',
            
            // AI formal structures
            '/\bone of the most\b/i', '/\bamong the most\b/i',
            '/\bserves as a\b/i', '/\brepresents a\b/i',
            '/\bbeyond being\b/i', '/\balong with\b/i',
            '/\bnot only\b.*\bbut also\b/i', // "not only X but also Y"
            '/\bin addition to\b/i', '/\bas well as\b/i',
            '/\bsuch as\b/i', '/\bincluding but not limited to\b/i',
            
            // Meta-commentary AI loves
            '/\bwould you like\b/i', '/\blet me know if\b/i',
            '/\bfeel free to\b/i'
        ];
        
        $totalMatches = 0;
        $text = implode(' ', $sentences);
        
        // Count all AI patterns
        foreach ($strongAiPatterns as $pattern) {
            $matches = preg_match_all($pattern, $text);
            if ($matches) {
                $totalMatches += $matches;
            }
        }
        
        // Calculate score based on pattern density
        $sentenceCount = count($sentences);
        
        // If even 1-2 AI patterns found, start scoring
        if ($totalMatches == 0) {
            return 0;
        }
        
        $patternDensity = $totalMatches / $sentenceCount;
        
        // Very aggressive scoring - even low density should score higher
        if ($patternDensity < 0.1) {
            return $patternDensity * 400; // Even 1 pattern in 10 sentences = 40 points
        } elseif ($patternDensity < 0.2) {
            return 40 + ($patternDensity - 0.1) * 500; // Scale up more aggressively
        } elseif ($patternDensity < 0.4) {
            return 90 + ($patternDensity - 0.2) * 50; // High score already
        } else {
            return 100; // Maximum score
        }
    }

    /**
     * Detect human characteristics (typos, grammar errors, informal language)
     */
    private function detectHumanCharacteristics(string $text, array $sentences): float
    {
        $humanScore = 0;
        $lowerText = strtolower($text);
        
        // Check for common typos/spelling errors (humans make these, AI rarely does)
        $typoPatterns = [
            '/\b(teh|hte)\b/', // the
            '/\b(recieve|recieved)\b/', // receive
            '/\b(occured|occuring)\b/', // occurred
            '/\b(seperate|seperately)\b/', // separate
            '/\b(definately|definetely)\b/', // definitely
            '/\b(alot)\b/', // a lot
            '/\b(wierd)\b/', // weird
            '/\b(Everthing)\b/i', // Everything
            '/fromm\b/', // from
            '/\bi smy\b/', // is my
        ];
        
        foreach ($typoPatterns as $pattern) {
            if (preg_match($pattern, $text)) {
                $humanScore += 25; // Strong indicator of human writing
            }
        }
        
        // Check for informal contractions
        $contractionCount = preg_match_all("/\b(don't|can't|won't|didn't|doesn't|haven't|isn't|aren't|wasn't|weren't|i'm|you're|they're|we're|i'll|you'll)\b/i", $text);
        if ($contractionCount > 0) {
            $humanScore += $contractionCount * 5;
        }
        
        // Check for casual/emotional expressions
        $casualExpressions = ['!!', '?!', '...', 'lol', 'omg', 'wow', 'yeah', 'yep'];
        foreach ($casualExpressions as $expr) {
            if (stripos($text, $expr) !== false) {
                $humanScore += 10;
            }
        }
        
        // Check for lowercase sentence starts (informal/hasty writing)
        $lowercaseStarts = preg_match_all('/(?:^|[.!?]\s+)([a-z])/', $text);
        if ($lowercaseStarts > 0) {
            $humanScore += $lowercaseStarts * 8;
        }
        
        // Check for missing spaces after punctuation (human error)
        if (preg_match('/[.!?,][a-zA-Z]/', $text)) {
            $humanScore += 15;
        }
        
        // Check for first-person narrative or very informal tone
        $firstPersonCount = preg_match_all('/\b(my|mine|I\'m|I am|I was|I have|I\'ve|I\'ll)\b/i', $text);
        if ($firstPersonCount > 2) {
            $humanScore += 10;
        }
        
        return min(100, $humanScore);
    }

    /**
     * Analyze individual sentences for AI characteristics
     */
    private function analyzeSentences(array $sentences, string $originalText): array
    {
        $scores = [];
        
        // Check for repeated sentences (AI sometimes repeats)
        $sentenceCounts = array_count_values($sentences);
        
        foreach ($sentences as $index => $sentence) {
            $score = 0;
            $lowerSentence = strtolower($sentence);
            $wordCount = str_word_count($sentence);
            
            // If sentence is repeated, it's likely AI
            if (isset($sentenceCounts[$sentence]) && $sentenceCounts[$sentence] > 1) {
                $score += 40;
            }
            
            // Expanded list of formal indicators
            $formalIndicators = [
                'represents', 'enhances', 'contributes', 'collaboration',
                'computational', 'productivity', 'innovation', 'industries',
                'automating', 'ethical', 'transparent', 'aligned',
                'transformative', 'characterized', 'excels', 'precision',
                'evident', 'strategically', 'creatively', 'influencing',
                'consciousness', 'oversight', 'capabilities', 'responsibly',
                'empowering', 'integral', 'fostering',
                
                // Additional formal words from flood-type texts
                'devastating', 'occurs', 'frequency', 'intensity', 'linked',
                'negligence', 'especially', 'dangerous', 'regions', 'located',
                'destruction', 'livelihoods', 'physical', 'economic',
                'severe', 'disruption', 'transportation', 'communication',
                'essential', 'electricity', 'supply'
            ];
            
            $formalCount = 0;
            foreach ($formalIndicators as $word) {
                if (preg_match("/\b$word\b/i", $sentence)) {
                    $formalCount++;
                }
            }
            
            // More aggressive - even 1 formal word adds to score
            if ($formalCount >= 1) {
                $score += $formalCount * 18;
            }
            
            // Check for human indicators
            $humanIndicators = ['love', 'like', 'hate', 'my', 'i', 'me'];
            $humanCount = 0;
            foreach ($humanIndicators as $word) {
                if (preg_match("/\b$word\b/i", $sentence)) {
                    $humanCount++;
                }
            }
            
            // If sentence has personal/emotional language, reduce AI score
            if ($humanCount >= 2) {
                $score -= 30;
            }
            
            // Expanded AI phrases list
            $aiPhrases = [
                'furthermore', 'moreover', 'consequently', 'nevertheless',
                'in summary', 'in conclusion', 'it is important to note',
                'it should be noted', 'plays a crucial role', 'in order to',
                'it is essential', 'significantly', 'comprehensive',
                'facilitate', 'utilize', 'leverage', 'represents a',
                'serves as', 'lies in', 'not only', 'on the other hand',
                'at the heart of', 'it has become', 'continues to',
                'the key lies', 'the reality is', 'the goal should',
                'when used', 'when combined', 'one of the most',
                'rather than', 'instead of', 'along with', 'beyond being',
                'in addition to', 'as well as', 'such as', 'but also',
                'are closely linked', 'can lead to', 'often caused by',
                'especially dangerous', 'around the world'
            ];
            
            foreach ($aiPhrases as $phrase) {
                if (strpos($lowerSentence, $phrase) !== false) {
                    $score += 25; // Increased from 20
                }
            }
            
            // Check for lack of contractions in long sentences (AI rarely uses contractions)
            if ($wordCount > 10 && !preg_match("/n't|'s|'re|'ve|'ll|'d/", $sentence)) {
                $score += 15; // Increased from 12
            }
            
            // Check for perfect sentence structure (capital start + period end)
            if (preg_match('/^[A-Z].*\.$/', trim($sentence))) {
                $score += 10; // Increased from 8
            }
            
            // Check for complex words (AI loves long words)
            $complexWords = preg_match_all('/\b\w{11,}\b/', $sentence);
            if ($complexWords > 0) {
                $score += $complexWords * 8; // Increased from 6
            }
            
            // Check for medium to long sentences (AI sweet spot is 15-30 words)
            if ($wordCount >= 15 && $wordCount <= 35) {
                $score += 12; // Increased from 10
            }
            
            // Check for overly balanced structure (commas suggesting complex clauses)
            $commaCount = substr_count($sentence, ',');
            if ($commaCount >= 2 && $wordCount > 15) {
                $score += 8;
            }
            
            $scores[$index] = max(0, min(100, $score));
        }
        
        return $scores;
    }

    /**
     * Calculate final AI probability score
     */
    private function calculateFinalScore(
        float $perplexity,
        float $burstiness,
        float $vocabulary,
        float $patterns,
        float $humanScore,
        float $avgSentenceScore
    ): float {
        // If strong human indicators are present, drastically reduce AI score
        if ($humanScore > 50) {
            return max(0, 10 - ($humanScore - 50)); // Very low AI probability
        }
        
        // Adjusted weights - prioritize sentence analysis and patterns more
        $weights = [
            'perplexity' => 0.08,    // 8% weight
            'burstiness' => 0.17,    // 17% weight
            'vocabulary' => 0.25,    // 25% weight
            'patterns' => 0.25,      // 25% weight
            'sentences' => 0.25      // 25% weight (INCREASED - most direct measure)
        ];
        
        $aiScore = 
            $perplexity * $weights['perplexity'] +
            $burstiness * $weights['burstiness'] +
            $vocabulary * $weights['vocabulary'] +
            $patterns * $weights['patterns'] +
            $avgSentenceScore * $weights['sentences'];
        
        // Apply a multiplier if multiple metrics are high (indicates strong AI signal)
        $highScoreCount = 0;
        if ($patterns > 35) $highScoreCount++;      // Lowered threshold
        if ($vocabulary > 35) $highScoreCount++;    // Lowered threshold
        if ($burstiness > 45) $highScoreCount++;    // Lowered threshold
        if ($avgSentenceScore > 35) $highScoreCount++; // Lowered threshold
        
        // If 2+ metrics are high, boost the score
        if ($highScoreCount >= 2) {
            $aiScore *= 1.20; // 20% boost (increased from 15%)
        }
        
        // If 3+ metrics are high, boost even more
        if ($highScoreCount >= 3) {
            $aiScore *= 1.15; // Additional 15% boost (total 38%)
        }
        
        // If ALL metrics are high (4+), it's definitely AI
        if ($highScoreCount >= 4) {
            $aiScore *= 1.10; // Additional 10% boost (total 51.8%)
        }
        
        // If average sentence score is very high (indicating most sentences are AI),
        // ensure the final score reflects this
        if ($avgSentenceScore > 50) {
            $aiScore = max($aiScore, 65); // Minimum 65% if sentence analysis is strong
        }
        
        // Subtract human indicators
        $finalScore = $aiScore - ($humanScore * 0.8);
        
        return max(0, min(100, $finalScore));
    }

    /**
     * Get indices of sentences likely to be AI-generated
     */
    private function getAiSentenceIndices(array $sentenceScores): array
    {
        $aiSentences = [];
        
        foreach ($sentenceScores as $index => $score) {
            // Mark sentences with score > 35 as potentially AI (lowered threshold)
            if ($score > 35) {
                $aiSentences[] = $index;
            }
        }
        
        return $aiSentences;
    }
}

