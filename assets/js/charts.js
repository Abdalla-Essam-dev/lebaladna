

const Charts = {
  instances: {},

  COLORS: [
    '#00d4e8','#00e676','#4f9cf9','#e3b341','#f85149',
    '#8957e5','#db6d28','#1f6feb','#56d364','#ffa657',
  ],

  destroy(id) {
    if (this.instances[id]) {
      this.instances[id].destroy();
      delete this.instances[id];
    }
  },

  bar(canvasId, labels, data, label = 'Responses', yLabel = '') {
    this.destroy(canvasId);
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    this.instances[canvasId] = new Chart(ctx, {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          label,
          data,
          backgroundColor: this.COLORS.map(c => c + '33'),
          borderColor:     this.COLORS,
          borderWidth:     2,
          borderRadius:    6,
        }],
      },
      options: {
        responsive:          true,
        maintainAspectRatio: true,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} responses` } },
        },
        scales: {
          x: { ticks: { color: '#8b949e' }, grid: { color: 'rgba(48,64,90,0.5)' } },
          y: {
            ticks: { color: '#8b949e', stepSize: 1 },
            grid:  { color: 'rgba(48,64,90,0.5)' },
            title: { display: !!yLabel, text: yLabel, color: '#8b949e' },
          },
        },
      },
    });
  },

  doughnut(canvasId, labels, data, title = '') {
    this.destroy(canvasId);
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    this.instances[canvasId] = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels,
        datasets: [{
          data,
          backgroundColor: this.COLORS.slice(0, labels.length),
          borderColor:     '#1a2235',
          borderWidth:     3,
          hoverOffset:     8,
        }],
      },
      options: {
        responsive:          true,
        maintainAspectRatio: true,
        cutout:              '65%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: { color: '#8b949e', padding: 16, usePointStyle: true, pointStyleWidth: 10 },
          },
          title: { display: !!title, text: title, color: '#e6edf3', font: { size: 14 } },
        },
      },
    });
  },

  line(canvasId, labels, data, label = 'Responses') {
    this.destroy(canvasId);
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    this.instances[canvasId] = new Chart(ctx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label,
          data,
          borderColor:     '#00d4e8',
          backgroundColor: 'rgba(0,212,232,0.08)',
          fill:            true,
          tension:         0.4,
          pointBackgroundColor: '#00d4e8',
          pointBorderColor:     '#1a2235',
          pointBorderWidth:     2,
          pointRadius:          5,
          pointHoverRadius:     8,
        }],
      },
      options: {
        responsive:          true,
        maintainAspectRatio: true,
        plugins: {
          legend:  { labels: { color: '#8b949e' } },
          tooltip: { mode: 'index', intersect: false },
        },
        scales: {
          x: { ticks: { color: '#8b949e' }, grid: { color: 'rgba(48,64,90,0.5)' } },
          y: { ticks: { color: '#8b949e', stepSize: 1 }, grid: { color: 'rgba(48,64,90,0.5)' } },
        },
      },
    });
  },

  pie(canvasId, labels, data, title = '') {
    this.destroy(canvasId);
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    this.instances[canvasId] = new Chart(ctx, {
      type: 'pie',
      data: {
        labels,
        datasets: [{
          data,
          backgroundColor: this.COLORS.slice(0, labels.length),
          borderColor:     '#1a2235',
          borderWidth:     2,
          hoverOffset:     6,
        }],
      },
      options: {
        responsive:          true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            position: 'bottom',
            labels: { color: '#8b949e', padding: 14, usePointStyle: true },
          },
          title: { display: !!title, text: title, color: '#e6edf3' },
        },
      },
    });
  },
};

if (typeof Chart !== 'undefined') {
  Chart.defaults.color           = '#8b949e';
  Chart.defaults.font.family     = "'DM Sans', sans-serif";
  Chart.defaults.borderColor     = 'rgba(48,64,90,0.5)';
  Chart.defaults.backgroundColor = 'rgba(0,212,232,0.08)';
}



const Exporter = {

  csv(data, filename = 'export.csv') {
    if (!data || !data.length) { Toast.warning('No data to export.'); return; }
    const keys   = Object.keys(data[0]);
    const header = keys.join(',');
    const rows   = data.map(row =>
      keys.map(k => {
        const val = row[k] ?? '';
        return `"${String(val).replace(/"/g, '""')}"`;
      }).join(',')
    );
    const csv  = [header, ...rows].join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    this._download(blob, filename);
    Toast.success('CSV exported successfully!');
  },

  pdf(elementId, filename = 'report.pdf') {
    const el = document.getElementById(elementId);
    if (!el) { Toast.error('Content not found for PDF export.'); return; }
    const win = window.open('', '_blank');
    win.document.write(`
      <!DOCTYPE html><html><head>
      <title>${filename}</title>
      <style>
        body { font-family: Arial, sans-serif; color: #1a1a2e; background: #fff; padding: 20px; }
        table { width:100%; border-collapse:collapse; margin-top:16px; }
        th,td { border:1px solid #ddd; padding:8px 12px; font-size:13px; text-align:left; }
        th { background:#f5f5f5; font-weight:700; }
        h1 { font-size:22px; margin-bottom:6px; }
        p  { color:#666; font-size:13px; margin-bottom:16px; }
        .badge { padding:2px 8px; border-radius:99px; font-size:11px; }
      </style>
      </head><body>${el.innerHTML}</body></html>`);
    win.document.close();
    setTimeout(() => { win.print(); win.close(); }, 500);
    Toast.success('PDF ready — use browser print dialog.');
  },

  _download(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a   = Object.assign(document.createElement('a'), { href: url, download: filename });
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  },
};
