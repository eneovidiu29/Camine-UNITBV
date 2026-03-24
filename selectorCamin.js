document.addEventListener("DOMContentLoaded", function () {
const dropdown = document.getElementById("camine");
const hiddenInput = document.getElementById("accessKey");

// Replace these placeholders with your real Web3Forms keys locally when testing
const valueMap = {
  camin_1: "YOUR_WEB3FORMS_KEY_1_HERE",
  camin_2: "YOUR_WEB3FORMS_KEY_2_HERE",
};

dropdown.addEventListener("change", function () {
    const selectedValue = dropdown.value; 
    hiddenInput.value = valueMap[selectedValue] || "default-key"; 
  });
});