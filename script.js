/* ================= Registration ================= */
if(document.getElementById("registerForm")){
    document.getElementById("registerForm").addEventListener("submit", function(e){
        e.preventDefault();

        let name = document.getElementById("name").value;
        let id = document.getElementById("voterId").value;
        let pwd = document.getElementById("password").value;

        let voters = JSON.parse(localStorage.getItem("voters") || "[]");

        if(voters.some(v => v.id === id)){
            alert("Voter already registered");
            return;
        }

        voters.push({name, id, password: pwd, voted: false});
        localStorage.setItem("voters", JSON.stringify(voters));

        alert("Registration successful");
        window.location = "login.html";
    });
}

/* ================= Login ================= */
if(document.getElementById("loginForm")){
    document.getElementById("loginForm").addEventListener("submit", function(e){
        e.preventDefault();

        let id = document.getElementById("loginId").value;
        let pwd = document.getElementById("loginPassword").value;

        let voters = JSON.parse(localStorage.getItem("voters") || "[]");
        let voter = voters.find(v => v.id === id && v.password === pwd);

        if(!voter){
            alert("Invalid login");
            return;
        }

        localStorage.setItem("currentVoter", JSON.stringify(voter));
        window.location = "dashboard.html";
    });
}

/* ================= Start Voting ================= */
function startVoting() {
    let voter = JSON.parse(localStorage.getItem("currentVoter"));

    if (!voter) {
        alert("You must login first!");
        window.location = "login.html";
        return;
    }

    if (voter.voted) {
        alert("You already voted!");
        window.location = "result.html";
        return;
    }

    window.location = "vote.html";
}

/* ================= Logout ================= */
function logout() {
    localStorage.removeItem("currentVoter");
    alert("You have logged out");
    window.location = "login.html";
}

/* ================= Voting Form ================= */
if(document.getElementById("voteForm")){
    let voter = JSON.parse(localStorage.getItem("currentVoter"));

    // Disable form if already voted
    if(voter && voter.voted){
        document.getElementById("voteForm").querySelectorAll("input, button").forEach(el => el.disabled = true);
        alert("You have already voted!");
    }

    document.getElementById("voteForm").addEventListener("submit", function(e){
        e.preventDefault();

        let candidate = document.querySelector("input[name='candidate']:checked");
        if(!candidate){
            alert("Select candidate");
            return;
        }

        localStorage.setItem("selectedCandidate", candidate.value);
        window.location = "confirm.html";
    });
}

/* ================= Confirm Vote ================= */
function confirmVote() {
    let voter = JSON.parse(localStorage.getItem("currentVoter"));

    if (!voter) {
        alert("You must login first!");
        window.location = "login.html";
        return;
    }

    if (voter.voted) {
        alert("You already voted!");
        window.location = "result.html";
        return;
    }

    let candidate = localStorage.getItem("selectedCandidate");
    if(!candidate){
        alert("No candidate selected!");
        return;
    }

    let votes = JSON.parse(localStorage.getItem("votes") || "{}");
    votes[candidate] = (votes[candidate] || 0) + 1;
    localStorage.setItem("votes", JSON.stringify(votes));

    // Update voter voted status
    let voters = JSON.parse(localStorage.getItem("voters") || "[]");
    let v = voters.find(x => x.id === voter.id);
    if(v) v.voted = true;

    localStorage.setItem("voters", JSON.stringify(voters));
    localStorage.setItem("currentVoter", JSON.stringify(v));

    alert("Vote submitted successfully!");
    window.location = "result.html";
}

/* ================= Admin ================= */
function adminLogin() {
    let pass = document.getElementById("adminPass").value;

    if(pass === "admin123"){
        window.location = "admin.html";
    } else {
        alert("Wrong password");
    }
}

function resetElection() {
    localStorage.removeItem("votes");

    let voters = JSON.parse(localStorage.getItem("voters") || "[]");
    voters.forEach(v => v.voted = false);
    localStorage.setItem("voters", JSON.stringify(voters));

    alert("Election reset");
}

/* ================= Results ================= */
if(document.getElementById("resultTable")){
    let votes = JSON.parse(localStorage.getItem("votes") || "{}");
    let tableBody = document.querySelector("#resultTable tbody");
    tableBody.innerHTML = "";

    let maxVotes = Math.max(...Object.values(votes), 0);
    let winners = Object.keys(votes).filter(c => votes[c] === maxVotes);

    for(let candidate in votes){
        let row = document.createElement("tr");
        row.innerHTML = `<td>${candidate}</td><td>${votes[candidate]}</td>`;
        if(votes[candidate] === maxVotes && maxVotes > 0){
            row.style.backgroundColor = "#22c55e";
            row.style.color = "white";
        }
        tableBody.appendChild(row);
    }

    let winnerDiv = document.getElementById("winnerDiv");
    if(winners.length === 1){
        winnerDiv.textContent = "Winner: " + winners[0] + " (" + maxVotes + " votes)";
    } else if (winners.length > 1){
        winnerDiv.textContent = "Tie between: " + winners.join(", ") + " (" + maxVotes + " votes each)";
    } else {
        winnerDiv.textContent = "No votes yet";
    }

    // Render chart
    let ctx = document.getElementById("voteChart").getContext("2d");
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(votes),
            datasets: [{
                label: 'Number of Votes',
                data: Object.values(votes),
                backgroundColor: ['#2563eb', '#facc15', '#22c55e'],
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
}