export default function StatCard({label,icon,color,stat,currency}){
const value=stat&&stat.value!==undefined?stat.value:"—";
const delta=stat?stat.delta:null;
const total=stat?stat.total:null;
const pct=delta?delta.percent:0;
const dir=delta?delta.direction:"";
return(
<div className={"zamhb-stat-card zamhb-stat-card--"+color}>
<div className="zamhb-stat-card__icon">{icon}</div>
<div className="zamhb-stat-card__body">
<span className="zamhb-stat-card__label">{label}</span>
<span className="zamhb-stat-card__value">{value}{total!=null&&<span className="zamhb-stat-card__total">/{total}</span>}</span>
{delta&&<span className={"zamhb-stat-card__delta zamhb-stat-card__delta--"+dir}>{dir==="up"?"▲":"▼"} {pct}%</span>}
</div></div>);}