document.addEventListener('DOMContentLoaded', () => {
  const loader = document.getElementById('loader');
  if (loader) {
    setTimeout(() => loader.classList.add('hide'), 350);
  }

  const savedTheme = localStorage.getItem('certchain-theme');
  if (savedTheme === 'dark') {
    document.documentElement.classList.add('dark');
  }

  document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
      document.documentElement.classList.toggle('dark');
      const isDark = document.documentElement.classList.contains('dark');
      localStorage.setItem('certchain-theme', isDark ? 'dark' : 'light');
      button.innerHTML = isDark
        ? '<i class="fa-solid fa-sun"></i> Light mode'
        : '<i class="fa-solid fa-moon"></i> Dark mode';
    });
  });

  document.querySelectorAll('[data-filter-table]').forEach((input) => {
    input.addEventListener('input', () => {
      const table = document.getElementById(input.dataset.filterTable);
      const query = input.value.toLowerCase();
      table?.querySelectorAll('tbody tr').forEach((row) => {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
      });
    });
  });
});
