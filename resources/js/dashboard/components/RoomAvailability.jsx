export default function RoomAvailability({rooms}){
const list=rooms||[];
return(<div className="zamhb-card">
<div className="zamhb-card__head"><h3>Room Availability</h3></div>
{list.length===0&&<p className="zamhb-empty">No rooms found.</p>}
<ul className="zamhb-rooms">
{list.map((r,i)=>(
<li key={i} className="zamhb-room">
<div className="zamhb-room__info">
<span className="zamhb-room__name">{r.name}</span>
<span className="zamhb-room__count"><strong>{r.available}</strong>/{r.total}</span>
</div>
<div className="zamhb-room__bar">
<div className={"zamhb-room__fill zamhb-room__fill--"+(r.percent>50?"ok":r.percent>20?"warn":"low")} style={{width:r.percent+"%"}}/>
</div></li>))}
</ul></div>);}