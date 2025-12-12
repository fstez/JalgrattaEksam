let exams = [];
let currentSort = { column: null, direction: "asc" };

// 1. Load data from API
document.addEventListener("DOMContentLoaded", function() {
    fetch("../api/exams")
        .then(response => response.json())
        .then(data => {
            exams = data;
            renderTable(exams);
        })
        .catch(error => {
            console.error("Error loading exams:", error);
        });
});


// 2. Render table
function renderTable(list) {
    const tbody = document.getElementById("exam-body");
    tbody.innerHTML = "";

    // Проверяем, является ли пользователь администратором (определяется в index.php)
    const userIsAdmin = typeof isAdmin !== 'undefined' ? isAdmin : false;

    list.forEach(e => {
        // Формируем кнопки действий только для администраторов
        let actionsButtons = '';
        if (userIsAdmin) {
            actionsButtons = `
                <a class="btn" href="view.php?id=${e.id}">Vaata</a>
                <a class="btn" href="edit.php?id=${e.id}">Muuda</a>
                <a class="btn" href="delete.php?id=${e.id}">Kustuta</a>
            `;
        } else {
            actionsButtons = '<span>-</span>';
        }

        tbody.innerHTML += `
            <tr>
                <td>${e.id}</td>
                <td>${e.date}</td>
                <td>${e.place}</td>
                <td>${e.time}</td>
                <td>${e.examiner}</td>
                <td>${e.category}</td>
                <td>${actionsButtons}</td>
            </tr>
        `;
    });
}


// 3. Filter handler
function applyFilters() {
    let filtered = [...exams];

    const examinerInput = document.getElementById("filter-examiner");
    const placeInput = document.getElementById("filter-place");
    const categoryInput = document.getElementById("filter-category");
    const dateInput = document.getElementById("filter-date");

    if (examinerInput) {
        let examiner = examinerInput.value.toLowerCase();
        if (examiner) filtered = filtered.filter(e => e.examiner && e.examiner.toLowerCase().includes(examiner));
    }

    if (placeInput) {
        let place = placeInput.value.toLowerCase();
        if (place) filtered = filtered.filter(e => e.place && e.place.toLowerCase().includes(place));
    }

    if (categoryInput) {
        let category = categoryInput.value.toLowerCase();
        if (category) filtered = filtered.filter(e => e.category && e.category.toLowerCase().includes(category));
    }

    if (dateInput) {
        let date = dateInput.value;
        if (date) filtered = filtered.filter(e => e.date === date);
    }

    // Сохраняем отфильтрованные данные
    filteredExams = filtered;

    // Reapply sorting
    if (currentSort.column) {
        sortBy(currentSort.column, filtered);
    } else {
        renderTable(filtered);
    }
}


// 4. Real-time filtering
document.addEventListener("DOMContentLoaded", function() {
    const filterInputs = document.querySelectorAll("#filter-examiner, #filter-place, #filter-category, #filter-date");
    filterInputs.forEach(input => {
        if (input) {
            input.addEventListener("input", applyFilters);
        }
    });

    // 5. Reset button
    const resetButton = document.getElementById("filter-reset");
    if (resetButton) {
        resetButton.addEventListener("click", () => {
            const examinerInput = document.getElementById("filter-examiner");
            const placeInput = document.getElementById("filter-place");
            const categoryInput = document.getElementById("filter-category");
            const dateInput = document.getElementById("filter-date");
            
            if (examinerInput) examinerInput.value = "";
            if (placeInput) placeInput.value = "";
            if (categoryInput) categoryInput.value = "";
            if (dateInput) dateInput.value = "";
            
            renderTable(exams);
        });
    }
});


// 6. Sorting
let sortedExams = [];
let filteredExams = [];

function sortBy(column, dataToSort = null) {
    const data = dataToSort || filteredExams.length > 0 ? filteredExams : exams;
    sortedExams = [...data];

    sortedExams.sort((a, b) => {
        let x = a[column];
        let y = b[column];

        if (column == "id") {
            x = Number(x);
            y = Number(y);
        }

        if (currentSort.direction === "asc") {
            return x > y ? 1 : -1;
        } else {
            return x < y ? 1 : -1;
        }
    });

    renderTable(sortedExams);
}


// 7. Click on table header → sort
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".sortable").forEach(th => {
        th.addEventListener("click", () => {
            const column = th.dataset.column;

            // toggle ascending / descending
            if (currentSort.column === column) {
                currentSort.direction = currentSort.direction === "asc" ? "desc" : "asc";
            } else {
                currentSort.direction = "asc";
            }

            currentSort.column = column;
            // Используем отфильтрованные данные, если они есть
            const dataToSort = filteredExams.length > 0 ? filteredExams : exams;
            sortBy(column, dataToSort);

            updateArrows();
        });
    });
});


// 8. Update arrow icons in table header
function updateArrows() {
    document.querySelectorAll(".sortable").forEach(th => {
        th.innerHTML = th.innerHTML.replace(" ▲", "").replace(" ▼", "");

        if (th.dataset.column === currentSort.column) {
            th.innerHTML += currentSort.direction === "asc" ? " ▲" : " ▼";
        }
    });
}
