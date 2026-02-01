document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('course-search');
    const resultsBox = document.getElementById('course-results');

    if (searchInput && resultsBox) {
        searchInput.addEventListener('input', async () => {
            const q = searchInput.value.trim();
            if (!q) {
                resultsBox.innerHTML = '';
                return;
            }
            try {
                const res = await fetch('ajax_course_search.php?term=' + encodeURIComponent(q));
                const data = await res.json();
                resultsBox.innerHTML = data.map(c =>
                    `<li data-id="${c.id}">${c.title}</li>`
                ).join('');
            } catch (e) {
                console.error(e);
            }
        });
    }

    const instructorSelect = document.getElementById('instructor-select');
    const instEmail = document.getElementById('inst-email');
    const instExpertise = document.getElementById('inst-expertise');

    if (instructorSelect && instEmail && instExpertise) {
        instructorSelect.addEventListener('change', async () => {
            const id = instructorSelect.value;
            if (!id) {
                instEmail.value = '';
                instExpertise.value = '';
                return;
            }
            try {
                const res = await fetch('ajax_instructor_autofill.php?id=' + encodeURIComponent(id));
                const data = await res.json();
                instEmail.value = data.email || '';
                instExpertise.value = data.expertise || '';
            } catch (e) {
                console.error(e);
            }
        });
    }
});
