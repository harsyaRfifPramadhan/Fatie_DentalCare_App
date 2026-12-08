<?php

namespace App\Services;

/**
 * Multinomial Naive Bayes untuk teks keluhan, dengan Laplace smoothing.
 *
 * P(c | d) ∝ P(c) · Π P(w | c)
 * P(w | c) = (count(w, c) + 1) / (totalKata(c) + |V|)
 *
 * Dihitung dalam log-space agar tidak underflow.
 * Kelas ini sengaja tidak bergantung pada framework supaya mudah diuji dan dijelaskan di skripsi.
 */
class NaiveBayesClassifier
{
    /** Kata umum yang tidak membawa informasi diagnosa. */
    private const STOPWORDS = [
        'yang', 'dan', 'di', 'ke', 'dari', 'ini', 'itu', 'saya', 'aku', 'ada', 'adalah',
        'dengan', 'untuk', 'pada', 'karena', 'atau', 'jadi', 'juga', 'sudah', 'sudah',
        'ingin', 'mau', 'bisa', 'agar', 'sama', 'lagi', 'sangat', 'sekali', 'nya', 'ya',
        'tolong', 'dok', 'dokter', 'pak', 'bu', 'sedikit', 'banyak', 'tapi', 'tetapi',
    ];

    /** @var array<string,int> jumlah dokumen per kelas */
    private array $docCount = [];

    /** @var array<string,array<string,int>> kelas => kata => jumlah */
    private array $wordCount = [];

    /** @var array<string,int> total kata per kelas */
    private array $totalWords = [];

    /** @var array<string,bool> kosakata */
    private array $vocabulary = [];

    private int $totalDocs = 0;

    /** Preprocessing: huruf kecil, buang karakter non-huruf, rapikan spasi. */
    public static function preprocess(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\p{L}\s]+/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    /** @return string[] */
    public static function tokenize(string $text): array
    {
        $clean = self::preprocess($text);
        if ($clean === '') {
            return [];
        }

        $tokens = [];
        foreach (explode(' ', $clean) as $word) {
            if (mb_strlen($word) < 2 || in_array($word, self::STOPWORDS, true)) {
                continue;
            }
            $tokens[] = $word;
        }

        return $tokens;
    }

    /**
     * @param iterable<array{complaint:string,diagnosis:string}|object> $rows
     */
    public function train(iterable $rows): static
    {
        foreach ($rows as $row) {
            $complaint = is_array($row) ? $row['complaint'] : $row->complaint;
            $diagnosis = is_array($row) ? $row['diagnosis'] : $row->diagnosis;

            $this->docCount[$diagnosis] = ($this->docCount[$diagnosis] ?? 0) + 1;
            $this->totalDocs++;

            foreach (self::tokenize($complaint) as $word) {
                $this->wordCount[$diagnosis][$word] = ($this->wordCount[$diagnosis][$word] ?? 0) + 1;
                $this->totalWords[$diagnosis] = ($this->totalWords[$diagnosis] ?? 0) + 1;
                $this->vocabulary[$word] = true;
            }
        }

        return $this;
    }

    public function isTrained(): bool
    {
        return $this->totalDocs > 0;
    }

    /**
     * @return array{diagnosis:?string, confidence:float, scores:array<string,float>, clean:string}
     *         confidence dalam persen (0–100)
     */
    public function classify(string $text): array
    {
        $clean = self::preprocess($text);

        if (! $this->isTrained()) {
            return ['diagnosis' => null, 'confidence' => 0.0, 'scores' => [], 'clean' => $clean];
        }

        $tokens = self::tokenize($text);
        $vocabSize = count($this->vocabulary);
        $logScores = [];

        foreach ($this->docCount as $class => $docs) {
            $score = log($docs / $this->totalDocs);
            $denominator = ($this->totalWords[$class] ?? 0) + $vocabSize;

            foreach ($tokens as $word) {
                if (! isset($this->vocabulary[$word])) {
                    continue; // kata tak dikenal diabaikan
                }
                $count = $this->wordCount[$class][$word] ?? 0;
                $score += log(($count + 1) / $denominator);
            }

            $logScores[$class] = $score;
        }

        // Softmax stabil untuk mengubah log-score menjadi probabilitas.
        $max = max($logScores);
        $sum = 0.0;
        $probs = [];
        foreach ($logScores as $class => $score) {
            $probs[$class] = exp($score - $max);
            $sum += $probs[$class];
        }
        foreach ($probs as $class => $value) {
            $probs[$class] = $value / $sum;
        }

        arsort($probs);
        $best = array_key_first($probs);

        return [
            'diagnosis' => $best,
            'confidence' => round($probs[$best] * 100, 2),
            'scores' => array_map(fn ($p) => round($p * 100, 2), $probs),
            'clean' => $clean,
        ];
    }
}
