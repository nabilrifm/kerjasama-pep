<?php

namespace App\Providers;

use App\Support\SubpathHandleRequests;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Livewire\Mechanisms\HandleRequests\HandleRequests;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->fixLivewireUrlsForSubpathDeploy();

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => Blade::render('
                <script>
                    window.filamentChartJsPlugins = window.filamentChartJsPlugins || [];
                    window.filamentChartJsPlugins.push({
                        id: "customDataLabels",
                        beforeInit(chart) {
                            try {
                                if (chart && chart.config && chart.config.options) {
                                    const rawOpts = chart.config.options;
                                    rawOpts.plugins = rawOpts.plugins || {};
                                    rawOpts.plugins.tooltip = rawOpts.plugins.tooltip || {};
                                    rawOpts.plugins.tooltip.callbacks = rawOpts.plugins.tooltip.callbacks || {};

                                    if (!rawOpts.plugins.tooltip.callbacks._isCustomized) {
                                        const origLabel = rawOpts.plugins.tooltip.callbacks.label;
                                        const customLabel = function(context) {
                                            try {
                                                if (!context || !context.dataset) return "";
                                                const ds = context.dataset;
                                                const dsLabel = ds.label || "";
                                                let rawVal = (context.parsed && context.parsed.y !== undefined && context.parsed.y !== null) ? context.parsed.y : ((context.parsed && context.parsed.x !== undefined && context.parsed.x !== null) ? context.parsed.x : context.raw);

                                                if (dsLabel.indexOf("Penerimaan") !== -1 && rawVal !== null && rawVal !== undefined) {
                                                    const num = Number(rawVal) * 1000000;
                                                    if (!isNaN(num)) {
                                                        return dsLabel + ": Rp " + Math.round(num).toLocaleString("id-ID");
                                                    }
                                                }
                                                if (typeof origLabel === "function") {
                                                    return origLabel(context);
                                                }
                                                let out = dsLabel ? (dsLabel + ": ") : "";
                                                return out + (rawVal !== undefined && rawVal !== null ? rawVal : "");
                                            } catch (e) {
                                                return "";
                                            }
                                        };
                                        customLabel._isCustomized = true;
                                        rawOpts.plugins.tooltip.callbacks.label = customLabel;
                                    }

                                    if (chart.config.type === "pie" || chart.config.type === "doughnut") {
                                        rawOpts.scales = {
                                            x: { display: false },
                                            y: { display: false }
                                        };
                                    }

                                    let isRevenue = false;
                                    if (chart && chart.data && chart.data.datasets) {
                                        chart.data.datasets.forEach(ds => {
                                            if (ds && ds.label && ds.label.indexOf("Penerimaan") !== -1) {
                                                isRevenue = true;
                                            }
                                        });
                                    }

                                    if (isRevenue) {
                                        rawOpts.scales = rawOpts.scales || {};
                                        rawOpts.scales.y = rawOpts.scales.y || {};
                                        rawOpts.scales.y.title = {
                                            display: true,
                                            text: "Penerimaan (Rupiah)",
                                            font: { weight: "bold", size: 12 }
                                        };
                                        rawOpts.scales.y.ticks = rawOpts.scales.y.ticks || {};
                                        rawOpts.scales.y.ticks.callback = function(value) {
                                            let numStr = Number(value).toLocaleString("id-ID");
                                            return numStr + " Juta";
                                        };
                                    }

                                    if (chart.config.type === "bar" || chart.config.type === "line") {
                                        rawOpts.plugins = rawOpts.plugins || {};
                                        rawOpts.plugins.legend = rawOpts.plugins.legend || {};
                                        rawOpts.plugins.legend.display = false;
                                    }
                                }
                            } catch (err) {
                                console.error("Error in customDataLabels beforeInit:", err);
                            }
                        },
                        afterDatasetsDraw(chart) {
                            try {
                                const { ctx } = chart;
                                if (!ctx || !chart.data || !chart.data.datasets) return;
                                ctx.save();
                                const isDark = document.documentElement.classList.contains("dark");
                                ctx.font = "bold 12px ui-sans-serif, system-ui, sans-serif";
                                ctx.textAlign = "center";
                                ctx.textBaseline = "middle";
                                const configType = chart.config && chart.config.type ? chart.config.type : "";

                                chart.data.datasets.forEach((dataset, datasetIndex) => {
                                    const meta = chart.getDatasetMeta(datasetIndex);
                                    if (!meta || meta.hidden || !meta.data) return;
                                    const dsLabel = dataset.label || "";
                                    const isRevenue = dsLabel.indexOf("Penerimaan") !== -1;

                                    meta.data.forEach((element, index) => {
                                        try {
                                            if (!dataset.data || dataset.data.length <= index) return;
                                            let val = dataset.data[index];
                                            if (val === null || val === undefined || val === 0 || val === "0" || val === "") return;
                                            if (typeof val === "object" && val !== null) val = val.y ?? val.x ?? val;
                                            if (!element || typeof element.tooltipPosition !== "function") return;

                                            let labelText = String(val);
                                            if (isRevenue) {
                                                labelText = labelText + " Juta";
                                            }

                                            let position = element.tooltipPosition();
                                            let x = position.x;
                                            let y = position.y;

                                            if (configType === "pie" || configType === "doughnut") {
                                                if (element.outerRadius !== undefined && element.startAngle !== undefined) {
                                                    const angle = (element.startAngle + element.endAngle) / 2;
                                                    const dist = element.outerRadius + 20;
                                                    x = element.x + Math.cos(angle) * dist;
                                                    y = element.y + Math.sin(angle) * dist;
                                                }
                                            } else if (configType === "bar") {
                                                const isHoriz = (chart.config && chart.config.options && chart.config.options.indexAxis === "y") || (chart.options && chart.options.indexAxis === "y");
                                                if (isHoriz) {
                                                    x += 30;
                                                } else {
                                                    y -= 14;
                                                }
                                            } else if (configType === "line") {
                                                y -= 14;
                                            }

                                            ctx.fillStyle = isDark ? "#ffffff" : "#111827";
                                            ctx.strokeStyle = isDark ? "#111827" : "#ffffff";
                                            ctx.lineWidth = 3;

                                            ctx.strokeText(labelText, x, y);
                                            ctx.fillText(labelText, x, y);
                                        } catch (elemErr) {
                                            // Ignore individual label errors
                                        }
                                    });
                                });
                                ctx.restore();
                            } catch (err) {
                                console.error("Error in customDataLabels afterDatasetsDraw:", err);
                            }
                        }
                    });
                </script>
            ')
        );
    }

    /**
     * Livewire emits both of its frontend URLs relative to the domain root, which
     * breaks when the app is served under /kerjasama. Both fixes are no-ops when the
     * app is served from a domain root, so this is safe in local development too.
     *
     * @see \App\Support\SubpathHandleRequests for the update-endpoint explanation.
     */
    private function fixLivewireUrlsForSubpathDeploy(): void
    {
        // Script tag src: FrontendAssets::js() uses the raw route URI rather than
        // url(), so it emits /livewire/livewire.min.js with no base path. The
        // asset_url config short-circuits that; mirror Livewire's own debug switch.
        config([
            'livewire.asset_url' => url(
                config('app.debug') ? 'livewire/livewire.js' : 'livewire/livewire.min.js'
            ),
        ]);

        // data-update-uri: rebind the mechanism so the POST endpoint keeps its prefix.
        $this->app->instance(HandleRequests::class, new SubpathHandleRequests);
    }
}
