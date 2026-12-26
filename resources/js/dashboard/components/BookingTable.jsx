const SC={completed:"green",processing:"blue",pending:"amber",cancelled:"red","on-hold":"purple","deposit-payment":"teal"};
function fmt(sym,pos,val){const v=Number(val).toFixed(2);return pos==="right"?v+sym:sym+v;}
export default function BookingTable({bookings,currency,links}){
const list=bookings||[];
const sym=(currency&&currency.symbol)||"$";
const pos=(currency&&currency.position)||"left";
return(<div className="zamhb-card">
<div className="zamhb-card__head"><h3>Recent Bookings</h3>
<a className="zamhb-link" href={(links&&links.bookings)||"#"}>View All →</a></div>
<div className="zamhb-table-wrap">
<table className="zamhb-table">
<thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Guests</th><th>Total</th><th>Status</th></tr></thead>
<tbody>
{list.length===0&&<tr><td colSpan="8" className="zamhb-empty">No bookings found.</td></tr>}
{list.map(b=>(<tr key={b.id}>
<td><a href={b.editLink} className="zamhb-link zamhb-link--mono">#{b.id}</a></td>
<td>{b.guest}</td><td>{b.room||"—"}</td>
<td className="zamhb-td-date">{b.checkIn}</td>
<td className="zamhb-td-date">{b.checkOut}</td>
<td>{b.guests}</td>
<td className="zamhb-td-num">{fmt(sym,pos,b.total)}</td>
<td><span className={"zamhb-badge zamhb-badge--"+(SC[b.status]||"gray")}>{b.status}</span></td>
</tr>))}
</tbody></table></div></div>);}