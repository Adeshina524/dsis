<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class RandomForestService
{
    private array $model;
    private bool  $loaded = false;

    public function __construct()
    {
        $path = storage_path('app/rf_model.json');

        if (! file_exists($path)) {
            Log::warning('RF model file not found at ' . $path);
            return;
        }

        $this->model  = json_decode(file_get_contents($path), true);
        $this->loaded = true;
    }

    /**
     * Predicts risk tier from a feature array.
     * Returns 'low', 'moderate', or 'high', or null if model not loaded.
     */
    public function predict(array $features): ?string
    {
        if (! $this->loaded) {
            return null;
        }

        $classes    = $this->model['classes'];      // ['high','low','moderate']
        $trees      = $this->model['trees'];
        $nTrees     = count($trees);
        $nClasses   = count($classes);

        // Accumulate probability votes across all trees
        $votes = array_fill(0, $nClasses, 0.0);

        foreach ($trees as $tree) {
            $probs = $this->traverseTree($tree, $features);
            for ($i = 0; $i < $nClasses; $i++) {
                $votes[$i] += $probs[$i];
            }
        }

        // Average the votes and pick the highest class
        $maxVote  = -1;
        $maxIndex = 0;
        for ($i = 0; $i < $nClasses; $i++) {
            $avg = $votes[$i] / $nTrees;
            if ($avg > $maxVote) {
                $maxVote  = $avg;
                $maxIndex = $i;
            }
        }

        return $classes[$maxIndex];
    }

    /**
     * Returns the probability array [p_high, p_low, p_moderate]
     * matching the classes order in the model.
     */
    public function predictProba(array $features): ?array
    {
        if (! $this->loaded) {
            return null;
        }

        $classes  = $this->model['classes'];
        $trees    = $this->model['trees'];
        $nTrees   = count($trees);
        $nClasses = count($classes);

        $votes = array_fill(0, $nClasses, 0.0);

        foreach ($trees as $tree) {
            $probs = $this->traverseTree($tree, $features);
            for ($i = 0; $i < $nClasses; $i++) {
                $votes[$i] += $probs[$i];
            }
        }

        $result = [];
        for ($i = 0; $i < $nClasses; $i++) {
            $result[$classes[$i]] = round($votes[$i] / $nTrees, 4);
        }

        return $result;
    }

    private function traverseTree(array $node, array $features): array
    {
        if ($node['leaf']) {
            return $node['probs'];
        }

        $featureValue = $features[$node['feature']] ?? 0;

        if ($featureValue <= $node['threshold']) {
            return $this->traverseTree($node['left'], $features);
        } else {
            return $this->traverseTree($node['right'], $features);
        }
    }

    public function isLoaded(): bool
    {
        return $this->loaded;
    }
}