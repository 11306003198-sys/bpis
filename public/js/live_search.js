// js/live_search.js — Week 11: ask api/students.php while the user types.

// ---------- A. Find the three parts of the page we will change
const box = document.getElementById('q');
const results = document.getElementById('results');
const message = document.getElementById('message');

// ---------- B. Every time the text in the box changes ...
box.addEventListener('input', async function () {
    const q = box.value.trim();
    message.textContent = 'Searching...';             // loading state

    try {
        // ---------- C. Ask the API and wait for the JSON
        const url = 'api/students.php?q=' + encodeURIComponent(q);
        const response = await fetch(url);
        const answer = await response.json();         // { ok, data, meta }

        // An older, slower answer must not replace a newer one
        if (q !== box.value.trim()) {
            return;
        }

        // ---------- D. The API said no (e.g. 403 Staff only)
        if (!answer.ok) {
            results.innerHTML = '';
            message.textContent = answer.error;
            return;
        }

        // ---------- E. Clear the old rows, then add one row per student
        results.innerHTML = '';
        for (const student of answer.data) {
            const row = document.createElement('tr');

            const numberCell = document.createElement('td');
            const link = document.createElement('a');
            link.href = 'view_student.php?number='
                + encodeURIComponent(student.student_number);
            link.textContent = student.student_number; // textContent = safe
            numberCell.append(link);

            const nameCell = document.createElement('td');
            nameCell.textContent = student.full_name;

            row.append(numberCell, nameCell);
            results.append(row);
        }
        message.textContent = answer.meta.total + ' student(s) found.';

    } catch (error) {
        // ---------- F. Network down or the answer was not JSON
        message.textContent = 'Could not reach SIRMS. Please try again.';
    }
});
