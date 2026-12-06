<ui-widget title="{{ __('statamic-unused-assets::unused-assets.title') }}" icon="assets">
    <div class="px-4 py-3 space-y-1">
        <ui-description>{{ __('statamic-unused-assets::unused-assets.explanation') }}</ui-description>
        @if ($amount)
            <p class="font-medium">
                {{ trans_choice('statamic-unused-assets::unused-assets.count', $amount, ['amount' => $amount]) }}
            </p>
        @endif
    </div>

    @if ($assets)
        <ui-table>
            <ui-table-rows>
                @foreach ($assets as $asset)
                    <ui-table-row>
                        <ui-table-cell>
                            <div class="ps-4">
                                <a v-pre href="{{ $asset['edit_url'] }}" aria-label="{{ __('statamic-unused-assets::unused-assets.edit') }}">{{ $asset['title'] }}</a>
                            </div>
                        </ui-table-cell>
                        <ui-table-cell>
                            <div v-pre class="pe-4 text-end text-gray-500">{{ $asset['container'] }}</div>
                        </ui-table-cell>
                    </ui-table-row>
                @endforeach
            </ui-table-rows>
        </ui-table>
    @else
        <div class="px-4 pb-4">
            <ui-description>{{ __('statamic-unused-assets::unused-assets.done') }}</ui-description>
        </div>
    @endif
</ui-widget>
