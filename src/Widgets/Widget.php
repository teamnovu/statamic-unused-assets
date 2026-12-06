<?php

namespace Teamnovu\StatamicUnusedAssets\Widgets;

use Statamic\Statamic;
use Statamic\Widgets\Widget as BaseWidget;

class Widget extends BaseWidget
{
    protected static $handle = 'unused-assets';

    public function __construct(
        protected \Teamnovu\StatamicUnusedAssets\UnusedAssets $service,
    ) {
    }

    /**
     * The HTML that should be shown in the widget.
     *
     * @return string|\Illuminate\View\View
     */
    public function html()
    {
        $assets = $this->service->getUnusedAssets();

        // remove all excluded assets
        $excludedPaths = $this->config('excluded_paths');
        if (is_array($excludedPaths)) {
            $assets->each(function ($asset, $index) use ($excludedPaths, $assets) {
                foreach ($excludedPaths as $path) {
                    if (str_contains($asset['container'].'/'.$asset['path'], $path)) {
                        $assets->forget($index);
                    }
                }
            });
        }

        // Statamic 6 rebuilt the CP with new UI components, so v4/v5 keep the original markup.
        $view = version_compare(Statamic::version(), '6.0.0', '>=')
            ? 'statamic-unused-assets::widgets.unused-assets'
            : 'statamic-unused-assets::widgets.unused-assets-v5';

        return view($view, [
            'assets' => array_slice($assets->all(), 0, $this->config('limit', 5)),
            'amount' => count($assets),
        ]);
    }
}
