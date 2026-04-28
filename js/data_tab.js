document.addEventListener('DOMContentLoaded', function() {

    // Main tabs
    const boxTabs = document.querySelectorAll('.box-tab');
    boxTabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            const target = this.getAttribute('data-section');
            const section = document.getElementById(target);

            // Toggle if already active
            if (this.classList.contains('active')) {
                this.classList.remove('active');
                section.classList.remove('active');
                return;
            }

            // Switch to clicked tab
            boxTabs.forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.div-section').forEach(s => s.classList.remove('active'));
            this.classList.add('active');
            section.classList.add('active');

            // Reset and activate first continent tab
            section.querySelectorAll('.continent-tab').forEach(t => t.classList.remove('active'));
            section.querySelectorAll('.div-data-list').forEach(d => d.classList.remove('active'));

            const firstTab = section.querySelector('.continent-tab');
            if (firstTab) {
                firstTab.classList.add('active');
                const firstContent = document.getElementById(firstTab.getAttribute('data-continent'));
                if (firstContent) firstContent.classList.add('active');
            }
        });
    });

    // Continent tabs
    const tabs = document.querySelectorAll('.continent-tab');
    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            // Only remove active from tabs in the same section
            const parentSection = this.closest('.div-section');
            parentSection.querySelectorAll('.continent-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Only hide data lists in the same section
            parentSection.querySelectorAll('.div-data-list').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(this.getAttribute('data-continent')).classList.add('active');
        });
    });
});