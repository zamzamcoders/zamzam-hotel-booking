const ACTIONS=[
{label:"Add New Room",key:"addRoom",icon:"🏨"},
{label:"All Bookings",key:"bookings",icon:"📋"},
{label:"Availability",key:"availability",icon:"📅"},
{label:"Pricing",key:"pricing",icon:"💰"},
{label:"Coupons",key:"coupons",icon:"🎟️"},
{label:"Settings",key:"settings",icon:"⚙️"},];
export default function QuickActions({links}){
return(<div className="zamhb-card">
<div className="zamhb-card__head"><h3>Quick Actions</h3></div>
<ul className="zamhb-actions">
{ACTIONS.map(a=>(<li key={a.key}>
<a href={(links&&links[a.key])||"#"} className="zamhb-action">
<span className="zamhb-action__icon">{a.icon}</span>
<span className="zamhb-action__label">{a.label}</span>
<span className="zamhb-action__arrow">→</span></a></li>))}
</ul></div>);}