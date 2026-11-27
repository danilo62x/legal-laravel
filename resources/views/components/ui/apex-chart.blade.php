@props([
    'config' => '{}',
    'height' => 300,
])
{{-- ApexCharts wrapper (loaded via CDN). `config` is an Alpine expression that
     returns a full ApexCharts options object (including series). Re-renders when
     the language changes. Mirrors legal/react ApexChart. --}}
<div x-data="{
        chart: null,
        render() {
            if (typeof ApexCharts === 'undefined') { setTimeout(() => this.render(), 120); return; }
            const opts = {{ $config }};
            opts.chart = Object.assign({ height: {{ $height }}, fontFamily: 'inherit', toolbar: { show: false } }, opts.chart || {});
            if (this.chart) { this.chart.destroy(); }
            this.chart = new ApexCharts(this.$refs.chart, opts);
            this.chart.render();
        },
    }"
    x-init="render(); $watch('$store.ui.lang', () => render())"
    @destroy="chart && chart.destroy()">
    <div x-ref="chart"></div>
</div>
