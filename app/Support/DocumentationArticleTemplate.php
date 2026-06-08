<?php

namespace App\Support;

class DocumentationArticleTemplate
{
    /**
     * @param  list<string>  $steps
     * @param  list<string>  $importantNotes
     * @param  list<string>  $relatedFeatures
     * @param  list<string>  $bestPractices
     * @param  list<string>  $commonMistakes
     * @param  list<string>  $troubleshooting
     */
    public static function build(
        string $purpose,
        string $overview,
        array $steps,
        array $importantNotes = [],
        array $relatedFeatures = [],
        array $bestPractices = [],
        array $commonMistakes = [],
        array $troubleshooting = [],
    ): string {
        $html = self::sectionBlock('purpose', 'Purpose', 'doc-icon-purpose', [
            '<p class="doc-lead">'.self::formatInline($purpose).'</p>',
        ]);

        $html .= self::sectionBlock('overview', 'Overview', 'doc-icon-overview', [
            '<p>'.self::formatInline($overview).'</p>',
        ]);

        $stepItems = [];
        foreach ($steps as $index => $step) {
            $stepItems[] = '<li class="doc-step">'
                .'<span class="doc-step-number">'.($index + 1).'</span>'
                .'<div class="doc-step-content">'.self::formatStep($step).'</div>'
                .'</li>';
        }

        $html .= self::sectionBlock('steps', 'Step-by-Step Instructions', 'doc-icon-steps', [
            '<ol class="doc-steps">'.($stepItems !== [] ? implode('', $stepItems) : '').'</ol>',
        ]);

        $html .= self::callout('important-notes', 'Important Notes', 'warning', $importantNotes);
        $html .= self::callout('related-features', 'Related Features', 'info', $relatedFeatures, 'tags');
        $html .= self::callout('best-practices', 'Best Practices', 'success', $bestPractices);
        $html .= self::callout('common-mistakes', 'Common Mistakes', 'danger', $commonMistakes);
        $html .= self::callout('troubleshooting', 'Troubleshooting', 'help', $troubleshooting);

        return '<div class="doc-article">'.$html.'</div>';
    }

    /** @param  list<string>  $blocks */
    private static function sectionBlock(string $id, string $title, string $iconClass, array $blocks): string
    {
        return '<section class="doc-section">'
            .'<h2 class="doc-heading" id="'.$id.'"><span class="doc-heading-icon '.$iconClass.'" aria-hidden="true"></span>'.e($title).'</h2>'
            .implode('', $blocks)
            .'</section>';
    }

    /**
     * @param  list<string>  $items
     */
    private static function callout(string $id, string $title, string $variant, array $items, string $listStyle = 'list'): string
    {
        if ($items === []) {
            return '';
        }

        if ($listStyle === 'tags') {
            $body = '<div class="doc-tags">';
            foreach ($items as $item) {
                $body .= '<span class="doc-tag">'.e($item).'</span>';
            }
            $body .= '</div>';
        } else {
            $body = '<ul class="doc-list">';
            foreach ($items as $item) {
                $body .= '<li>'.self::formatInline($item).'</li>';
            }
            $body .= '</ul>';
        }

        return '<aside class="doc-callout doc-callout-'.$variant.' scroll-mt-24" id="'.$id.'">'
            .'<h3 class="doc-callout-title">'.e($title).'</h3>'
            .$body
            .'</aside>';
    }

    private static function formatStep(string $step): string
    {
        if (preg_match('/^([^:]+):\s*(.+)$/u', $step, $matches)) {
            return '<p><strong>'.self::formatInline($matches[1]).':</strong> '.self::formatInline($matches[2]).'</p>';
        }

        return '<p>'.self::formatInline($step).'</p>';
    }

    public static function formatInline(string $text): string
    {
        $text = e($text);

        $text = preg_replace(
            '/\b((?:[A-Z][A-Za-z0-9]*(?:\s+[A-Za-z][A-Za-z0-9]*)*)(?:\s*→\s*(?:[A-Z][A-Za-z0-9]*(?:\s+[A-Za-z][A-Za-z0-9]*)*))+)\b/u',
            '<strong class="doc-path">$1</strong>',
            $text,
        ) ?? $text;

        $text = preg_replace(
            '/\b([a-z][a-z0-9_]*\.[a-z][a-z0-9_]*)\b/',
            '<code class="doc-code">$1</code>',
            $text,
        ) ?? $text;

        $uiTerms = [
            'Sign In', 'Forgot password', 'Forgot Password', 'Log Out', 'Log out',
            'Dashboard', 'Profile', 'Documentation Center', 'Export CSV', 'Apply Status',
            'Show deleted', 'Restore', 'Add Device', 'Add Employee', 'Add User',
            'In Progress', 'In Repair', 'Available', 'Assigned', 'Retired',
        ];

        foreach ($uiTerms as $term) {
            $escaped = e($term);
            $text = str_replace($escaped, '<strong class="doc-ui">'.$escaped.'</strong>', $text);
        }

        return $text;
    }
}
