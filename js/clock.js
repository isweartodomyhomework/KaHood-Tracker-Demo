dateTime();

function dateTime() {
  const d = new Date();
  const date = d.toLocaleDateString("en-US", {
    timeZone: "Asia/Kuala_Lumpur",
    year: "numeric",
    month: "long",
    day: "numeric",
  });
  const time = d.toLocaleTimeString("en-US", {
    timeZone: "Asia/Kuala_Lumpur",
    hour: "numeric",
    minute: "numeric",
    second: "numeric",
  });
  document.getElementById("date-time").innerHTML = `${date} • ${time}`;

  setInterval(dateTime, 1000);
}


// lil easter egg return back to normal
function battery1() {

document.getElementById("battery").innerHTML = "=~ =💤";
}

// lil easter egg when hover
function battery2() {

document.getElementById("battery").innerHTML = " ●~ ●!";
}

// lil easter egg 
// [ALERT!] You havent change function name to other pages!
function toHome() {
document.getElementById("battery").innerHTML = alert("Redirecting to my Homework Hub\nBye bye!");
//document.getElementById("battery").innerHTML = "x⩊x 💫";
document.getElementById("battery").innerHTML = "20% " + `<i class="fa-solid fa-battery-quarter fa-lg"></i>`;
}

