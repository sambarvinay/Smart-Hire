<?php
/**
 * ATS Calculator
 * Provides functions to compute per-job ATS match scores between
 * a resume text and a job (job row must include 'skills' and 'description').
 *
 * Simple algorithm:
 * - Build a set of job keywords from the job.skills and job.description fields.
 * - Normalize resume text and count how many job keywords appear.
 * - Score = matched_keywords / total_job_keywords * 100 (capped at 100)
 *
 * This is intentionally simple (keyword matching). You can expand it later
 * to add weights, synonyms, or NLP-based features.
 */

function normalize_text($s) {
    $s = strtolower($s);
    // remove punctuation
    $s = preg_replace("/[^\p{L}\p{N}\s]/u", " ", $s);
    // collapse whitespace
    $s = preg_replace('/\s+/', ' ', $s);
    return trim($s);
}

function extract_keywords_from_job($job_row) {
    // job_row should have 'skills' and 'description' columns (both text)
    $skills_field = isset($job_row['skills']) ? $job_row['skills'] : '';
   // $desc_field = isset($job_row['description']) ? $job_row['description'] : '';

   // $combined = $skills_field . ' ' . $desc_field;
    $combined = normalize_text($skills_field);

    // split into tokens
    $tokens = preg_split('/\s+/', $combined);
    $tokens = array_filter($tokens, function($t) {
        return strlen($t) >= 2; // drop 1-letter tokens
    });

    // also split comma-separated skills if present (skill lists often have commas)
    $skillCandidates = [];
    foreach ($tokens as $t) {
        $t = trim($t);
        if ($t !== '') $skillCandidates[] = $t;
    }

    // de-duplicate
    $keywords = array_unique($skillCandidates);
    return array_values($keywords);
}

function calculateATS($resume_text, $job_row) {
    $resume_text_norm = normalize_text($resume_text);
    $resume_tokens = preg_split('/\s+/', $resume_text_norm);
    $resume_tokens = array_filter($resume_tokens, function($t) {
        return strlen($t) >= 2;
    });
    $resume_set = array_flip(array_unique($resume_tokens));

    $job_keywords = extract_keywords_from_job($job_row);
    $total = count($job_keywords);
    if ($total == 0) {
        // no keywords on job -> treat as neutral (100)
        return [ 'score' => 100, 'matched' => [] ];
    }

    $matched = [];
    foreach ($job_keywords as $kw) {
        $kw_norm = trim(strtolower($kw));
        if ($kw_norm === '') continue;
        // exact token match or substring match in resume text
        if (isset($resume_set[$kw_norm]) || strpos($resume_text_norm, $kw_norm) !== false) {
            $matched[] = $kw_norm;
        }
    }

    $matched_count = count($matched);
    $score = intval(round(($matched_count / $total) * 100));
    if ($score > 100) $score = 100;
    return [ 'score' => $score, 'matched' => array_values(array_unique($matched)) ];
}
?>
