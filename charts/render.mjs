import * as std from 'std';
import { setTimeout, clearTimeout } from 'os';
import './echarts.min.js';

globalThis.setTimeout = setTimeout;
globalThis.clearTimeout = clearTimeout;

// This process receives chart options as JSON. Never evaluate page or user scripts.
const { width, height, option } = JSON.parse(std.in.readAsString());
const validSize = n => Number.isInteger(n) && n > 0 && n <= 4096;
if (!validSize(width) || !validSize(height)) throw new Error('Invalid chart size');
const series = Array.isArray(option?.series) ? option.series : [option?.series];
if (!series.length || !series.every(s => ['bar', 'line', 'pie'].includes(s?.type))) {
    throw new Error('Expected a bar, line or pie series');
}

const chart = echarts.init(null, null, { renderer: 'svg', ssr: true, width, height });
try {
    chart.setOption({ ...option, animation: false });
    std.out.puts(chart.renderToSVGString());
} finally {
    chart.dispose();
}
