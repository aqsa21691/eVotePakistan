// ==========================================
// eVotePakistan Voting JavaScript
// ==========================================


// ==============================
// Highlight Selected Candidate
// ==============================

function highlightCards(groupName){

    const radios = document.querySelectorAll("input[name='"+groupName+"']");

    radios.forEach(function(radio){

        radio.addEventListener("change",function(){

            radios.forEach(function(r){

                r.closest(".candidateCard").classList.remove("selectedCard");

            });

            this.closest(".candidateCard").classList.add("selectedCard");

        });

    });

}


// Wait until page loads

window.addEventListener("load",function(){

    setTimeout(function(){

        highlightCards("mna");

        highlightCards("mpa");

    },500);

});


// ==============================
// Confirm Before Submit
// ==============================

const form=document.querySelector("form");

if(form){

form.addEventListener("submit",function(e){

const mna=document.querySelector("input[name='mna']:checked");
const mpa=document.querySelector("input[name='mpa']:checked");

if(!mna || !mpa){

e.preventDefault();

alert("Please select one MNA and one MPA candidate.");

return;

}

let confirmVote=confirm(

"⚠ Once your vote is submitted, it cannot be changed.\n\nDo you want to cast your vote?"

);

if(!confirmVote){

e.preventDefault();

return;

}

const btn=document.querySelector(".submitBtn");

btn.innerHTML="<i class='fa-solid fa-spinner fa-spin'></i> Casting Vote...";

btn.disabled=true;

});

}