<?php
if(!defined('ABSPATH')) exit;

/**
 * Simple matching engine for previewing possible category merges.
 * Non-destructive: only reads terms and returns suggestions.
 */
class JTC_WCCC_Matcher {

    /** Normalize a string for comparison. */
    public static function normalize( $s ) {
        $s = strip_tags( $s );
        $s = html_entity_decode( $s, ENT_QUOTES, 'UTF-8' );
        $s = mb_strtolower( $s, 'UTF-8' );
        $s = trim( $s );
        // remove accents
        if ( function_exists( 'iconv' ) ) {
            $s = iconv( 'UTF-8', 'ASCII//TRANSLIT', $s );
        }
        // remove punctuation
        $s = preg_replace( '/[^a-z0-9\s]/iu', '', $s );
        // collapse whitespace
        $s = preg_replace( '/\s+/', ' ', $s );

        return $s;
    }

    /** Compute a similarity score between 0 and 1 using levenshtein normalized. */
    public static function similarity_score( $a, $b ) {
        if ( $a === $b ) return 1.0;
        $la = mb_strlen( $a, 'UTF-8' );
        $lb = mb_strlen( $b, 'UTF-8' );
        if ( $la === 0 || $lb === 0 ) return 0.0;
        $dist = levenshtein( $a, $b );
        $max = max( $la, $lb );
        $score = 1.0 - ( $dist / $max );
        if ( $score < 0 ) $score = 0.0;
        return round( $score, 3 );
    }

    /**
     * Return match suggestions for product categories.
     * @param JTC_WCCC_Repository $repo
     * @param float $threshold
     * @return array
     */
    public static function suggest( $repo, $threshold = 0.85 ) {
        $rows = $repo->rows();
        $items = array();
        foreach ( $rows as $r ) {
            $items[] = array(
                'term_id' => $r->term_id,
                'name'    => $r->name,
                'norm'    => self::normalize( $r->name ),
            );
        }

        $suggestions = array();
        $count = count( $items );
        for ( $i = 0; $i < $count; $i++ ) {
            for ( $j = $i + 1; $j < $count; $j++ ) {
                $a = $items[$i];
                $b = $items[$j];
                if ( empty( $a['norm'] ) || empty( $b['norm'] ) ) continue;
                if ( $a['term_id'] === $b['term_id'] ) continue;
                // skip identical normalized names
                if ( $a['norm'] === $b['norm'] ) {
                    $score = 1.0;
                } else {
                    $score = self::similarity_score( $a['norm'], $b['norm'] );
                }
                if ( $score >= $threshold ) {
                    $suggestions[] = array(
                        'a' => array('term_id' => $a['term_id'], 'name' => $a['name']),
                        'b' => array('term_id' => $b['term_id'], 'name' => $b['name']),
                        'score' => $score,
                    );
                }
            }
        }

        // sort by score desc
        usort( $suggestions, function( $x, $y ) { return ($y['score'] <=> $x['score']); } );
        return $suggestions;
    }
}
