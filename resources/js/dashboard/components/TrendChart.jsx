import { useState } from '@wordpress/element';
const RANGES=[{key:'7d',label:'7 Days'},{key:'30d',label:'30 Days'},{key:'1y',label:'12 Months'}];
export default function TrendChart({trend}){
const [range,setRange]=useState('30d');
const series=(trend&&trend[range])||[];
if(!series.length)return(<div className='zamhb-card'><div className='zamhb-card__head'><h3>Booking Trend</h3></div><p className='zamhb-empty'>No data</p></div>);
const max=Math.max(...series.map(s=>s.count),1);
return(<div className='zamhb-card zamhb-card--trend'>
<div className='zamhb-card__head'><h3>Booking Trend</h3>
<div className='zamhb-segmented'>
{RANGES.map(r=>(<button key={r.key} className={'zamhb-segmented__btn'+(range===r.key?' is-active':'')} onClick={()=>setRange(r.key)}>{r.label}</button>))}
</div></div>
<div className='zamhb-trend-chart'>
<svg viewBox={'0 0 '+(series.length*24)+' 80'} preserveAspectRatio='none' className='zamhb-trend-svg'>
<defs><linearGradient id='zamhb-grad' x1='0' y1='0' x2='0' y2='1'>
<stop offset='0%' stopColor='var(--zamhb-accent)' stopOpacity='0.3'/>
<stop offset='100%' stopColor='var(--zamhb-accent)' stopOpacity='0'/>
</linearGradient></defs>
{series.length>1&&<polyline fill='url(#zamhb-grad)' stroke='none' points={[...series.map((s,i)=>i*24+12+','+(72-(s.count/max)*60)),series.length*24-12+',72','12,72'].join(' ')}/> }
<polyline fill='none' stroke='var(--zamhb-accent)' strokeWidth='2' strokeLinejoin='round' strokeLinecap='round' points={series.map((s,i)=>i*24+12+','+(72-(s.count/max)*60)).join(' ')}/>
{series.map((s,i)=><circle key={i} cx={i*24+12} cy={72-(s.count/max)*60} r='3' fill='var(--zamhb-accent)'/>)}
</svg>
<div className='zamhb-trend-labels'>
{series.filter((_,i)=>series.length<=12||i%Math.ceil(series.length/8)===0).map((s,i)=>(<span key={i} className='zamhb-trend-label'>{s.label}</span>))}
</div></div></div>);}