<?php


namespace common\widgets;

use yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\Breadcrumbs;

class BreadcrumbsMicrodata extends Breadcrumbs
{

    /**
     * @var string the template used to render each inactive item in the breadcrumbs. The token `{link}`
     * will be replaced with the actual HTML link for each inactive item.
     */
    public $itemTemplate = "<li itemprop=\"itemListElement\" itemscope itemtype=\"http://schema.org/ListItem\">{link}</li>\n";

    /**
     * @var string the template used to render each active item in the breadcrumbs. The token `{link}`
     * will be replaced with the actual HTML link for each active item.
     */
    public $activeItemTemplate = "<li itemprop=\"itemListElement\" itemscope itemtype=\"http://schema.org/ListItem\" class=\"active\">{link}</li>\n";

    /**
     * Renders the widget.
     */
    public function run()
    {
        if (empty($this->links)) {
            return;
        }
        $links = [];
        if ($this->homeLink === null) {
            $links[] = $this->renderItemMarkup([
                'label' => Yii::t('yii', 'Home'),
                'url' => Yii::$app->homeUrl,
            ], $this->itemTemplate, 1);
        } elseif ($this->homeLink !== false) {
            $links[] = $this->renderItemMarkup($this->homeLink, $this->itemTemplate, 1);
        }
        foreach ($this->links as $key => $link) {
            if (!is_array($link)) {
                $link = ['label' => $link];
            }
            $links[] = $this->renderItemMarkup($link, isset($link['url']) ? $this->itemTemplate : $this->activeItemTemplate, ($key + 2));
        }
        echo Html::tag($this->tag, implode('', $links), $this->options);
    }

    /**
     * Renders a single breadcrumb item.
     * @param array $link the link to be rendered. It must contain the "label" element. The "url" element is optional.
     * @param string $template the template to be used to rendered the link. The token "{link}" will be replaced by the link.
     * @return string the rendering result
     * @throws InvalidConfigException if `$link` does not have "label" element.
     */
    protected function renderItemMarkup($link, $template, $key)
    {
        $encodeLabel = ArrayHelper::remove($link, 'encode', $this->encodeLabels);
        if (array_key_exists('label', $link)) {
            $label = $encodeLabel ? Html::encode($link['label']) : $link['label'];
        } else {
            throw new InvalidConfigException('The "label" element is required for each link.');
        }
        if (isset($link['template'])) {
            $template = $link['template'];
        }
        if (isset($link['url'])) {
            $options = $link;
            unset($options['template'], $options['label'], $options['url']);
            $link = Html::a(Html::tag('span', $label, ['itemprop' => 'name']), yii\helpers\Url::to($link['url'], true), array_merge($options, ['itemprop' => 'item'])) . "<meta itemprop=\"position\" content='" . $key . "' />";
        } else {
            $link = Html::a(Html::tag('span', $label, ['itemprop' => 'name']), Yii::$app->request->getAbsoluteUrl(), [ 'class' => 'disabled', 'itemprop' => 'item', 'style' => 'cursor: default; pointer-events: none; color: #777;']) . "<meta itemprop=\"position\" content='" . $key . "' />";
        }

        return strtr($template, ['{link}' => $link]);
    }

}