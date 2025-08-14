import './bootstrap';
import 'flowbite';


window.Echo.channel('homepage-settings').listen('HomepageSettingsUpdated', (event) => {
    const settings = event.settings;

    // Toggle News Section
    const newsSection = document.getElementById('news-section');
    if (settings.show_news_section) {
        newsSection.style.display = 'block';
    } else {
        newsSection.style.display = 'none';
    }

    // Toggle Team Members Section
    const teamMembersSection = document.getElementById('team-members-section');
    if (settings.show_team_members_section) {
        teamMembersSection.style.display = 'block';
    } else {
        teamMembersSection.style.display = 'none';
    }
});
