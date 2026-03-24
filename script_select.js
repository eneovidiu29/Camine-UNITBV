document.addEventListener('DOMContentLoaded', () => {
    console.log("Script loaded successfully!"); 


    const complexDropdown = document.querySelector('.complexProgram');
    const caminDropdown = document.querySelector('.caminProgram');

    if (!complexDropdown || !caminDropdown) {
        console.error("Dropdown elements not found. Check the class names in your HTML.");
        return;
    }

    complexDropdown.addEventListener('change', function () {
        console.log("Complex selected:", complexDropdown.value);

        caminDropdown.innerHTML = `<option value="" disabled selected>Alege Căminul</option>`;

        const selectedComplex = complexDropdown.value;

        let caminOptions = [];
        if (selectedComplex === 'Memo') {
            caminOptions = Array.from({ length: 10 }, (_, i) => i + 1); 
        } else if (selectedComplex === 'Colina') {
            caminOptions = Array.from({ length: 6 }, (_, i) => i + 11); 
        } else {
            console.warn("Unexpected complex value:", selectedComplex); 
            return;
        }

       
        caminOptions.forEach(camin => {
            const option = document.createElement('option');
            option.value = `Caminul ${camin}`;
            option.textContent = `Caminul ${camin}`;
            caminDropdown.appendChild(option);
        });

        console.log("Camin dropdown updated:", caminDropdown.innerHTML);
    });
});
