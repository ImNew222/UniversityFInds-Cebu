import './bootstrap';

// ===== Scroll to Top =====
document.addEventListener('DOMContentLoaded', () => {
    const scrollBtn = document.getElementById('scroll-top');
    if (scrollBtn) {
        window.addEventListener('scroll', () => {
            scrollBtn.classList.toggle('show', window.scrollY > 300);
        });
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ===== Mobile Nav Toggle =====
    const toggle = document.getElementById('nav-toggle');
    const links = document.getElementById('nav-links');
    if (toggle && links) {
        toggle.addEventListener('click', () => links.classList.toggle('active'));
        document.addEventListener('click', (e) => {
            if (!toggle.contains(e.target) && !links.contains(e.target)) {
                links.classList.remove('active');
            }
        });
    }

    // ===== Tabs =====
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const group = btn.closest('.tabs-container');
            if (!group) return;
            group.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            group.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            const target = document.getElementById(btn.dataset.tab);
            if (target) target.classList.add('active');
        });
    });

    // ===== School Modal (recommendations) =====
    const modal = document.getElementById('schoolModal');
    const modalTitle = document.getElementById('modalTitle');
    const schoolList = document.getElementById('schoolList');
    const closeModal = document.getElementById('closeModalBtn');

    if (modal) {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.course-link');
            if (!btn) return;
            const course = btn.dataset.course;
            const schools = JSON.parse(btn.dataset.schools || '[]');
            if (modalTitle) modalTitle.textContent = `Schools Offering: ${course}`;
            if (schoolList) {
                schoolList.innerHTML = schools.length
                    ? schools.map(s => `<li><a href="/schools/${s.slug}">${s.name}</a></li>`).join('')
                    : '<li>No schools listed</li>';
            }
            modal.classList.add('active');
        });
        if (closeModal) closeModal.addEventListener('click', () => modal.classList.remove('active'));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.remove('active');
        });
    }

    // ===== Team Detail (about page) =====
    const teamOverlay = document.getElementById('team-overlay');
    if (teamOverlay) {
        document.querySelectorAll('.team-card').forEach(card => {
            card.addEventListener('click', () => {
                document.getElementById('detail-img').src = card.dataset.img;
                document.getElementById('detail-name').textContent = card.dataset.name;
                document.getElementById('detail-role').textContent = card.dataset.role;
                document.getElementById('detail-desc').textContent = card.dataset.desc;
                teamOverlay.classList.add('active');
            });
        });
        teamOverlay.querySelector('.close-btn')?.addEventListener('click', () => teamOverlay.classList.remove('active'));
        teamOverlay.addEventListener('click', (e) => {
            if (e.target === teamOverlay) teamOverlay.classList.remove('active');
        });
    }

    // ===== Skill Search Filter =====
    const skillSearch = document.getElementById('skill-search');
    if (skillSearch) {
        skillSearch.addEventListener('input', (e) => {
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('.skill-card').forEach(card => {
                const name = card.querySelector('.skill-name')?.textContent.toLowerCase() || '';
                card.style.display = name.includes(q) ? '' : 'none';
            });
        });
    }
});
