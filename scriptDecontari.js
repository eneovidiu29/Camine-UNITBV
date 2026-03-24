document.getElementById("addRow").addEventListener("click", function () {
    const tableBody = document.getElementById("abonamenteTable");
    const newRow = document.createElement("tr");
    newRow.innerHTML = `
            <td>${tableBody.children.length + 1}.</td>
            <td><input type="text" class="seria-abonament" placeholder="Seria Abonament"></td>
            <td><input type="text" class="ruta-abonament" placeholder="Ruta Abonament"></td>
            <td>
                <select class="tip-abonament">
                    <option value="RATBV">RATBV</option>
                    <option value="Metropolitan">Metropolitan</option>
                    <option value="Extern">Extern</option>
                    <option value="Bilet MaxiTaxi">Bilet MaxiTaxi</option>
                </select>
            </td>
            <td><input type="date" class="data-perioada"></td>
            <td><input type="number" class="valoare" placeholder="Valoare (lei)"></td>
            <td><button class="delete-row">X</button></td>
        `;
    tableBody.appendChild(newRow);

    attachDeleteEvents();
  });

  function attachDeleteEvents() {
    const deleteButtons = document.querySelectorAll(".delete-row");
    deleteButtons.forEach((button) => {
      button.addEventListener("click", function () {
        this.parentElement.parentElement.remove();
      });
    });
  }

  attachDeleteEvents();