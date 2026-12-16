
const dateInput = document.getElementById("event_date");

const today = new Date();
const year = today.getFullYear();
const month = String(today.getMonth() + 1).padStart(2, "0");
const day = String(today.getDate()).padStart(2, "0");

dateInput.min = `${year}-${month}-${day}`;

document.getElementById("bookingForm").addEventListener("submit", function(e) {

    const start = this.elements["start_time"].value;
    const end = this.elements["end_time"].value;
    const guests = Number(this.elements["guests"].value);

    if (start >= end) {
        alert("End time must be later than start time!");
        e.preventDefault();
        return;
    }

    if (guests < 1) {
        alert("Enter valid number of guests!");
        e.preventDefault();
        return;
    }

});
