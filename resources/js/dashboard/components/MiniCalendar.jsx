const DOW=["Su","Mo","Tu","We","Th","Fr","Sa"];
const SC={booked:"zamhb-cal__day--booked",available:"zamhb-cal__day--avail",past:"zamhb-cal__day--past",blocked:"zamhb-cal__day--blocked"};
export default function MiniCalendar({calendar}){
if(!calendar)return null;
const{monthName,firstDow,days}=calendar;
const blanks=Array(firstDow).fill(null);
const all=[...blanks,...days];
return(<div className="zamhb-card">
<div className="zamhb-card__head"><h3>Booking Calendar</h3><span className="zamhb-cal__month">{monthName}</span></div>
<div className="zamhb-cal__legend">
<span className="zamhb-cal__dot zamhb-cal__dot--booked"/> Booked
<span className="zamhb-cal__dot zamhb-cal__dot--avail"/> Available
<span className="zamhb-cal__dot zamhb-cal__dot--blocked"/> Blocked
</div>
<div className="zamhb-cal__grid">
{DOW.map(d=><span key={d} className="zamhb-cal__dow">{d}</span>)}
{all.map((cell,i)=>cell==null
?<span key={"b"+i} className="zamhb-cal__blank"/>
:<span key={cell.date} className={"zamhb-cal__day "+(SC[cell.status]||"")} title={cell.date+": "+cell.status}>{cell.day}</span>
)}
</div></div>);}