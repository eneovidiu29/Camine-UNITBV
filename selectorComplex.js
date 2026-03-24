document.addEventListener("DOMContentLoaded", function () {
    const dropdown = document.getElementById("complex");
    const googleMap = document.getElementById("map");
    
    const valueMap = {
      memo: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4690.171275310866!2d25.579602639064838!3d45.6549881048957!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40b35ba0289adb4d%3A0x2500e09f47a625d5!2sMemorandului!5e0!3m2!1sro!2sro!4v1733575725231!5m2!1sro!2sro",
      colina: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2788.7403943570416!2d25.59250137596673!3d45.656034920619135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40b35b9ba76de513%3A0xf50cc9ce53e8bdc8!2sColina%20Complex!5e0!3m2!1sro!2sro!4v1733575795004!5m2!1sro!2sro",
    };
    
    dropdown.addEventListener("change", function () {
        const selectedValue = dropdown.value; 
        googleMap.src = valueMap[selectedValue] || "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4690.171275310866!2d25.579602639064838!3d45.6549881048957!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40b35ba0289adb4d%3A0x2500e09f47a625d5!2sMemorandului!5e0!3m2!1sro!2sro!4v1733575725231!5m2!1sro!2sro"; 
      });
    });