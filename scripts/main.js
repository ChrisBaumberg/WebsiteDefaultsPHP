function getCurrentDate(){
today=new Date()
/* Current Date to show in footer; and for cookies */
let year = new Date().toLocaleString('de-de', {  year: 'numeric' }); /* year */
let month = new Date().toLocaleString('de-de', {  month: 'long' }); /* month */
let weekday = new Date().toLocaleString('de-de', {  weekday: 'long' }); /* weekday */
let day=today.getDate()
let monthOld=today.getMonth()+1
let currentdate=`${weekday}, ${day}. ${month} ${year}.`
/*document.querySelector('.date').innerHTML=currentdate
document.querySelector('.year').innerHTML=year
  */  return currentdate
}

function getCurrentPage(){
    page=document.querySelector("title").innerText
    return page
    
}
function currentState(){
    /* current State (Date, Page) for Cookies */
dateString=getCurrentDate()
pageString=getCurrentPage()
logString=`Seite: ${pageString}, Datum: ${dateString}`
console.log(logString)
}
function showLocation(){
    /* show selected location on contact page */
    city2=document.querySelector(".city")
    street=document.querySelector(".locationStreet")
    city=document.querySelector(".locationCity")
    place=document.querySelector(".place").value
    /* switch location */
    switch (place){
        case "düsseldorf":
            street.innerHTML="Heinrich-Heine-Allee 45"
            city.innerHTML="40407 Düsseldorf"
            city2.innerHTML="Düsseldorf"
            break
        case "köln":
            street.innerHTML="Aachener Straße 540"
            city.innerHTML="50478 Köln"
            city2.innerHTML="Köln"
            break
        case "leverkusen":
            street.innerHTML="Bonner Straße 32"
            city.innerHTML="50217 Leverkusen"
            city2.innerHTML="Leverkusen"
            break
        /* Default Case */
        default:
            street.innerHTML=""
            city.innerHTML=""
            city2.innerHTML=""
    }
    /* Only visible, if a location is selected */
    street.style.visibility="visible"
    city.style.visibility="visible"
    city2.style.visibility="visible"
}

currentState()