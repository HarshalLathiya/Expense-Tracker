(() => {
  const palette = ['#5b67e8','#16a085','#f39c42','#e56b8a','#7b61a8','#36a2b0','#9baf45','#bd7b48'];
  function read(id) {
    const node = document.getElementById(id);
    if (!node) return [];
    try { return JSON.parse(node.textContent || '[]'); } catch (_) { return []; }
  }
  function drawBars(canvas, rows) {
    if (!canvas || !rows.length) return;
    const ctx=canvas.getContext('2d'), w=canvas.width=canvas.clientWidth*2, h=canvas.height=520;
    const pad=58, max=Math.max(1,...rows.flatMap(r=>[Number(r.income),Number(r.expense)]))*1.15;
    ctx.clearRect(0,0,w,h); ctx.font='24px Arial'; ctx.fillStyle='#778'; ctx.strokeStyle='#e9edf4';
    for(let i=0;i<=4;i++){const y=h-pad-(h-2*pad)*i/4;ctx.beginPath();ctx.moveTo(pad,y);ctx.lineTo(w-20,y);ctx.stroke();ctx.fillText(Math.round(max*i/4).toString(),5,y+8);}
    const group=(w-pad-20)/rows.length, bw=Math.min(34,group*.28);
    rows.forEach((r,i)=>{const x=pad+i*group+group/2;[[Number(r.income),'#16a085',-bw-2],[Number(r.expense),'#5b67e8',2]].forEach(([v,color,offset])=>{const bh=(h-2*pad)*v/max;ctx.fillStyle=color;ctx.fillRect(x+offset,h-pad-bh,bw,bh);});ctx.fillStyle='#667085';ctx.textAlign='center';ctx.fillText(String(r.month).slice(5),x,h-18);});
  }
  function drawDonut(canvas, rows) {
    if (!canvas || !rows.length) return;
    const ctx=canvas.getContext('2d'),w=canvas.width=canvas.clientWidth*2,h=canvas.height=520,cx=w/2,cy=h/2,r=175,inner=95;
    const total=rows.reduce((s,x)=>s+Number(x.total),0);let angle=-Math.PI/2;
    rows.forEach((row,i)=>{const part=Number(row.total)/total*Math.PI*2;ctx.beginPath();ctx.arc(cx,cy,r,angle,angle+part);ctx.arc(cx,cy,inner,angle+part,angle,true);ctx.closePath();ctx.fillStyle=palette[i%palette.length];ctx.fill();angle+=part;});
    ctx.fillStyle='#172033';ctx.font='bold 30px Arial';ctx.textAlign='center';ctx.fillText('Expenses',cx,cy-4);ctx.font='24px Arial';ctx.fillStyle='#778';ctx.fillText('by category',cx,cy+32);
    const legend=document.getElementById('categoryLegend');
    if(legend) legend.innerHTML=rows.map((x,i)=>`<span><i style="background:${palette[i%palette.length]}"></i>${escapeHtml(x.category)} · ₹${Number(x.total).toLocaleString('en-IN')}</span>`).join('');
  }
  function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
  document.addEventListener('DOMContentLoaded',()=>{drawBars(document.getElementById('monthlyChart'),read('monthlyData'));drawDonut(document.getElementById('categoryChart'),read('categoryData'));});
})();
