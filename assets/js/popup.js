function togglePopup(key) {
  const popup = document.getElementById("popupcont");

  if (popup.classList.contains("hidden")) {
    popup.classList.remove("hidden");
  } else {
    popup.classList.add("hidden");
  }
}


function toggleStats(){
    const popup = document.getElementById("statscont");
    if(popup.classList.contains("hidden")){
        popup.classList.remove("hidden");
    } else {
        popup.classList.add("hidden");
    }
}
